<?php

namespace Tests\Feature;

use App\Mail\PasswordResetMail;
use App\Models\Message;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RbacAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Scenario 1: Administrator logs in and automatically receives admin role + redirect.
     */
    public function test_admin_login_detects_role_and_grants_admin_access(): void
    {
        $res = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@portfolio.com',
            'password' => 'Password123!',
            'role' => 'client', // Ignored! Role must come strictly from server DB
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'role' => 'admin',
                'redirect_to' => 'admin-dashboard',
            ])
            ->assertJsonStructure(['token', 'user', 'roles', 'permissions', 'session_expires_at']);

        $token = $res->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/admin/analytics')
            ->assertStatus(200);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/admin/clients')
            ->assertStatus(200);
    }

    /**
     * Scenario 2: Client logs in and automatically receives client role + redirect.
     */
    public function test_client_login_detects_role_automatically(): void
    {
        $res = $this->postJson('/api/v1/auth/login', [
            'email' => 'client.a@example.com',
            'password' => 'ClientPass123!',
            'role' => 'admin', // Spoofed role MUST be ignored!
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'role' => 'client',
                'redirect_to' => 'client-dashboard',
            ]);

        $token = $res->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/client/dashboard')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data.projects');
    }

    /**
     * Scenario 3 & 7: Client cannot access ANY Admin Dashboard route via direct API call.
     */
    public function test_client_cannot_bypass_authorization_to_admin_routes(): void
    {
        $clientA = User::where('email', 'client.a@example.com')->firstOrFail();

        $this->actingAs($clientA, 'sanctum')->getJson('/api/v1/admin/messages')->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->getJson('/api/v1/admin/clients')->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->getJson('/api/v1/admin/roles')->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->getJson('/api/v1/admin/analytics')->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->postJson('/api/v1/admin/projects', [
            'title' => 'Hacked Project',
            'category' => 'Backend',
            'summary' => 'Unauthorized',
            'description' => 'Should fail',
        ])->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->putJson('/api/v1/admin/profile', [
            'brand_name' => 'HACKED',
        ])->assertStatus(403);
    }

    /**
     * Scenario 4: Admin can manage portfolio content (projects, articles, testimonials, clients, permissions).
     */
    public function test_admin_can_manage_articles_testimonials_clients_and_assignments(): void
    {
        $admin = User::where('email', 'admin@portfolio.com')->firstOrFail();

        // Create article
        $articleRes = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/admin/articles', [
            'title' => 'RBAC in Laravel 13',
            'summary' => 'Deep dive into secure role-based authorization.',
            'tags' => ['Security', 'Laravel'],
        ])->assertStatus(201);
        $articleId = $articleRes->json('data.id');
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/admin/articles/{$articleId}")->assertStatus(200);

        // Create testimonial
        $testRes = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/admin/testimonials', [
            'name' => 'Elena Rostova',
            'role' => 'CTO, Nexus',
            'quote' => 'Flawless security architecture and UI craft.',
            'rating' => 5,
        ])->assertStatus(201);
        $testId = $testRes->json('data.id');
        $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/admin/testimonials/{$testId}")->assertStatus(200);

        // Create client account
        $clientRes = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/admin/clients', [
            'name' => 'New Client',
            'email' => 'new.client@acme.test',
            'password' => 'StrongPass99!',
            'company_name' => 'Acme Corp',
        ])->assertStatus(201);
        $clientId = $clientRes->json('data.id');

        $project = Project::where('slug', 'ecommerce-multi-vendor-engine')->firstOrFail();

        // Assign project with viewer permission and no documents
        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/admin/clients/{$clientId}/projects", [
            'project_id' => $project->id,
            'access_level' => 'viewer',
            'can_view_documents' => false,
            'can_comment' => false,
        ])->assertStatus(201);

        // Admin cannot grant admin permissions to client role
        $clientRole = Role::where('name', Role::CLIENT)->firstOrFail();
        $adminPerm = \App\Models\Permission::where('name', 'manage_clients')->firstOrFail();
        $this->actingAs($admin, 'sanctum')->putJson("/api/v1/admin/roles/{$clientRole->id}/permissions", [
            'permission_ids' => [$adminPerm->id],
        ])->assertStatus(200);
        $this->assertFalse($clientRole->fresh()->permissions->contains('name', 'manage_clients'));
    }

    /**
     * Scenario 5: Client A cannot access Client B's projects, documents, or inquiries.
     */
    public function test_client_a_cannot_access_client_b_private_resources(): void
    {
        Storage::fake('local');

        $admin = User::where('email', 'admin@portfolio.com')->firstOrFail();
        $clientA = User::where('email', 'client.a@example.com')->firstOrFail();
        $clientB = User::where('email', 'client.b@example.com')->firstOrFail();

        $projectA = Project::where('slug', 'saas-analytics-dashboard')->firstOrFail();
        $projectB = Project::where('slug', 'fintech-core-banking-api')->firstOrFail();

        // Admin uploads a private document to Client B's project
        $file = UploadedFile::fake()->create('secret-contract-b.pdf', 120, 'application/pdf');
        $docRes = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/admin/projects/{$projectB->id}/documents", [
            'title' => 'Client B Confidential Contract',
            'is_client_visible' => true,
            'file' => $file,
        ])->assertStatus(201);
        $docBId = $docRes->json('data.id');

        // Client B owns an inquiry
        $inquiryB = Message::create([
            'user_id' => $clientB->id,
            'sender_name' => $clientB->name,
            'sender_email' => $clientB->email,
            'project_type' => 'Private Banking API',
            'message' => 'Confidential requirements for Client B only.',
            'status' => 'pending',
        ]);

        // Client A can view Project A, NOT Project B
        $this->actingAs($clientA, 'sanctum')->getJson("/api/v1/client/projects/{$projectA->id}")->assertStatus(200);
        $this->actingAs($clientA, 'sanctum')->getJson("/api/v1/client/projects/{$projectB->id}")->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->postJson("/api/v1/client/projects/{$projectB->id}/updates", [
            'body' => 'Trying to comment on Client B project',
        ])->assertStatus(403);

        // Client A CANNOT download Client B's document
        $this->actingAs($clientA, 'sanctum')->get("/api/v1/client/documents/{$docBId}/download")->assertStatus(403);

        // Client B CAN download Client B's document
        $this->actingAs($clientB, 'sanctum')->get("/api/v1/client/documents/{$docBId}/download")->assertStatus(200);

        // Client B has can_comment = false on Project B, so posting update is denied
        $this->actingAs($clientB, 'sanctum')->postJson("/api/v1/client/projects/{$projectB->id}/updates", [
            'body' => 'Should be blocked because can_comment is false',
        ])->assertStatus(403);

        // Client A CANNOT read, edit, or reply to Client B's inquiry
        $this->actingAs($clientA, 'sanctum')->getJson("/api/v1/client/inquiries/{$inquiryB->id}")->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->putJson("/api/v1/client/inquiries/{$inquiryB->id}", [
            'message' => 'Unauthorized edit attempt on inquiry B',
        ])->assertStatus(403);
        $this->actingAs($clientA, 'sanctum')->postJson("/api/v1/client/inquiries/{$inquiryB->id}/reply", [
            'message' => 'Unauthorized reply',
        ])->assertStatus(403);

        // Internal admin notes MUST never leak to Client A on Project A
        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/admin/projects/{$projectA->id}/updates", [
            'body' => 'SECRET INTERNAL NOTE',
            'is_internal' => true,
        ])->assertStatus(201);

        $projARes = $this->actingAs($clientA, 'sanctum')->getJson("/api/v1/client/projects/{$projectA->id}")->assertStatus(200);
        $bodies = collect($projARes->json('data.updates'))->pluck('body')->all();
        $this->assertNotContains('SECRET INTERNAL NOTE', $bodies);
    }

    /**
     * Scenario 6: Unauthenticated users cannot access protected routes and legacy unauth lookup is removed.
     */
    public function test_unauthenticated_users_are_rejected_and_legacy_lookup_removed(): void
    {
        $this->getJson('/api/v1/auth/user')->assertStatus(401);
        $this->getJson('/api/v1/client/dashboard')->assertStatus(401);
        $this->getJson('/api/v1/client/projects')->assertStatus(401);
        $this->getJson('/api/v1/client/inquiries')->assertStatus(401);
        $this->getJson('/api/v1/admin/clients')->assertStatus(401);
        $this->getJson('/api/v1/admin/messages')->assertStatus(401);

        // Legacy insecure email lookup endpoint must not exist
        $this->postJson('/api/v1/client/portal/lookup', ['email' => 'client.a@example.com'])->assertStatus(404);
    }

    /**
     * Scenario 8: Invalid credentials are rejected and brute-force attempts are rate-limited.
     */
    public function test_invalid_credentials_rejected_and_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'email' => 'admin@portfolio.com',
                'password' => 'WrongPassword!',
            ])->assertStatus(422);
        }

        // 6th attempt hits brute-force rate limiter
        $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@portfolio.com',
            'password' => 'WrongPassword!',
        ])->assertStatus(429);
    }

    /**
     * Scenario 9 & 10: Logout revokes token cleanly, and /auth/user returns true DB role across refreshes.
     */
    public function test_logout_revokes_token_and_me_preserves_role_after_refresh(): void
    {
        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'client.a@example.com',
            'password' => 'ClientPass123!',
        ])->assertStatus(200);

        $token = $login->json('token');

        // Simulated browser refresh calls /auth/user
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/auth/user')
            ->assertStatus(200)
            ->assertJson([
                'role' => 'client',
                'redirect_to' => 'client-dashboard',
            ]);

        // Logout revokes token
        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(200);

        // Reset auth guard cache to simulate fresh HTTP request
        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/auth/user')
            ->assertStatus(401);
    }

    /**
     * Deactivated account cannot log in and existing tokens are revoked immediately.
     */
    public function test_suspended_client_cannot_access_portal(): void
    {
        $admin = User::where('email', 'admin@portfolio.com')->firstOrFail();
        $clientA = User::where('email', 'client.a@example.com')->firstOrFail();

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'client.a@example.com',
            'password' => 'ClientPass123!',
        ])->assertStatus(200);
        $token = $login->json('token');

        // Admin suspends Client A
        $this->actingAs($admin, 'sanctum')->putJson("/api/v1/admin/clients/{$clientA->id}", [
            'is_active' => false,
        ])->assertStatus(200);

        $this->app['auth']->forgetGuards();

        // Existing token is revoked
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/client/dashboard')
            ->assertStatus(401);

        // Cannot log in again while suspended
        $this->postJson('/api/v1/auth/login', [
            'email' => 'client.a@example.com',
            'password' => 'ClientPass123!',
        ])->assertStatus(403);
    }

    /**
     * Password reset flow works securely and revokes old tokens.
     */
    public function test_password_reset_flow_updates_password_and_revokes_tokens(): void
    {
        Mail::fake();

        $client = User::where('email', 'client.a@example.com')->firstOrFail();
        $oldToken = $client->createToken('old-device')->plainTextToken;

        $this->postJson('/api/v1/auth/forgot-password', [
            'email' => $client->email,
        ])->assertStatus(200);

        Mail::assertSent(PasswordResetMail::class);

        $resetToken = Password::broker()->createToken($client);

        $this->postJson('/api/v1/auth/reset-password', [
            'email' => $client->email,
            'token' => $resetToken,
            'password' => 'BrandNewPass2026!',
            'password_confirmation' => 'BrandNewPass2026!',
        ])->assertStatus(200);

        $this->assertTrue(Hash::check('BrandNewPass2026!', $client->fresh()->password));
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $client->id,
            'name' => 'old-device',
        ]);
        $this->assertNotEmpty($oldToken);
    }
}
