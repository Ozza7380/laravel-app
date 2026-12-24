<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = [
           // ['judul' => 'Belajar laravel', 'penulis' => 'Ali', 'status' => 'Done'],
           // ['judul' => 'Mastering eloquent', 'penulis' => 'Budi', 'status' => 'Process'],
           // ['judul' => 'wow', 'penulis' => 'reza', 'status' => 'Process']
        ];
        return view('buku.index', compact('bukus'));
    }

    public function show($id)
    {
        return "Detail buku #$id";
    }
}
