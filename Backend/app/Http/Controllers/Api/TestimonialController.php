<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Testimonial::query()->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');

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
            'data' => Testimonial::orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:180'],
            'role_am' => ['nullable', 'string', 'max:180'],
            'company' => ['nullable', 'string', 'max:120'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:2000'],
            'quote_am' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['rating'] = $validated['rating'] ?? 5;
        $validated['is_published'] = $validated['is_published'] ?? true;

        $testimonial = Testimonial::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Testimonial created successfully.',
            'data' => $testimonial,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:150'],
            'role' => ['sometimes', 'string', 'max:180'],
            'role_am' => ['nullable', 'string', 'max:180'],
            'company' => ['nullable', 'string', 'max:120'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'quote' => ['sometimes', 'string', 'max:2000'],
            'quote_am' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $testimonial->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Testimonial updated successfully.',
            'data' => $testimonial->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Testimonial deleted successfully.',
        ]);
    }
}
