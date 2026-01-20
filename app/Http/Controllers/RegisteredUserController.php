<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store()
    {

        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => ['email', 'required', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // redirect
        return redirect(route('login'))->with('success', 'Registerd successfully');
    }

    public function show()
    {
        $user = Auth::user();
        return view('user.home', ['user' => $user]);
    }
}
