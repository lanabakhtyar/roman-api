<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * GET /api/authors
     */
public function index(Request $request)
{
    $authors = Author::with(['books', 'coAuthoredBooks', 'language', 'images', 'posts'])
        ->search($request->term ?? null)
        ->filter([
            'language_id' => $request->language_id ?? null,
        ])
        ->sort($request->sort_by ?? 'created_at', $request->direction ?? 'desc')
        ->paginate(15);

    return response()->json($authors);
}



    /**
     * GET /api/authors/{author:slug}
     */
    public function show(Author $author)
    {
        $author->load(['language', 'images']);

        return response()->json($author);
    }

    /**
     * POST /api/authors
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'language_id' => ['required', 'integer', 'exists:languages,id'],

            // Images
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'image', 'max:5120'],
        ]);

        $author = Author::create($validated);

        // Upload images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('authors', 'public');
                $author->images()->create([
                    'path' => $path,
                    'disk' => 'public',
                ]);
            }
        }

        $author->load(['language', 'images']);

        return response()->json([
            'message' => 'Author created successfully',
            'data' => $author,
        ], 201);
    }

    /**
     * PUT/PATCH /api/authors/{author:slug}
     */
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'bio' => ['sometimes', 'nullable', 'string'],
            'language_id' => ['sometimes', 'required', 'integer', 'exists:languages,id'],

            // Images
            'images' => ['sometimes', 'nullable', 'array'],
            'images.*' => ['file', 'image', 'max:5120'],
        ]);

        $author->update($validated);

        // Upload new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('authors', 'public');
                $author->images()->create([
                    'path' => $path,
                    'disk' => 'public',
                ]);
            }
        }

        $author->load(['language', 'images']);

        return response()->json([
            'message' => 'Author updated successfully',
            'data' => $author,
        ]);
    }

    /**
     * DELETE /api/authors/{author:slug}
     */
    public function destroy(Author $author)
    {
        $author->delete();

        return response()->json([
            'message' => 'Author deleted successfully',
        ]);
    }
}
