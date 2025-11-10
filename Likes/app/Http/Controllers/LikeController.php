<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LikeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'post_id' => 'required|integer'
        ]);
        $exists = Like::where('user_id',$request->user_id)->where('post_id',$request->post_id)->exists();
        if($exists)
        {
            return response()->json(['message'=>'Already Liked'],409);
        }
        Like::create($request->all());
        return response()->json(['message'=>'Liked Successfully'],201);
    }
    public function destroy($id)
    {
        Like::destroy($id);
        return response()->json(['message'=>'Unliked']);
    }
    public function countLikes($post_id)
    {
        $count = Like::where('post_id',$post_id)->count();
        return response()->json(['Likes_Count'=>$count]);
    }
}
