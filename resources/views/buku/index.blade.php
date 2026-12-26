{{-- Menggunakan layout utama layouts/app.blade.php sebagai kerangka halaman --}}
@extends('layouts.app')

@push('styles')
    {{-- Menambahkan file CSS khusus untuk halaman buku --}}
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}?v={{ filemtime(public_path('css/buku.css')) }}">
@endpush

{{-- Mengisi section "title" yang akan ditampilkan pada @yield('title') di layout --}}
@section('title', 'Daftar Buku')

{{-- Mulai section "konten"; isinya akan dirender di @yield('konten') pada layout --}}
@section('konten')

<h1 class="judul-buku">Daftar Buku</h1>

<table class="daftar-buku">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        {{-- Menggunakan komponen ItemBuku untuk menampilkan setiap buku --}}
        @foreach ($bukus as $buku)
            <x-item-buku :buku="$buku" />
        @endforeach
    </tbody>
</table>

{{-- Menutup section "konten" --}}
@endsection

{{-- Override copyright footer khusus halaman daftar buku --}}
@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
