{{-- Menampilkan satu item buku (model Buku diterima dari properti $buku pada ItemBuku) --}}
<tr>
    <td>{{ $buku->judul }}</td>
    <td>{{ $buku->penulis }}</td>
    <td>{{ $buku->selesai ? 'Done' : 'Process' }}</td>
    <td>
        <a class="btn-edit" href="{{ route('buku.edit', $buku->id) }}">Edit</a>
    </td>
</tr>
