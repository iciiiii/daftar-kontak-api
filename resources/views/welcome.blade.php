<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Contact</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Optional: Animasi halus untuk card */
        .contact-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .contact-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-blue-600 text-white p-4 flex justify-between items-center">
    <h1 class="font-bold text-lg">📒 Dashboard Contact</h1>
    <a href="/logout" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</a>
</nav>

<div class="max-w-5xl mx-auto p-6">

    <!-- FORM TAMBAH CONTACT -->
    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-xl font-bold mb-4">Tambah Contact</h2>
        <form method="POST" action="/contact" class="grid md:grid-cols-2 gap-3">
            @csrf
            <input name="nama" placeholder="Nama" class="border p-2 rounded focus:ring-2 focus:ring-blue-400">
            <input name="email" placeholder="Email" class="border p-2 rounded focus:ring-2 focus:ring-blue-400">
            <input name="telepon" placeholder="Telepon" class="border p-2 rounded focus:ring-2 focus:ring-blue-400">
            <input name="alamat" placeholder="Alamat" class="border p-2 rounded focus:ring-2 focus:ring-blue-400 md:col-span-2">
            <button class="bg-blue-600 text-white py-2 rounded md:col-span-2 hover:bg-blue-700">+ Tambah Contact</button>
        </form>
    </div>

    <!-- SEARCH -->
    <div class="bg-white p-4 rounded-xl shadow mb-6">
        <form method="GET" action="/welcome" class="flex gap-2">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nomor HP..." class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400">
            <button class="bg-blue-600 text-white px-4 rounded hover:bg-blue-700">Cari</button>
            <a href="/welcome" class="bg-gray-400 text-white px-4 rounded flex items-center hover:bg-gray-500">Reset</a>
        </form>
    </div>

    <!-- LIST CONTACT -->
    <div class="grid md:grid-cols-2 gap-4">
        @foreach($contacts as $c)
        <div class="contact-card bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-lg font-bold text-gray-800">{{ $c->nama }}</h3>
            <p class="text-gray-600">📧 {{ $c->email }}</p>
            <p class="text-gray-600">📞 {{ $c->no_hp }}</p>
            <p class="text-gray-500 text-sm">{{ $c->alamat }}</p>

            <!-- BUTTON ACTION -->
            <div class="flex gap-2 mt-4">
                <!-- Edit -->
                <a href="/contact/edit/{{ $c->id }}" class="bg-yellow-400 px-3 py-1 rounded text-white hover:bg-yellow-500">Edit</a>

                <!-- 🔥 Delete dengan Konfirmasi -->
                <form action="/contact/delete/{{ $c->id }}" method="POST" class="delete-form" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 px-3 py-1 rounded text-white hover:bg-red-600 delete-btn">
                        Hapus
                    </button>
                </form>

                <!-- WhatsApp -->
                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $c->no_hp)) }}" target="_blank" class="bg-green-500 px-3 py-1 rounded text-white hover:bg-green-600">
                    WhatsApp
                </a>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- ✅ JavaScript untuk Konfirmasi Hapus -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formElement = this;
            
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Optional: Tampilkan loading
                    Swal.fire({
                        title: 'Menghapus...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    
                    // Submit form setelah konfirmasi
                    formElement.submit();
                }
            });
        });
    });
});
</script>

</body>
</html>