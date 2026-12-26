{{--
    Layout utama aplikasi (resources/views/layouts/app.blade.php).
    Catatan implementasi:
    - File ini dipakai sebagai template dasar oleh halaman lain via @extends('layouts.app').
    - @yield('title', 'Laravel app') menampilkan judul halaman; jika section 'title' tidak diisi, pakai nilai default.
    - @yield('konten') adalah area utama tempat konten halaman anak dirender (diisi dengan @section('konten') ... @endsection).
    - Header/footer didefinisikan di sini agar konsisten di seluruh halaman.
--}}
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Laravel app')</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    </head>
    <body>
        <header>
            <h1>Perpustakaan</h1>
        </header>

        <main>
            @yield('konten')
        </main>

        <footer>
            <small>&copy; 2026 Perpustakaan. All rights reserved.</small>
        </footer>
    </body>
</html>