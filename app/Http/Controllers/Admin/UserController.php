<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('topics', 'posts')->paginate(20);
        return view('admin.users.index', compact('users'));
    }
    
    public function toggleRole(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя изменить свою роль.');
        }
        
        $newRole = $user->role === 'admin' ? 'user' : ($user->role === 'moderator' ? 'user' : 'moderator');
        $user->update(['role' => $newRole]);
        
        return back()->with('success', "Роль пользователя {$user->name} изменена");
    }
}