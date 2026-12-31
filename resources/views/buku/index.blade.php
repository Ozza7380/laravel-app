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

{{-- Modal konfirmasi hapus (dipicu tombol Delete di tiap baris) --}}
<div id="modal-hapus" class="modal-hapus" hidden>
    <div class="modal-konten" role="dialog" aria-modal="true" aria-labelledby="modal-hapus-judul">
        <h2 id="modal-hapus-judul">Hapus Buku</h2>
        <p>
            Yakin ingin menghapus buku <strong id="modal-hapus-nama"></strong>?
            Tindakan ini tidak bisa dibatalkan.
        </p>

        <form id="form-hapus" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="modal-aksi">
                <button type="button" class="btn-batal" id="batal-hapus">Batal</button>
                <button type="submit" class="btn-hapus-konfirmasi">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

{{-- Menutup section "konten" --}}
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('modal-hapus');
        const form = document.getElementById('form-hapus');
        const nama = document.getElementById('modal-hapus-nama');
        const batal = document.getElementById('batal-hapus');

        function tutupModal() {
            modal.hidden = true;
            form.action = '';
            nama.textContent = '';
        }

        document.querySelectorAll('.btn-hapus').forEach(function (button) {
            button.addEventListener('click', function () {
                form.action = button.dataset.hapusUrl;
                nama.textContent = button.dataset.judul || '';
                modal.hidden = false;
            });
        });

        batal.addEventListener('click', tutupModal);

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.hidden) {
                tutupModal();
            }
        });
    })();
</script>
@endpush

{{-- Override copyright footer khusus halaman daftar buku --}}
@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
