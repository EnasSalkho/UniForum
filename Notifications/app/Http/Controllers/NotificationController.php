<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function store(Request $request)
    {
         Notification::create([
            'user_id'=>$request->user_id,
            'type'=>$request->type,
            'message'=>$request->message,
            'is_read'=>0
        ]);
        return response()->json(['message'=>'Notification created'],201);
    }
    public function index($userId)
    {
        return Notification::where('user_id', $userId)->get();
    }
    public function markAsRead($id)
    {
        Notification::where('id', $id)->update(['is_read'=>true]);
        return response()->json(['message'=>'Notification marked as read']);
    }
}
