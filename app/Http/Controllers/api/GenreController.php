<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Public: list all genres
     */
  public function index(Request $request)
{
    $genres = Genre::withCount('books') // optional: get number of books in each genre
        ->search($request->term ?? null)
        ->sort($request->sort_by ?? 'created_at', $request->direction ?? 'desc')
        ->paginate(15);

    return response()->json($genres);
}

    /**
     * Public: show one genre by slug
     */
    public function show(Genre $genre)
    {
        return response()->json($genre);
    }

    /**
     * Superadmin: create genre
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $genre = Genre::create($validated);

        return response()->json([
            'message' => 'Genre created successfully',
            'data' => $genre,
        ], 201);
    }

    /**
     * Superadmin: update genre
     */
    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $genre->update($validated);

        return response()->json([
            'message' => 'Genre updated successfully',
            'data' => $genre,
        ]);
    }

    /**
     * Superadmin: delete genre
     */
    public function destroy(Genre $genre)
    {
        $genre->delete();

        return response()->json([
            'message' => 'Genre deleted successfully',
        ]);
    }
}
