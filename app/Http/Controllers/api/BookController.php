<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * GET /api/books
     */
  public function index(Request $request)
{
    $books = Book::with([
            'authors',
            'translators',
            'language',
            'genres',
            'images',
        ])
        ->search($request->search)
        ->filter($request->only(['min_price', 'max_price']))
        ->sort(
            $request->get('sort_by', 'created_at'),
            $request->get('direction', 'desc')
        )
        ->paginate(15);

    return response()->json($books);
}


    /**
     * POST /api/books
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:books,slug'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'language_id' => ['required', 'integer', 'exists:languages,id'], // required
            'stock_count' => ['nullable', 'integer', 'min:0'],

            // Pivot arrays
            'author_ids' => ['required', 'array', 'min:1'], // must have at least one author
            'author_ids.*' => ['integer', 'exists:authors,id'],

            'translator_ids' => ['nullable', 'array'],
            'translator_ids.*' => ['integer', 'exists:translators,id'],

            'genre_ids' => ['nullable', 'array'],
            'genre_ids.*' => ['integer', 'exists:genres,id'],

            // Images
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'image', 'max:5120'], // max 5MB
        ]);

        $book = Book::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'language_id' => $validated['language_id'],
            'stock_count' => $validated['stock_count'] ?? 0,
        ]);

        // Sync pivot tables
        $book->authors()->sync($validated['author_ids']);
        $book->translators()->sync($validated['translator_ids'] ?? []);
        $book->genres()->sync($validated['genre_ids'] ?? []);

        // Upload images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('books', 'public');
                $book->images()->create([
                    'path' => $path,
                    'disk' => 'public',
                ]);
            }
        }

        $book->load(['authors', 'translators', 'language', 'genres', 'images']);

        return response()->json([
            'message' => 'Book created successfully.',
            'data' => $book,
        ], 201);
    }

    /**
     * GET /api/books/{book:slug}
     */
    public function show(Book $book)
    {
        $book->load(['authors', 'translators', 'language', 'genres', 'images']);
        return response()->json($book);
    }

    /**
     * PUT/PATCH /api/books/{book:slug}
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                Rule::unique('books', 'slug')->ignore($book->id),
            ],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'language_id' => ['sometimes', 'required', 'integer', 'exists:languages,id'],
            'stock_count' => ['sometimes', 'nullable', 'integer', 'min:0'],

            // Pivot arrays
            'author_ids' => ['sometimes', 'required', 'array', 'min:1'],
            'author_ids.*' => ['integer', 'exists:authors,id'],

            'translator_ids' => ['sometimes', 'nullable', 'array'],
            'translator_ids.*' => ['integer', 'exists:translators,id'],

            'genre_ids' => ['sometimes', 'nullable', 'array'],
            'genre_ids.*' => ['integer', 'exists:genres,id'],

            // Images
            'images' => ['sometimes', 'nullable', 'array'],
            'images.*' => ['file', 'image', 'max:5120'],
        ]);

        $book->update($validated);

        if ($request->has('author_ids')) {
            $book->authors()->sync($validated['author_ids']);
        }

        if ($request->has('translator_ids')) {
            $book->translators()->sync($validated['translator_ids'] ?? []);
        }

        if ($request->has('genre_ids')) {
            $book->genres()->sync($validated['genre_ids'] ?? []);
        }

        // Replace old images if new ones uploaded
        if ($request->hasFile('images')) {
            $book->images()->each->delete();
            foreach ($request->file('images') as $file) {
                $path = $file->store('books', 'public');
                $book->images()->create([
                    'path' => $path,
                    'disk' => 'public',
                ]);
            }
        }

        $book->load(['authors', 'translators', 'language', 'genres', 'images']);

        return response()->json([
            'message' => 'Book updated successfully.',
            'data' => $book,
        ]);
    }

    /**
     * DELETE /api/books/{book:slug}
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json([
            'message' => 'Book deleted successfully.',
        ]);
    }
}
