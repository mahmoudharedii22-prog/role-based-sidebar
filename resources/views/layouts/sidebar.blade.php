<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Dashboard</title>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <aside class="w-64 bg-indigo-600 text-white p-6">
            <a href="/admin/dashboard">
                <h2 class="text-xl font-bold mb-8">Dashboard</h2>
            </a>
            <nav class="space-y-4">
                <a href="/admin/show-users"
                    class="{{ request()->is('admin/show-users') ? 'bg-indigo-500' : '' }} block p-2 rounded hover:bg-indigo-500">
                    Users
                </a>


                <form method="POST" action="/logout">
                    @csrf
                    <button class="w-full text-left block p-2 rounded hover:bg-indigo-500">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            @yield('content')
        </main>

    </div>

</body>

</html>
