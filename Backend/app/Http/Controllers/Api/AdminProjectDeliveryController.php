<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\ProjectMilestone;
use App\Models\ProjectUpdate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminProjectDeliveryController extends Controller
{
    /**
     * Get delivery management details for a project (milestones, documents, updates, clients).
     * GET /api/v1/admin/projects/{projectId}/details
     */
    public function show(int $projectId): JsonResponse
    {
        $project = Project::with([
            'milestones',
            'documents.uploader:id,name,email',
            'updates.author:id,name,email',
            'clients:id,name,email,is_active',
        ])->findOrFail($projectId);

        return response()->json([
            'status' => 'success',
            'data' => $project,
        ]);
    }

    /**
     * Create a milestone for a project.
     */
    public function storeMilestone(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'string', 'in:pending,in_progress,completed'],
            'due_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $status = $validated['status'] ?? 'pending';

        $milestone = $project->milestones()->create([
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'status' => $status,
            'due_date' => $validated['due_date'] ?? null,
            'completed_at' => $status === 'completed' ? now() : null,
            'sort_order' => $validated['sort_order'] ?? ($project->milestones()->count() + 1),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Milestone created.',
            'data' => $milestone,
        ], 201);
    }

    /**
     * Update a milestone.
     */
    public function updateMilestone(Request $request, int $id): JsonResponse
    {
        $milestone = ProjectMilestone::findOrFail($id);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['sometimes', 'string', 'in:pending,in_progress,completed'],
            'due_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if (isset($validated['status'])) {
            $validated['completed_at'] = $validated['status'] === 'completed'
                ? ($milestone->completed_at ?? now())
                : null;
        }

        $milestone->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Milestone updated.',
            'data' => $milestone->fresh(),
        ]);
    }

    /**
     * Delete a milestone.
     */
    public function destroyMilestone(int $id): JsonResponse
    {
        $milestone = ProjectMilestone::findOrFail($id);
        $milestone->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Milestone deleted.',
        ]);
    }

    /**
     * Upload a private project document (stored on non-public local disk).
     */
    public function storeDocument(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_client_visible' => ['nullable', 'boolean'],
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,png,jpg,jpeg,webp',
                'max:15360', // 15MB
            ],
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $storedName = Str::uuid()->toString() . ($extension ? ".{$extension}" : '');
        $path = $file->storeAs("private-project-documents/{$project->id}", $storedName, 'local');

        $document = ProjectDocument::create([
            'project_id' => $project->id,
            'uploaded_by' => $request->user()->id,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'is_client_visible' => $request->boolean('is_client_visible', true),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Project document uploaded securely.',
            'data' => $document->load('uploader:id,name,email'),
        ], 201);
    }

    /**
     * Stream-download a private document (Admin).
     */
    public function downloadDocument(int $id): StreamedResponse|JsonResponse
    {
        $document = ProjectDocument::findOrFail($id);

        if (! Storage::disk('local')->exists($document->file_path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document file could not be found on storage.',
            ], 404);
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_name,
            ['X-Content-Type-Options' => 'nosniff']
        );
    }

    /**
     * Delete a private project document.
     */
    public function destroyDocument(int $id): JsonResponse
    {
        $document = ProjectDocument::findOrFail($id);

        if ($document->file_path && Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Project document deleted.',
        ]);
    }

    /**
     * Post a project update or internal admin note.
     */
    public function storeUpdate(Request $request, int $projectId): JsonResponse
    {
        $project = Project::findOrFail($projectId);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $update = ProjectUpdate::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'sender_role' => 'admin',
            'body' => trim($validated['body']),
            'is_internal' => (bool) ($validated['is_internal'] ?? false),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $update->is_internal ? 'Internal note added.' : 'Project update posted.',
            'data' => $update->load('author:id,name,email'),
        ], 201);
    }
}
