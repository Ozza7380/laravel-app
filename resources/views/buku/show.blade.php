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
        <p>
            @if ($buku->url)
                <a href="{{ $buku->url }}" target="_blank" rel="noopener noreferrer">{{ $buku->judul }}</a>
            @else
                {{ $buku->judul }}
            @endif
        </p>
    </div>

    <div class="form-grup">
        <label>Penulis</label>
        <p>{{ $buku->penulis }}</p>
    </div>

    <div class="form-grup">
        <label>URL</label>
        <p>
            @if ($buku->url)
                <a href="{{ $buku->url }}" target="_blank" rel="noopener noreferrer">{{ $buku->url }}</a>
            @else
                -
            @endif
        </p>
    </div>

    <div class="form-grup">
        <label>Rating</label>
        <p>
            @if ($buku->rating)
                <span class="rating-stars" role="img" aria-label="Rating {{ $buku->rating }} dari 5">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $buku->rating ? 'star-filled' : 'star-empty' }}" aria-hidden="true">&#9733;</span>
                    @endfor
                </span>
            @else
                -
            @endif
        </p>
    </div>

    <div class="form-grup">
        <label>Ringkasan</label>
        <p class="summary-text">{{ $buku->summary ?: '-' }}</p>
    </div>

    <div class="form-grup">
        <label>Status</label>
        <p>{{ $buku->selesai ? 'Done' : 'Process' }}</p>
    </div>

    <div class="form-aksi">
        @if (auth()->check() && auth()->user()->role === 'admin')
            <a class="btn-edit" href="{{ route('buku.edit', $buku->id) }}">Edit</a>
        @endif
        <a class="btn-batal" href="{{ route('buku.index') }}">Kembali</a>
    </div>
</div>

@endsection

@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
