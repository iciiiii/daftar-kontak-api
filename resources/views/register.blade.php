<!-- resources/views/register.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-2xl">

    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
        Daftar Akun
    </h2>

    <form method="POST" action="/register" class="space-y-4">
        @csrf

        <input name="name" placeholder="Nama Lengkap"
               class="w-full border p-3 rounded-lg">

        <input name="email" placeholder="Email"
               class="w-full border p-3 rounded-lg">

        <input type="password" name="password" placeholder="Password"
               class="w-full border p-3 rounded-lg">

        <input type="password" name="password_confirmation"
               placeholder="Konfirmasi Password"
               class="w-full border p-3 rounded-lg">

        <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg">
            Daftar
        </button>
    </form>

    <p class="text-center mt-4">
        Sudah punya akun?
        <a href="/" class="text-blue-600">Login</a>
    </p>

</div>

</body>
</html>