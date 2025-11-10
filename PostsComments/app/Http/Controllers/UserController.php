<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return User::all();
    }
    public function show($id)
    {
        return User::findOrFail($id);
    }

    public function store(Request $request) {
        $user = User::create([
            'name' => $request->input('name'),
            'email'=> $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
        return response($user, 201);
    }
    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->input('name', $user->name),
            'email'=> $request->input('email', $user->email),
        ]);
        return $user;
    }
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'User deleted']);
    }
}
