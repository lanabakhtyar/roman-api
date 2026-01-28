<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|string',
        ]);

        $like = Like::firstOrCreate([
            'user_id' => $request->user()->id,
            'likeable_id' => $data['likeable_id'],
            'likeable_type' => $data['likeable_type'],
        ]);

        return response()->json($like, 201);
    }

    public function destroy(Request $request)
    {
        $data = $request->validate([
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|string',
        ]);

        Like::where([
            'user_id' => $request->user()->id,
            'likeable_id' => $data['likeable_id'],
            'likeable_type' => $data['likeable_type'],
        ])->delete();

        return response()->noContent();
    }
}
