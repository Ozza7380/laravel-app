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

    public function store(Request $request)
    {
        Buku::create($request->only(['judul', 'penulis']));
        return redirect('/buku');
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
