<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'category',
        'slug',
        'summary',
        'description',
        'problem_solved',
        'database_architecture',
        'thumbnail_url',
        'live_demo_url',
        'github_url',
        'vercel_url',
        'is_featured',
        'delivery_status',
        'progress_percentage',
        'target_launch_date',
        'deliverables_summary',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'progress_percentage' => 'integer',
        'target_launch_date' => 'date:Y-m-d',
        'sort_order' => 'integer',
    ];

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'project_skill')->withTimestamps();
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'client_project')
            ->withPivot(['access_level', 'can_view_documents', 'can_comment', 'assigned_by', 'assigned_at'])
            ->withTimestamps();
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class)->orderBy('created_at', 'desc');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectUpdate::class)->orderBy('created_at', 'asc');
    }
}
