<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Login</title>
</head>

<body class="h-full bg-gray-900 flex items-center justify-center">

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 w-full max-w-sm">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center">
            @if (session()->get('success'))
                <h2 class="mt-10 text-m font-bold tracking-tight text-green-400"> {{ session()->get('success') }}</h2>
            @elseif (session()->get('bye'))
                <h2 class="mt-10 text-m font-bold tracking-tight text-red-400"> {{ session()->get('bye') }} ,,,</h2>
            @endif

            <h2 class="mt-10 text-2xl font-bold tracking-tight text-white">Sign in to your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form action="/" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-100">Email address</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" autocomplete="email"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm" />
                        @error('email')
                            <strong class="text-red-500"> {{ $message }}</strong>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-100">Password</label>
                    <div class="mt-2">
                        <input id="password" type="password" name="password"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm" />
                        @error('password')
                            <strong class="text-red-500"> {{ $message }}</strong>
                        @enderror
                        @error('mismatch')
                            <strong class="text-red-500"> {{ $message }}</strong>
                        @enderror
                    </div>
                </div>

                <div>

                    <button type="submit"
                        class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                        Sign in
                    </button>
                </div>
            </form>

            <p class="mt-10 text-center text-sm text-gray-400">
                Not a member?
                <a href="/register" class="font-semibold text-indigo-400 hover:text-indigo-300">Register here</a>
            </p>
        </div>
    </div>
</body>

</html>
