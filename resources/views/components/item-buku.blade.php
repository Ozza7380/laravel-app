{{-- Menampilkan satu item buku (data diterima dari properti $buku pada ItemBuku) --}}
<li>{{ $buku['judul'] }} - oleh: {{ $buku['penulis'] }} - status: {{ $buku['status'] }}</li>
