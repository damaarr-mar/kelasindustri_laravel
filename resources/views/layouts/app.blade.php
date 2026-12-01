<!DOCTYPE html>
<!-- Menandakan dokumen menggunakan HTML5 -->

<html lang="id">
<!-- Mengatur bahasa halaman menjadi Bahasa Indonesia -->

<head>
    <!-- Bagian kepala HTML, berisi informasi halaman -->

    <meta charset="UTF-8">
    <!-- Mengatur encoding karakter agar teks dan simbol terbaca dengan benar -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Mengatur tampilan agar responsif di HP, tablet, dan komputer -->

    <title>@yield('title', 'Aplikasi Siswa')</title>
    <!-- Menentukan judul halaman browser, default-nya Aplikasi Siswa -->

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memanggil Tailwind CSS untuk mengatur desain dan tampilan website -->
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">
    <!-- Mengatur tinggi minimal layar, warna latar, warna teks, dan layout flex vertikal -->

    @include('partials.navbar')
    <!-- Memanggil file navbar dari folder partials -->

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Membuat area utama, mengatur lebar, posisi tengah, dan jarak -->

        @include('partials.flash')
        <!-- Menampilkan pesan notifikasi seperti berhasil, gagal, atau informasi -->

        @yield('content')
        <!-- Menyediakan tempat untuk menampilkan isi halaman dari file Blade lain -->
    </main>
    <!-- Menutup area utama -->

    <footer class="border-t border-slate-200 bg-white">
        <!-- Membuat bagian footer dengan garis batas atas dan latar putih -->

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-sm text-slate-500 flex flex-col sm:flex-row sm:justify-between gap-2">
            <!-- Mengatur lebar, posisi, padding, ukuran teks, dan susunan footer -->

            <span>Aplikasi Manajemen Data Siswa &middot; Laravel</span>
            <!-- Menampilkan nama aplikasi dan framework Laravel -->

            <span>Kelas Industri &middot; Tahun 2026</span>
            <!-- Menampilkan keterangan kelas industri dan tahun -->
        </div>
        <!-- Menutup pembungkus footer -->

    </footer>
    <!-- Menutup bagian footer -->

</body>
<!-- Menutup bagian body -->

</html>
<!-- Menutup seluruh dokumen HTML -->