{{-- Menggunakan layout utama layouts/app.blade.php sebagai kerangka halaman --}}
@extends('layouts.app')

{{-- Mengisi section "title" yang akan ditampilkan pada @yield('title') di layout --}}
@section('title', 'Daftar Buku')

{{-- Mulai section "konten"; isinya akan dirender di @yield('konten') pada layout --}}
@section('konten')

<x-alert type="success" message="Komponen berhasil dimuat" />

{{-- Membuka daftar tak berurutan untuk menampilkan data buku --}}
<ul>
    {{-- Mengecek apakah koleksi/array $bukus kosong --}}

    @if (count($bukus) == 0)
        {{-- Pesan yang ditampilkan ketika belum ada data buku --}}
        <p>Buku belum ditambahkan.</p>
    @else
        {{-- Menampilkan jumlah buku; {{ }} melakukan escaping agar aman dari XSS --}}
        <p>Jumlah Buku: {{ count($bukus) }}</p>
    {{-- Menutup blok kondisi @if --}}
    @endif

    {{-- Melakukan perulangan untuk setiap item buku pada variabel $bukus --}}
    @foreach ($bukus as $buku)
    {{-- Menampilkan detail buku (judul, penulis, status) sebagai item daftar --}}
    <li>{{ $buku['judul'] }} -oleh: {{ $buku['penulis'] }} -status: {{ $buku['status'] }}</li>
    {{-- Menutup perulangan @foreach --}}
    @endforeach
{{-- Menutup elemen daftar --}}
</ul>
{{-- Menutup section "konten" --}}
@endsection
