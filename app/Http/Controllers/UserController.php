<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function updateRole(User $user)
    {
        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return back();
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back();
        }

        $user->delete();

        return back();
    }
}
