{{-- Menampilkan satu item buku (data diterima dari properti $buku pada ItemBuku) --}}
<tr>
    <td>{{ $buku['judul'] }}</td>
    <td>{{ $buku['penulis'] }}</td>
    <td>{{ $buku['status'] }}</td>
</tr>
