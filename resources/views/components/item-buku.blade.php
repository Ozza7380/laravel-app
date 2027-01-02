{{-- Menampilkan satu item buku (model Buku diterima dari properti $buku pada ItemBuku) --}}
<tr>
    <td>{{ $buku->judul }}</td>
    <td>{{ $buku->penulis }}</td>
    <td>{{ $buku->selesai ? 'Done' : 'Process' }}</td>
    <td class="aksi-buku">
        <a class="btn-detail" href="{{ route('buku.show', $buku->id) }}">Detail</a>
        <a class="btn-edit" href="{{ route('buku.edit', $buku->id) }}">Edit</a>
        <button
            type="button"
            class="btn-hapus"
            data-hapus-url="{{ route('buku.destroy', $buku->id) }}"
            data-judul="{{ $buku->judul }}"
        >Delete</button>
    </td>
</tr>
