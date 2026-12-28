<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClientProfile;
use App\Models\Permission;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminClientController extends Controller
{
    /**
     * List all client accounts with profiles and assigned projects.
     * GET /api/v1/admin/clients
     */
    public function index(): JsonResponse
    {
        $clients = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))
            ->with([
                'clientProfile',
                'assignedProjects:id,title,slug,category,delivery_status,progress_percentage',
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function (User $client) {
                $profile = $client->clientProfile;

                return [
                    'id' => $client->id,
                    'name' => $client->name,
                    'email' => $client->email,
                    'is_active' => (bool) $client->is_active,
                    'last_login_at' => $client->last_login_at?->toIso8601String(),
                    'created_at' => $client->created_at?->toIso8601String(),
                    'client_profile' => $profile ? [
                        'company_name' => $profile->company_name,
                        'job_title' => $profile->job_title,
                        'phone' => $profile->phone,
                        'website' => $profile->website,
                        'internal_notes' => $profile->internal_notes,
                        'status' => $profile->status,
                    ] : null,
                    'assigned_projects' => $client->assignedProjects->map(fn (Project $p) => [
                        'id' => $p->id,
                        'title' => $p->title,
                        'slug' => $p->slug,
                        'category' => $p->category,
                        'delivery_status' => $p->delivery_status,
                        'progress_percentage' => $p->progress_percentage,
                        'access_level' => $p->pivot->access_level,
                        'can_view_documents' => (bool) $p->pivot->can_view_documents,
                        'can_comment' => (bool) $p->pivot->can_comment,
                        'assigned_at' => $p->pivot->assigned_at,
                    ])->values(),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $clients,
        ]);
    }

    /**
     * Create a new client account (strictly assigns the client role).
     * POST /api/v1/admin/clients
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'string', 'in:active,paused,archived'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $clientRole = Role::firstOrCreate(
            ['name' => Role::CLIENT],
            ['display_name' => 'Client', 'description' => 'Authorized client with access to assigned projects only.']
        );

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $user->roles()->sync([$clientRole->id]);

        $profile = ClientProfile::create([
            'user_id' => $user->id,
            'company_name' => $validated['company_name'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'website' => $validated['website'] ?? null,
            'internal_notes' => $validated['internal_notes'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Client account created successfully.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_active' => (bool) $user->is_active,
                'client_profile' => array_merge($profile->toArray(), ['internal_notes' => $profile->internal_notes]),
                'assigned_projects' => [],
            ],
        ], 201);
    }

    /**
     * Update a client account and profile.
     * PUT /api/v1/admin/clients/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $client = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:150'],
            'email' => ['sometimes', 'string', 'email:rfc', 'max:150', Rule::unique('users', 'email')->ignore($client->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'string', 'in:active,paused,archived'],
        ]);

        $wasActive = (bool) $client->is_active;

        $userUpdates = [];
        if (array_key_exists('name', $validated)) {
            $userUpdates['name'] = trim($validated['name']);
        }
        if (array_key_exists('email', $validated)) {
            $userUpdates['email'] = Str::lower(trim($validated['email']));
        }
        if (! empty($validated['password'])) {
            $userUpdates['password'] = Hash::make($validated['password']);
        }
        if (array_key_exists('is_active', $validated)) {
            $userUpdates['is_active'] = (bool) $validated['is_active'];
        }

        if (! empty($userUpdates)) {
            $client->update($userUpdates);
        }

        // Immediately revoke active tokens & sessions when deactivated or password reset by admin
        if (($wasActive && ! $client->is_active) || ! empty($validated['password'])) {
            $client->revokeAllSessionsAndTokens();
        }

        $profile = ClientProfile::firstOrNew(['user_id' => $client->id]);
        foreach (['company_name', 'job_title', 'phone', 'website', 'internal_notes', 'status'] as $field) {
            if (array_key_exists($field, $validated)) {
                $profile->{$field} = $validated[$field];
            }
        }
        if (! $profile->status) {
            $profile->status = 'active';
        }
        $profile->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Client account updated successfully.',
            'data' => $client->fresh(['clientProfile', 'assignedProjects']),
        ]);
    }

    /**
     * Delete a client account (revokes all sessions/tokens and assignments).
     * DELETE /api/v1/admin/clients/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($request->user()->id === $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        $client = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))->findOrFail($id);
        $client->revokeAllSessionsAndTokens();
        $client->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Client account deleted successfully.',
        ]);
    }

    /**
     * Assign a project to a client with granular permissions.
     * POST /api/v1/admin/clients/{id}/projects
     */
    public function assignProject(Request $request, int $id): JsonResponse
    {
        $client = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))->findOrFail($id);

        $validated = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'access_level' => ['nullable', 'string', 'in:viewer,collaborator'],
            'can_view_documents' => ['nullable', 'boolean'],
            'can_comment' => ['nullable', 'boolean'],
        ]);

        $project = Project::findOrFail($validated['project_id']);

        $client->assignedProjects()->syncWithoutDetaching([
            $project->id => [
                'access_level' => $validated['access_level'] ?? 'viewer',
                'can_view_documents' => $validated['can_view_documents'] ?? true,
                'can_comment' => $validated['can_comment'] ?? true,
                'assigned_by' => $request->user()->id,
                'assigned_at' => now(),
            ],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Project '{$project->title}' assigned to {$client->name}.",
            'data' => $client->assignedProjects()->get(),
        ], 201);
    }

    /**
     * Update a client's per-project permissions.
     * PUT /api/v1/admin/clients/{id}/projects/{projectId}
     */
    public function updateAssignment(Request $request, int $id, int $projectId): JsonResponse
    {
        $client = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))->findOrFail($id);

        $validated = $request->validate([
            'access_level' => ['sometimes', 'string', 'in:viewer,collaborator'],
            'can_view_documents' => ['sometimes', 'boolean'],
            'can_comment' => ['sometimes', 'boolean'],
        ]);

        $existing = $client->assignedProjects()->where('projects.id', $projectId)->first();
        if (! $existing) {
            return response()->json([
                'status' => 'error',
                'message' => 'This project is not assigned to the specified client.',
            ], 404);
        }

        $client->assignedProjects()->updateExistingPivot($projectId, array_filter([
            'access_level' => $validated['access_level'] ?? null,
            'can_view_documents' => $validated['can_view_documents'] ?? null,
            'can_comment' => $validated['can_comment'] ?? null,
        ], fn ($val) => $val !== null));

        return response()->json([
            'status' => 'success',
            'message' => 'Client project permissions updated.',
            'data' => $client->assignedProjects()->where('projects.id', $projectId)->first(),
        ]);
    }

    /**
     * Unassign a project from a client.
     * DELETE /api/v1/admin/clients/{id}/projects/{projectId}
     */
    public function unassignProject(int $id, int $projectId): JsonResponse
    {
        $client = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))->findOrFail($id);
        $client->assignedProjects()->detach($projectId);

        return response()->json([
            'status' => 'success',
            'message' => 'Project removed from client account.',
        ]);
    }

    /**
     * List roles and all permissions for RBAC management.
     * GET /api/v1/admin/roles
     */
    public function roles(): JsonResponse
    {
        $roles = Role::with('permissions')->withCount('users')->orderBy('id')->get();
        $permissions = Permission::orderBy('group')->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'roles' => $roles,
                'permissions' => $permissions,
            ],
        ]);
    }

    /**
     * Update permissions assigned to a role.
     * PUT /api/v1/admin/roles/{id}/permissions
     */
    public function updateRolePermissions(Request $request, int $id): JsonResponse
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'permission_ids' => ['required', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);

        // Safety guard: never allow removing core RBAC permissions from admin role
        if ($role->name === Role::ADMIN) {
            $lockedIds = Permission::whereIn('name', ['manage_clients', 'manage_permissions', 'assign_projects'])
                ->pluck('id')
                ->all();
            $permissionIds = array_values(array_unique(array_merge($validated['permission_ids'], $lockedIds)));
        } else {
            // Safety guard: never allow granting administrative privileges to the client role
            $adminOnlyIds = Permission::where('group', 'admin')->pluck('id')->all();
            $permissionIds = array_values(array_diff($validated['permission_ids'], $adminOnlyIds));
        }

        $role->permissions()->sync($permissionIds);

        return response()->json([
            'status' => 'success',
            'message' => "Permissions updated for role '{$role->display_name}'.",
            'data' => $role->load('permissions'),
        ]);
    }
}
