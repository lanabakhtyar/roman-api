<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Translator;
use Illuminate\Http\Request;

class TranslatorController extends Controller
{
    /**
     * Public: list all translators
     */
public function index(Request $request)
{
    $translators = Translator::with('language', 'books')
        ->search($request->term ?? null)
        ->filter($request->filters ?? [])
        ->sort($request->sort_by ?? 'created_at', $request->direction ?? 'desc')
        ->paginate(15);

    return response()->json($translators);
}


    /**
     * Public: show one translator by slug
     */
    public function show(Translator $translator)
    {
        $translator->load('language');

        return response()->json($translator);
    }

    /**
     * Superadmin: create translator
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'language_id' => ['nullable', 'integer', 'exists:languages,id'],
        ]);

        $translator = Translator::create($validated);

        return response()->json([
            'message' => 'Translator created successfully',
            'data' => $translator->load('language'),
        ], 201);
    }

    /**
     * Superadmin: update translator
     */
    public function update(Request $request, Translator $translator)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'language_id' => ['nullable', 'integer', 'exists:languages,id'],
        ]);

        $translator->update($validated);

        return response()->json([
            'message' => 'Translator updated successfully',
            'data' => $translator->load('language'),
        ]);
    }

    /**
     * Superadmin: delete translator
     */
    public function destroy(Translator $translator)
    {
        $translator->delete();

        return response()->json([
            'message' => 'Translator deleted successfully',
        ]);
    }
}
