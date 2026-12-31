<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\Routes;

Route::get('/', function () {
   return view('home');
});

Route::get('/__health', fn() => response()->json(['ok' => true]));

Route::get('/hello', fn() => view('hello', ['nama'=>'Ali']));

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku', [BukuController::class, 'store']);
Route::get('/buku/{id}', [BukuController::class, 'show']);
