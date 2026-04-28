<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-lg p-8 rounded-2xl shadow-2xl">

    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
        Edit Contact
    </h2>

    <form method="POST" action="/contact/update/{{ $contact->id }}" class="space-y-4">
        @csrf

        <!-- NAMA -->
        <input name="nama"
               value="{{ $contact->nama }}"
               placeholder="Nama"
               class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-400">

        <!-- EMAIL -->
        <input name="email"
               value="{{ $contact->email }}"
               placeholder="Email"
               class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-400">

        <!-- TELEPON / NO HP -->
        <input name="telepon"
               value="{{ $contact->no_hp ?? $contact->telepon }}"
               placeholder="No HP"
               class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-400">

        <!-- ALAMAT -->
        <input name="alamat"
               value="{{ $contact->alamat }}"
               placeholder="Alamat"
               class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-400">

        <!-- BUTTON -->
        <button type="submit"
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-3 rounded-lg font-semibold transition">
            Update Contact
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="/welcome" class="text-blue-600 text-sm">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>