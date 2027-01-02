{{-- Halaman detail buku, memakai layout utama --}}
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}?v={{ filemtime(public_path('css/buku.css')) }}">
@endpush

@section('title', 'Detail Buku')

@section('konten')

<h1 class="judul-buku">Detail Buku</h1>

<p class="kembali-buku">
    <a href="{{ route('buku.index') }}">&larr; Kembali ke Daftar Buku</a>
</p>

<div class="form-tambah-buku">
    <h2>Informasi Buku</h2>

    <div class="form-grup">
        <label>Judul</label>
        <p>{{ $buku->judul }}</p>
    </div>

    <div class="form-grup">
        <label>Penulis</label>
        <p>{{ $buku->penulis }}</p>
    </div>

    <div class="form-grup">
        <label>Status</label>
        <p>{{ $buku->selesai ? 'Done' : 'Process' }}</p>
    </div>

    <div class="form-aksi">
        <a class="btn-edit" href="{{ route('buku.edit', $buku->id) }}">Edit</a>
        <a class="btn-batal" href="{{ route('buku.index') }}">Kembali</a>
    </div>
</div>

@endsection

@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
