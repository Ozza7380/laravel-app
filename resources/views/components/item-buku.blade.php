{{-- Menampilkan satu item buku (model Buku diterima dari properti $buku pada ItemBuku) --}}
<tr>
    <td class="judul-link">
        @if ($buku->url)
            <a href="{{ $buku->url }}" target="_blank" rel="noopener noreferrer">{{ $buku->judul }}</a>
        @else
            {{ $buku->judul }}
        @endif
    </td>
    <td>{{ $buku->penulis }}</td>
    <td>
        @if ($buku->rating)
            <span class="rating-stars" role="img" aria-label="Rating {{ $buku->rating }} dari 5">
                @for ($i = 1; $i <= 5; $i++)
                    <span class="{{ $i <= $buku->rating ? 'star-filled' : 'star-empty' }}" aria-hidden="true">&#9733;</span>
                @endfor
            </span>
        @else
            -
        @endif
    </td>
    <td>{{ $buku->selesai ? 'Done' : 'Process' }}</td>
    <td class="aksi-buku">
        <a class="btn-detail" href="{{ route('buku.show', $buku->id) }}">Detail</a>
        @if (auth()->check() && auth()->user()->role === 'admin')
            <a class="btn-edit" href="{{ route('buku.edit', $buku->id) }}">Edit</a>
            <button
                type="button"
                class="btn-hapus"
                data-hapus-url="{{ route('buku.destroy', $buku->id) }}"
                data-judul="{{ $buku->judul }}"
            >Delete</button>
        @endif
    </td>
</tr>
