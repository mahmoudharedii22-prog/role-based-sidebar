<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store()
    {
        $attributes = request()->validate([
            'email' => ['email', 'required', 'max:255'],
            'password' => ['required', 'min:6'],
        ]);
        // attemp with if

        if (! Auth::attempt($attributes)) {
            throw ValidationException::withMessages([
                'mismatch' => 'Sorry , those credentials do not match',
            ]);
        }
        // regenerate the token
        request()->session()->regenerate();

        // redirect
        if (Auth::user()->role == 1) {
            return redirect(route('admin.dashboard'));
        }

        return redirect(route('user.home'));
    }

    public function delete()
    {
        Auth::logout();

        return redirect(route('login'))->with('bye', 'See you later');

    }
}
