<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index($post_id)
    {
        return Comment::where('post_id', $post_id)->with('user')->get();
    }
    public function show($id)
    {
        return Comment::findOrFail($id);
    }
    public function store(Request $request)
    {
        $comment = Comment::create([
            'post_id' => $request->post_id,
            'user_id' => $request->user_id,
            'text' => $request->text
        ]);

        return $comment;
    }
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update($request->only('text'));
        return $comment;
    }
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return response()->json(['message' => 'Comment deleted']);
    }
}
