<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        return 'Daftar buku';
    }

    public function show($id)
    {
        return "Detail buku #$id";
    }
}
