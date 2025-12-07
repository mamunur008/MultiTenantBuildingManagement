<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }
    public function getAllUserForDropdown(Request $request)
    {
        return User::select('id', 'email', 'name', 'role')
            ->when((request()->has('role') && !empty(request()->role)), function ($query) use ($request) {
                $query->whereIn('role', explode(',', $request->role));
            })->get();
    }

    public function index(Request $request)
    {
        return User::when((request()->has('name') && !empty(request()->name)), function ($query) use ($request) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        })->when((request()->has('email') && !empty(request()->email)), function ($query) use ($request) {
            $query->where('email', 'LIKE', '%' . $request->email . '%');
        })
            ->when((request()->has('role') && !empty(request()->role)), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->get();
        // return User::where('role', 'owner')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,owner', // match database values
        ]);

        return User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
    }

    public function show(User $user)
    {
        return $user;
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->only('name', 'email'));
        return $user;
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted']);
    }
}
