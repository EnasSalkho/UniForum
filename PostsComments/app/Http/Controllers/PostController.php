<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::with('comments.user')->get();
    }
    public function store(Request $request)
    {
        $post = Post::create([
           'user_id' => $request->user_id,
           'title' => $request->title,
           'explain' => $request->explain,
        ]);
        return $post;
    }
    public function show($id)
    {
        return Post::with('comments.user')->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->only(['title','explain']));
        return $post;
    }
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }
}
