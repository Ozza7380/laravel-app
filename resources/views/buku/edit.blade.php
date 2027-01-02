{{-- Halaman form edit buku, memakai layout utama --}}
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}?v={{ filemtime(public_path('css/buku.css')) }}">
@endpush

@section('title', 'Edit Buku')

@section('konten')

<h1 class="judul-buku">Edit Buku</h1>

<p class="kembali-buku">
    <a href="{{ route('buku.index') }}">&larr; Kembali ke Daftar Buku</a>
</p>

{{-- Ringkasan error validasi (misalnya judul/penulis dikosongkan) --}}
@if ($errors->any())
    <div class="alert-error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Form update: HTML tidak mendukung PUT langsung, jadi spoofing via @method('PUT') --}}
<form class="form-tambah-buku" method="POST" action="{{ route('buku.update', $buku->id) }}">
    @csrf
    @method('PUT')

    <h2>Data Buku</h2>

    <div class="form-grup">
        <label for="judul">Judul</label>
        <input
            type="text"
            id="judul"
            name="judul"
            value="{{ old('judul', $buku->judul) }}"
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
            value="{{ old('penulis', $buku->penulis) }}"
            required
            maxlength="255"
            placeholder="Contoh: Ali"
        >
        @error('penulis')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="url">URL Buku</label>
        <input
            type="url"
            id="url"
            name="url"
            value="{{ old('url', $buku->url) }}"
            required
            maxlength="2048"
            placeholder="https://contoh.com/buku"
        >
        @error('url')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="rating">Rating (1-5, opsional)</label>
        <select id="rating" name="rating">
            <option value="">-- Pilih rating --</option>
            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ (string) old('rating', $buku->rating) === (string) $i ? 'selected' : '' }}>
                    {{ $i }} / 5
                </option>
            @endfor
        </select>
        @error('rating')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="summary">Ringkasan (opsional)</label>
        <textarea
            id="summary"
            name="summary"
            rows="4"
            maxlength="2000"
            placeholder="Ringkasan singkat isi buku"
        >{{ old('summary', $buku->summary) }}</textarea>
        @error('summary')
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
            {{ old('selesai', $buku->selesai) ? 'checked' : '' }}
        >
        <label for="selesai">Sudah selesai dibaca</label>
    </div>

    <div class="form-aksi">
        <button type="submit">Simpan Perubahan</button>
        <a class="btn-batal" href="{{ route('buku.index') }}">Batal</a>
    </div>
</form>

@endsection

@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
