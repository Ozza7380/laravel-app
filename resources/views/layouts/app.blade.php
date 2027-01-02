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
        {{-- Slot untuk CSS tambahan per halaman --}}
        @stack('styles')
    </head>
    <body>
        <header>
            <h1 class="brand">Perpustakaan</h1>
            {{-- Navigasi utama --}}
            <nav class="nav-main">
                <div class="nav-links">
                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="{{ url('/buku') }}">Daftar Buku</a>
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('buku.create') }}">Tambah Buku</a>
                    @endif
                </div>

                <div class="nav-auth">
                    @auth
                        <span class="nav-user">Halo, {{ auth()->user()->name ?? auth()->user()->username }}</span>
                        <a href="{{ route('password.edit') }}">Ganti Password</a>
                        <form class="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main>
            @yield('konten')
        </main>

        <footer>
            {{-- Footer bisa dioverride oleh halaman anak via @section('footer') --}}
            @section('footer')
                <small>&copy; 2026 Perpustakaan. All rights reserved.</small>
            @show
        </footer>

        {{-- Slot untuk JavaScript tambahan per halaman --}}
        @stack('scripts')
    </body>
</html>