@extends('layouts.sidebar')

@section('content')
    <div class="flex flex-col gap-6">
        <h1 class="text-3xl font-bold mb-6">Users List</h1>

        <div class="grid grid-cols-3 gap-6">
            @foreach ($users as $user)
                <div class="bg-white rounded shadow p-4 hover:shadow-lg transition">
                    <p class="font-semibold text-lg">Username: {{ $user->name }}</p>
                    <p class="text-gray-600">Email: {{ $user->email }}</p>
                    <p class="text-gray-500 text-sm">Role: {{ $user->role ? 'Admin' : 'User' }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
