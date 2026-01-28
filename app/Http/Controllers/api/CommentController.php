<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $this->authorize('create', Comment::class);

        $data = $request->validate([
            'body' => 'required|string',
            'commentable_id' => 'required|integer',
            'commentable_type' => 'required|in:post,book,author',
        ]);

        // ✅ MAP STRING → MODEL CLASS (THIS GOES HERE)
        $map = [
            'post'   => Post::class,
            'book'   => Book::class,
            'author' => Author::class,
        ];

        $data['commentable_type'] = $map[$data['commentable_type']];

        $comment = $request->user()->comments()->create($data);

        return response()->json($comment->load('user'), 201);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->noContent();
    }
}
