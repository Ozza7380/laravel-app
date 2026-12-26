{{-- Halaman landing page peminjaman buku --}}
@extends('layouts.app')

@section('title', 'Peminjaman Buku')

@push('styles')
    {{-- Style khusus halaman beranda --}}
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
@endpush

@section('konten')
    {{-- Bagian hero / ajakan utama --}}
    <section class="hero">
        <p class="hero-tag">Perpustakaan Digital</p>
        <h1 class="hero-title">Pinjam Buku Favoritmu dengan Mudah</h1>
        <p class="hero-text">
            Temukan koleksi buku pilihan dan lakukan peminjaman dengan cepat.
            Baca lebih banyak, belajar lebih jauh.
        </p>
        <a class="btn-primary" href="{{ url('/buku') }}">Lihat Daftar Buku</a>
    </section>

    {{-- Keunggulan singkat layanan --}}
    <section class="features">
        <div class="feature-card">
            <h3>Koleksi Lengkap</h3>
            <p>Beragam judul buku tersedia untuk menemani kebutuhan bacamu.</p>
        </div>
        <div class="feature-card">
            <h3>Peminjaman Mudah</h3>
            <p>Proses sederhana sehingga kamu bisa langsung mulai membaca.</p>
        </div>
        <div class="feature-card">
            <h3>Gratis</h3>
            <p>Akses koleksi perpustakaan tanpa biaya peminjaman.</p>
        </div>
    </section>
@endsection
