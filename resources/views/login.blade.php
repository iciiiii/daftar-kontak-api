<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-purple-600 to-blue-500 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-2xl">

    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
        Login Akun
    </h2>

    <!-- FLASH MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-center">
            Email atau password salah
        </div>
    @endif

    <form method="POST" action="/login" class="space-y-4">
        @csrf

        <!-- EMAIL -->
        <input name="email"
               placeholder="Email"
               class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400">

        <!-- PASSWORD -->
        <input name="password"
               type="password"
               placeholder="Password"
               class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400">

        <!-- BUTTON -->
        <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-semibold transition">
            Login
        </button>
    </form>

    <p class="text-center mt-4 text-sm text-gray-500">
        Belum punya akun?
        <a href="/register" class="text-blue-600 font-semibold">Daftar</a>
    </p>

</div>

</body>
</html>