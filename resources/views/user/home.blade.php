<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Welcome User</title>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white rounded shadow p-8 max-w-md w-full text-center">
        <h1 class="text-3xl font-bold mb-4">Welcome, {{ $user->name }}!</h1>

        <p class="text-gray-600 mb-2"><strong>Email:</strong> {{ $user->email }}</p>
        <p class="text-gray-600 mb-2"><strong>Role:</strong> {{ $user->role ? 'Admin' : 'User' }}</p>

        @isset($user->created_at)
            <p class="text-gray-400 text-sm mt-4">Account created on: {{ $user->created_at->format('d M Y') }}</p>
        @endisset



        <form method="POST" action="/logout">
            @csrf
            <div class="mt-6 flex justify-center gap-4">
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-400">Logout</button>
        </form>
    </div>
    </div>

</body>

</html>
