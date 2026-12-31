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

{{-- Notifikasi sukses setelah menambah buku --}}
@if (session('status'))
    <div class="alert-sukses" role="status">
        {{ session('status') }}
    </div>
@endif

{{-- Ringkasan error validasi --}}
@if ($errors->any())
    <div class="alert-error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Form tambah buku baru (POST /buku ke BukuController@store) --}}
<form class="form-tambah-buku" method="POST" action="{{ route('buku.store') }}">
    @csrf

    <h2>Tambah Buku</h2>

    <div class="form-grup">
        <label for="judul">Judul</label>
        <input
            type="text"
            id="judul"
            name="judul"
            value="{{ old('judul') }}"
            required
            maxlength="255"
            placeholder="Contoh: Belajar Laravel"
        >
        @error('judul')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="penulis">Penulis</label>
        <input
            type="text"
            id="penulis"
            name="penulis"
            value="{{ old('penulis') }}"
            required
            maxlength="255"
            placeholder="Contoh: Ali"
        >
        @error('penulis')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-cek">
        {{-- Hidden input memastikan nilai 0 terkirim saat checkbox tidak dicentang --}}
        <input type="hidden" name="selesai" value="0">
        <input
            type="checkbox"
            id="selesai"
            name="selesai"
            value="1"
            {{ old('selesai') ? 'checked' : '' }}
        >
        <label for="selesai">Sudah selesai dibaca</label>
    </div>

    <button type="submit">Tambah Buku</button>
</form>

<table class="daftar-buku">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        {{-- Menggunakan komponen ItemBuku untuk menampilkan setiap buku --}}
        @forelse ($bukus as $buku)
            <x-item-buku :buku="$buku" />
        @empty
            <tr>
                <td colspan="4">Belum ada buku.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Menutup section "konten" --}}
@endsection

{{-- Override copyright footer khusus halaman daftar buku --}}
@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
