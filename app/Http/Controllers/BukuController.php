<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Buku;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'selesai' => 'nullable|boolean',
        ]);

        Buku::create([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'selesai' => $request->boolean('selesai'),
        ]);

        return redirect()->route('buku.index')->with('status', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'selesai' => 'nullable|boolean',
        ]);

        $buku->update([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'selesai' => $request->boolean('selesai'),
        ]);

        return redirect()->route('buku.index')->with('status', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('status', 'Buku berhasil dihapus');
    }

    public function show($id)
    {
        $bukus = [
           ['judul' => 'Belajar laravel', 'penulis' => 'Ali', 'status' => 'Done'],
           ['judul' => 'Mastering eloquent', 'penulis' => 'Budi', 'status' => 'Process'],
           ['judul' => 'wow', 'penulis' => 'reza', 'status' => 'Process']
        ];
        return $bukus[$id-1]['judul'] . ' -oleh: ' . $bukus[$id-1]['penulis'] . ' -status: ' . $bukus[$id-1]['status'];
    }
}
