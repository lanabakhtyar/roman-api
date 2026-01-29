<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    /**
     * List all languages (public).
     */
public function index(Request $request)
{
    $languages = Language::withCount(['books', 'authors', 'translators']) // optional counts
        ->search($request->term ?? null)
        ->sort($request->sort_by ?? 'created_at', $request->direction ?? 'desc')
        ->paginate(15);

    return response()->json($languages);
}

    /**
     * Show a single language by slug (public).
     */
    public function show(Language $language)
    {
        return response()->json($language);
    }

    /**
     * Store a new language (superadmin).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:languages,name'],
        ]);

        $language = Language::create($validated);

        return response()->json([
            'message' => 'Language created successfully',
            'data' => $language,
        ], 201);
    }

    /**
     * Update a language (superadmin).
     */
    public function update(Request $request, Language $language)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('languages', 'name')->ignore($language->id),
            ],
        ]);

        $language->update($validated);

        return response()->json([
            'message' => 'Language updated successfully',
            'data' => $language,
        ]);
    }

    /**
     * Delete a language (superadmin).
     */
    public function destroy(Language $language)
    {
        $language->delete();

        return response()->json([
            'message' => 'Language deleted successfully',
        ]);
    }
}
