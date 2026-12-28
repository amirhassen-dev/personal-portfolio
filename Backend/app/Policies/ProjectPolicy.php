<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewClient(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->assignedProjects()->where('projects.id', $project->id)->exists();
    }

    public function viewDocuments(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $assignment = $user->assignedProjects()->where('projects.id', $project->id)->first();

        return $assignment !== null && (bool) $assignment->pivot->can_view_documents;
    }

    public function comment(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $assignment = $user->assignedProjects()->where('projects.id', $project->id)->first();

        return $assignment !== null && (bool) $assignment->pivot->can_comment;
    }
}
