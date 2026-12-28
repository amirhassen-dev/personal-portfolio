<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Article::query()->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');

        if (! $request->boolean('include_drafts') || ! $request->user()?->isAdmin()) {
            $query->where('is_published', true);
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get(),
        ]);
    }

    public function adminIndex(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Article::orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_am' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:1000'],
            'summary_am' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'thumbnail_url' => ['nullable', 'string', 'max:500'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:120'],
            'published_label' => ['nullable', 'string', 'max:60'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:40'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['published_label'] = $validated['published_label'] ?? now()->format('M Y');
        $validated['is_published'] = $validated['is_published'] ?? true;
        $validated['read_time'] = $validated['read_time'] ?? 5;
        $validated['tags'] = $validated['tags'] ?? [];

        $article = Article::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Article created successfully.',
            'data' => $article,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'title_am' => ['nullable', 'string', 'max:255'],
            'summary' => ['sometimes', 'string', 'max:1000'],
            'summary_am' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'thumbnail_url' => ['nullable', 'string', 'max:500'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:120'],
            'published_label' => ['nullable', 'string', 'max:60'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:40'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $article->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Article updated successfully.',
            'data' => $article->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Article deleted successfully.',
        ]);
    }
}
