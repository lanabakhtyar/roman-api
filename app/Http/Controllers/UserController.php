<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    //from calling this function you can create a new user with a given role 
    //this function will go through a middleware where only the superadmin can access it aka(checking for superadmin role through the middleware)
public function index(Request $request)
{
    $users = User::with(['orders']) // eager load orders
        ->search($request->term ?? null) // search by name/email
        ->role($request->role ?? null)   // filter by role
        ->orderBy(
            $request->sort_by ?? 'created_at',
            $request->direction === 'asc' ? 'asc' : 'desc'
        )
        ->paginate(15);

    return response()->json($users);
}

    public function store(Request $request){
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'role' => 'required|in:admin,superadmin',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
    ]);

    return response()->json([
        'message' => 'User created successfully',
        'user' => $user,
    ]);
    }
}
