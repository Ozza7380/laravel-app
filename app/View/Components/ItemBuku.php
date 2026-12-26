<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Komponen Blade untuk menampilkan satu item buku.
 *
 * Contoh pemanggilan di view:
 * <x-item-buku :buku="$buku" />
 */
class ItemBuku extends Component
{
    /**
     * Data buku yang akan ditampilkan.
     * Properti public otomatis tersedia di view komponen.
     */
    public array $buku;

    /**
     * Buat instance komponen baru.
     * Menerima data buku dari atribut :buku pada pemanggilan komponen.
     */
    public function __construct(array $buku)
    {
        $this->buku = $buku;
    }

    /**
     * Tentukan view yang merender komponen ini.
     */
    public function render(): View|Closure|string
    {
        return view('components.item-buku');
    }
}
