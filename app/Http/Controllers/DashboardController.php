<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function show()
    {
        $count = User::count();

        $user_count = User::where('role', '0')->count();
        $admin_count = User::where('role', '1')->count();

        return view('admin.dashboard', ['count' => $count,
            'user_count' => $user_count,
            'admin_count' => $admin_count]);
    }

    public function users()
    {
        $users = User::all();

        return view('admin.show-users', ['users' => $users]);

    }
}
