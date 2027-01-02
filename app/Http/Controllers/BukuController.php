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
            'url' => 'required|url:http,https|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'summary' => 'nullable|string|max:2000',
            'selesai' => 'nullable|boolean',
        ]);

        Buku::create([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'url' => $validated['url'],
            'rating' => $validated['rating'] ?? null,
            'summary' => $validated['summary'] ?? null,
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
            'url' => 'required|url:http,https|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'summary' => 'nullable|string|max:2000',
            'selesai' => 'nullable|boolean',
        ]);

        $buku->update([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'url' => $validated['url'],
            'rating' => $validated['rating'] ?? null,
            'summary' => $validated['summary'] ?? null,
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
        $buku = Buku::findOrFail($id);
        return view('buku.show', compact('buku'));
    }
}
