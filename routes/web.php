<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Loader\Configurator\Routes;

Route::get('/', function () {
   // return view('welcome');
   return 'hello';
});

Route::get('/__health', fn() => response()->json(['ok' => true]));

Route::get('/hello', fn() => view('hello', ['nama'=>'Ali']));