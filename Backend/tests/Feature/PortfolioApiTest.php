<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    public function test_can_fetch_public_profile(): void
    {
        $response = $this->getJson('/api/v1/profile');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'profile' => [
                        'brand_name',
                        'developer_name',
                        'status_badge',
                        'tagline',
                        'hero_title',
                        'hero_subtitle',
                        'stats',
                    ],
                    'experiences',
                ],
            ]);
    }

    /**
     * Test public projects listing and reactive category filter (FR-01)
     */
    public function test_can_fetch_projects_with_category_filter(): void
    {
        $response = $this->getJson('/api/v1/projects?category=Full-Stack');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'count',
                'data',
            ]);
    }

    /**
     * Test single project case study modal endpoint (FR-02)
     */
    public function test_can_fetch_single_project_case_study(): void
    {
        $response = $this->getJson('/api/v1/projects/saas-analytics-dashboard');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'id',
                    'title',
                    'slug',
                    'problem_solved',
                    'database_architecture',
                    'skills',
                ],
            ]);
    }

    /**
     * Test public skills listing (SRS 5.1)
     */
    public function test_can_fetch_skills_grouped_by_category(): void
    {
        $response = $this->getJson('/api/v1/skills');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'grouped' => [
                    'backend',
                    'frontend',
                    'database',
                    'tools',
                ],
            ]);
    }

    /**
     * Test contact form submission with validation and 201 Created (FR-03 & SRS 6.2)
     */
    public function test_can_submit_contact_message_successfully(): void
    {
        $payload = [
            'name' => 'Sara Connor',
            'email' => 'sara@example.com',
            'project_type' => 'Full-Stack Architecture',
            'budget_range' => '$10,000+',
            'message' => 'Hello! We need a high-scale portfolio and API application designed with Vue 3 and Laravel.',
        ];

        $response = $this->postJson('/api/v1/contact', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['id'],
            ]);

        $this->assertDatabaseHas('messages', [
            'sender_email' => 'sara@example.com',
            'sender_name' => 'Sara Connor',
        ]);
    }

    /**
     * Test contact validation failure with 422 Unprocessable (SRS 6.2)
     */
    public function test_contact_submission_fails_with_validation_errors(): void
    {
        $response = $this->postJson('/api/v1/contact', [
            'name' => '',
            'email' => 'invalid-email',
            'message' => 'short',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'message']);
    }

    /**
     * Test name must only contain letters/spaces and be 3-30 characters
     */
    public function test_contact_name_validation_rules(): void
    {
        // Numbers in name
        $res1 = $this->postJson('/api/v1/contact', [
            'name' => 'John Doe 123',
            'email' => 'valid@example.com',
            'message' => 'This is a valid length message for the test.',
        ]);
        $res1->assertStatus(422)->assertJsonValidationErrors(['name']);

        // Special characters in name
        $res2 = $this->postJson('/api/v1/contact', [
            'name' => 'John @ Doe!',
            'email' => 'valid@example.com',
            'message' => 'This is a valid length message for the test.',
        ]);
        $res2->assertStatus(422)->assertJsonValidationErrors(['name']);

        // Too short (< 3 chars)
        $res3 = $this->postJson('/api/v1/contact', [
            'name' => 'Al',
            'email' => 'valid@example.com',
            'message' => 'This is a valid length message for the test.',
        ]);
        $res3->assertStatus(422)->assertJsonValidationErrors(['name']);

        // Too long (> 30 chars)
        $res4 = $this->postJson('/api/v1/contact', [
            'name' => str_repeat('a', 31),
            'email' => 'valid@example.com',
            'message' => 'This is a valid length message for the test.',
        ]);
        $res4->assertStatus(422)->assertJsonValidationErrors(['name']);
    }

    /**
     * Test email validation rejects disposable domains and malformed emails
     */
    public function test_contact_email_rejects_disposable_and_fake_emails(): void
    {
        // Disposable domain
        $res1 = $this->postJson('/api/v1/contact', [
            'name' => 'Jane Smith',
            'email' => 'test@tempmail.com',
            'message' => 'This is a valid length message for the test.',
        ]);
        $res1->assertStatus(422)->assertJsonValidationErrors(['email']);

        // Mailinator
        $res2 = $this->postJson('/api/v1/contact', [
            'name' => 'Jane Smith',
            'email' => 'test@mailinator.com',
            'message' => 'This is a valid length message for the test.',
        ]);
        $res2->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    /**
     * Test message validation requires at least 15 characters
     */
    public function test_contact_message_minimum_fifteen_characters(): void
    {
        // Exactly 14 characters (1 character too short)
        $res = $this->postJson('/api/v1/contact', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'message' => '12345678901234',
        ]);
        $res->assertStatus(422)->assertJsonValidationErrors(['message']);

        // Exactly 15 characters (should pass)
        $resValid = $this->postJson('/api/v1/contact', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'message' => '123456789012345',
        ]);
        $resValid->assertStatus(201);
    }

    /**
     * Test secure email OTP verification workflow
     */
    public function test_secure_email_otp_workflow(): void
    {
        // 1. Send OTP
        $sendRes = $this->postJson('/api/v1/contact/send-otp', [
            'name' => 'Client Test',
            'email' => 'client@example.com',
        ]);
        $sendRes->assertStatus(200)
            ->assertJsonStructure(['status', 'message', 'cooldown_seconds', 'expires_in_minutes'])
            ->assertJsonMissing(['otp']); // OTP must NEVER be exposed

        $verification = \App\Models\EmailVerification::where('email', 'client@example.com')->latest()->first();
        $this->assertNotNull($verification);

        // 2. Reject wrong OTP
        $wrongRes = $this->postJson('/api/v1/contact/verify-otp', [
            'email' => 'client@example.com',
            'otp' => '000000',
        ]);
        $wrongRes->assertStatus(422);

        // 3. Verify valid OTP
        $verification->update(['otp_hash' => \Illuminate\Support\Facades\Hash::make('987654')]);
        $verifyRes = $this->postJson('/api/v1/contact/verify-otp', [
            'email' => 'client@example.com',
            'otp' => '987654',
        ]);
        $verifyRes->assertStatus(200)
            ->assertJsonStructure(['status', 'message', 'verification_token']);

        $token = $verifyRes->json('verification_token');
        $this->assertNotEmpty($token);

        // 4. Submit contact message with verified token
        $submitRes = $this->postJson('/api/v1/contact', [
            'name' => 'Client Test',
            'email' => 'client@example.com',
            'project_type' => 'Full-Stack Web Application',
            'message' => 'I would like to hire you for building a modern web application.',
            'verification_token' => $token,
        ]);
        $submitRes->assertStatus(201);

        // 5. Duplicate submission with consumed token is rejected
        $dupRes = $this->postJson('/api/v1/contact', [
            'name' => 'Client Test',
            'email' => 'client@example.com',
            'project_type' => 'Full-Stack Web Application',
            'message' => 'I would like to hire you for building a modern web application.',
            'verification_token' => $token,
        ]);
        $dupRes->assertStatus(422);
    }

    /**
     * Test Authenticated Client Dashboard, updates, and conversation features
     */
    public function test_client_dashboard_updates_and_conversation(): void
    {
        Mail::fake();

        $client = User::where('email', 'client.a@example.com')->firstOrFail();

        // 1. Authenticated client submits request (automatically linked to their user_id)
        $submitRes = $this->actingAs($client, 'sanctum')->postJson('/api/v1/contact', [
            'name' => 'Sarah Lin',
            'email' => $client->email,
            'project_type' => 'Full-Stack Web Application',
            'budget_range' => '$3k - $5k',
            'message' => 'Need an enterprise e-commerce platform built with Laravel.',
        ]);
        $submitRes->assertStatus(201)
            ->assertJsonMissingPath('data.client_token'); // Secret tokens must never leak
        $inquiryId = $submitRes->json('data.id');

        // 2. Client retrieves own inquiry & conversations
        $getRes = $this->actingAs($client, 'sanctum')->getJson("/api/v1/client/inquiries/{$inquiryId}");
        $getRes->assertStatus(200)
            ->assertJsonStructure(['status', 'data' => ['id', 'status', 'conversations']]);
        $this->assertEquals('pending', $getRes->json('data.status'));
        $this->assertCount(1, $getRes->json('data.conversations'));

        // 3. Client updates own inquiry details
        $updateRes = $this->actingAs($client, 'sanctum')->putJson("/api/v1/client/inquiries/{$inquiryId}", [
            'project_type' => 'High-Throughput Backend API',
            'budget_range' => '$5k - $10k',
            'message' => 'Updated: We also need real-time payment integration and high-speed caching.',
        ]);
        $updateRes->assertStatus(200);
        $this->assertEquals('High-Throughput Backend API', $updateRes->json('data.project_type'));

        // 4. Client sends conversation follow-up
        $replyRes = $this->actingAs($client, 'sanctum')->postJson("/api/v1/client/inquiries/{$inquiryId}/reply", [
            'message' => 'Can we also schedule a technical discovery call this Friday?',
        ]);
        $replyRes->assertStatus(201);
    }

    /**
     * Test Admin conversation reply and request status updates
     */
    public function test_admin_reply_and_status_updates(): void
    {
        Mail::fake();
        $user = User::where('email', 'admin@portfolio.com')->first();

        // Seed request
        $submitRes = $this->postJson('/api/v1/contact', [
            'name' => 'Sara Connor',
            'email' => 'sara@example.com',
            'project_type' => 'Modern Vue 3 SPA',
            'message' => 'Need an interactive real-time telemetry dashboard.',
        ]);
        $messageId = $submitRes->json('data.id');

        // Admin views inquiry details
        $viewRes = $this->actingAs($user, 'sanctum')->getJson("/api/v1/admin/messages/{$messageId}");
        $viewRes->assertStatus(200)
            ->assertJsonStructure(['status', 'data' => ['conversations']]);

        // Admin replies to client with status update
        $replyRes = $this->actingAs($user, 'sanctum')->postJson("/api/v1/admin/messages/{$messageId}/reply", [
            'message' => 'Hello Sara, we reviewed your requirements and we are ready to proceed with development!',
            'status' => 'in_progress',
            'notify_email' => false,
        ]);
        $replyRes->assertStatus(201);

        // Verify status was updated to in_progress
        $statusRes = $this->actingAs($user, 'sanctum')->putJson("/api/v1/admin/messages/{$messageId}/status", [
            'status' => 'completed',
            'note' => 'Project milestone delivered successfully.',
        ]);
        $statusRes->assertStatus(200);
        $this->assertEquals('completed', $statusRes->json('data.status'));
    }

    /**
     * Test protected admin endpoints require authentication with 401 Unauthorized (SRS 6.2)
     */
    public function test_protected_admin_routes_reject_unauthenticated_requests(): void
    {
        $response = $this->getJson('/api/v1/admin/messages');
        $response->assertStatus(401);
    }

    /**
     * Test admin login and token authorization (FR-05 & SRS 5.2)
     */
    public function test_admin_can_login_and_access_protected_endpoints(): void
    {
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@portfolio.com',
            'password' => 'Password123!',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);

        $token = $loginResponse->json('token');

        // Access protected messages route with Bearer token
        $messagesResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/admin/messages');

        $messagesResponse->assertStatus(200)
            ->assertJsonStructure(['status', 'data']);
    }

    /**
     * Test login validation failure (SRS 6.2)
     */
    public function test_login_fails_with_validation_errors(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'not-an-email',
            'password' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    /**
     * Test admin can change password
     */
    public function test_admin_can_change_password(): void
    {
        $user = User::where('email', 'admin@portfolio.com')->first();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/admin/change-password', [
            'current_password' => 'Password123!',
            'new_password' => 'NewStrongPass2026!',
            'new_password_confirmation' => 'NewStrongPass2026!',
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'የይለፍ ቃል በተሳካ ሁኔታ ተቀይሯል (Password updated successfully)']);
    }

    /**
     * Test admin can create, update and delete a skill
     */
    public function test_admin_can_manage_skills(): void
    {
        $user = User::where('email', 'admin@portfolio.com')->first();

        // Create
        $createRes = $this->actingAs($user, 'sanctum')->postJson('/api/v1/admin/skills', [
            'name' => 'GraphQL',
            'category' => 'backend',
            'proficiency_percentage' => 88,
        ]);

        $createRes->assertStatus(201);
        $skillId = $createRes->json('data.id');

        // Update
        $updateRes = $this->actingAs($user, 'sanctum')->putJson("/api/v1/admin/skills/{$skillId}", [
            'proficiency_percentage' => 95,
        ]);
        $updateRes->assertStatus(200);

        // Delete
        $deleteRes = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/admin/skills/{$skillId}");
        $deleteRes->assertStatus(200);
    }

    /**
     * Test admin can create, update and delete an experience
     */
    public function test_admin_can_manage_experiences(): void
    {
        $user = User::where('email', 'admin@portfolio.com')->first();

        // Create
        $createRes = $this->actingAs($user, 'sanctum')->postJson('/api/v1/admin/experiences', [
            'period' => '2024 - 2026',
            'role_title' => 'Staff Platform Engineer',
            'institution' => 'Fintech Next',
            'type' => 'career',
            'description' => 'Architecting real-time payment systems.',
        ]);

        $createRes->assertStatus(201);
        $expId = $createRes->json('data.id');

        // Delete
        $deleteRes = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/admin/experiences/{$expId}");
        $deleteRes->assertStatus(200);
    }

    /**
     * Test admin can upload image file
     */
    public function test_admin_can_upload_image_file(): void
    {
        Storage::fake('public');

        $user = User::where('email', 'admin@portfolio.com')->first();
        $file = UploadedFile::fake()->image('thumbnail.jpg');

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/admin/upload', [
            'file' => $file,
            'folder' => 'thumbnails',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['url', 'path', 'original_name'],
            ]);
    }

    /**
     * Test admin can upload PDF CV document
     */
    public function test_admin_can_upload_pdf_cv(): void
    {
        Storage::fake('public');

        $user = User::where('email', 'admin@portfolio.com')->first();
        $file = UploadedFile::fake()->create('custom-cv.pdf', 250, 'application/pdf');

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/admin/upload', [
            'file' => $file,
            'folder' => 'cv',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['url', 'path', 'original_name'],
            ]);
    }

    /**
     * Test projects pagination support
     */
    public function test_can_paginate_projects(): void
    {
        $response = $this->getJson('/api/v1/projects?per_page=2');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'count',
                'data',
                'pagination' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ]);

        $this->assertCount(2, $response->json('data'));
    }

    /**
     * Test project soft deletion
     */
    public function test_admin_delete_project_performs_soft_delete(): void
    {
        $user = User::where('email', 'admin@portfolio.com')->first();
        $project = \App\Models\Project::first();
        $projectId = $project->id;

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/admin/projects/{$projectId}");
        $response->assertStatus(200);

        // Model is soft deleted: not returned in normal queries, but exists in database with deleted_at set
        $this->assertNull(\App\Models\Project::find($projectId));
        $this->assertNotNull(\App\Models\Project::withTrashed()->find($projectId));
    }

    /**
     * Test public visitor analytics tracking
     */
    public function test_public_can_record_page_visit(): void
    {
        $response = $this->postJson('/api/v1/analytics/visit', [
            'page_url' => '/#projects',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'Visit recorded',
            ]);

        $this->assertDatabaseCount('visitor_analytics', 1);
    }

    /**
     * Test admin can fetch analytics statistics
     */
    public function test_admin_can_retrieve_analytics_stats(): void
    {
        $user = User::where('email', 'admin@portfolio.com')->first();

        // Seed sample visits
        \App\Models\VisitorAnalytic::create([
            'ip_hash' => hash('sha256', '1.1.1.1'),
            'page_url' => '/',
            'created_at' => now(),
        ]);
        \App\Models\VisitorAnalytic::create([
            'ip_hash' => hash('sha256', '2.2.2.2'),
            'page_url' => '/about',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/analytics');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'total_visits',
                    'unique_visitors',
                    'today_visits',
                    'recent_visits',
                ],
            ]);

        $this->assertEquals(2, $response->json('data.total_visits'));
        $this->assertEquals(2, $response->json('data.unique_visitors'));
    }
}

