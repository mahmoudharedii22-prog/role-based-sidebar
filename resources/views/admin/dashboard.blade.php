@extends('layouts.sidebar')

@section('content')
    <div class="flex flex-col gap-6">

        <h1 class="text-3xl font-bold mb-6">Dashboard Overview</h1>

        <div class="grid grid-cols-3 gap-6">

            <div class="bg-white rounded shadow p-6 text-center">
                <p class="text-gray-500">Users</p>
                <p class="text-2xl font-bold">{{ $user_count }}</p>
            </div>

            <div class="bg-white rounded shadow p-6 text-center">
                <p class="text-gray-500">Admins</p>
                <p class="text-2xl font-bold">{{ $admin_count }}</p>
            </div>

            <div class="bg-white rounded shadow p-6 text-center">
                <p class="text-gray-500">Total Users</p>
                <p class="text-2xl font-bold">{{ $count }}</p>
            </div>
        </div>
    </div>
@endsection
