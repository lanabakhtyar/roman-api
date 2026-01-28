<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{
    public function index()
    {
        return Post::with([
            'user',
            'images',
            'comments.user',
            'likes',
            'associatable',
        ])->latest()->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'associatable_id' => 'nullable|integer',
            'associatable_type' => 'nullable|string',
        ]);

        $post = $request->user()->posts()->create($data);

        return response()->json($post->load('associatable'), 201);
    }

    public function show(Post $post)
    {
        return $post->load([
            'user',
            'images',
            'comments.user',
            'likes',
            'associatable',
        ]);
    }

    public function update(Request $request, Post $post)
    {

        $post->update(
            $request->only(['title', 'body'])
        );

        return $post;
    }

    public function destroy(Post $post)
    {

        $post->delete();

        return response()->noContent();
    }
}
