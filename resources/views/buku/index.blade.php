<ul>
    @if (count($bukus) == 0)
        <p>Buku belum ditambahkan.</p>
    @else
        <p>Jumlah Buku: {{ count($bukus) }}</p>
    @endif

    @foreach ($bukus as $buku)
    <li>{{ $buku['judul'] }} -oleh: {{ $buku['penulis'] }} -status: {{ $buku['status'] }}</li>
    @endforeach
</ul>