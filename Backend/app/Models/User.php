<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'is_active', 'last_login_at', 'last_login_ip'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    public function clientProfile(): HasOne
    {
        return $this->hasOne(ClientProfile::class);
    }

    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'client_project')
            ->withPivot(['access_level', 'can_view_documents', 'can_comment', 'assigned_by', 'assigned_at'])
            ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'user_id');
    }

    public function hasRole(string $roleName): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('name', $roleName);
        }

        return $this->roles()->where('name', $roleName)->exists();
    }

    /**
     * @param  array<int, string>  $roleNames
     */
    public function hasAnyRole(array $roleNames): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->whereIn('name', $roleNames)->isNotEmpty();
        }

        return $this->roles()->whereIn('name', $roleNames)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isClient(): bool
    {
        return $this->hasRole(Role::CLIENT);
    }

    public function primaryRole(): ?string
    {
        if ($this->isAdmin()) {
            return Role::ADMIN;
        }

        if ($this->isClient()) {
            return Role::CLIENT;
        }

        return $this->roles()->value('name');
    }

    /**
     * @return array<int, string>
     */
    public function permissionNames(): array
    {
        $this->loadMissing('roles.permissions');

        return $this->roles
            ->flatMap(fn (Role $role) => $role->permissions->pluck('name'))
            ->unique()
            ->values()
            ->all();
    }

    public function hasPermission(string $permissionName): bool
    {
        return in_array($permissionName, $this->permissionNames(), true);
    }

    public function redirectTarget(): string
    {
        return $this->isAdmin() ? 'admin-dashboard' : 'client-dashboard';
    }

    public function authPayload(): array
    {
        $this->loadMissing(['roles.permissions', 'clientProfile']);

        return [
            'user' => [
                'id' => $this->id,
                'name' => $this->name,
                'email' => $this->email,
                'is_active' => (bool) $this->is_active,
                'last_login_at' => $this->last_login_at?->toIso8601String(),
                'client_profile' => $this->clientProfile,
            ],
            'role' => $this->primaryRole(),
            'roles' => $this->roles->pluck('name')->values()->all(),
            'permissions' => $this->permissionNames(),
            'redirect_to' => $this->redirectTarget(),
        ];
    }

    public function revokeAllSessionsAndTokens(?int $exceptTokenId = null): void
    {
        $query = $this->tokens();
        if ($exceptTokenId !== null) {
            $query->where('id', '!=', $exceptTokenId);
        }
        $query->delete();

        if (config('session.driver') === 'database' && Schema::hasTable(config('session.table', 'sessions'))) {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $this->id)
                ->delete();
        }
    }
}
