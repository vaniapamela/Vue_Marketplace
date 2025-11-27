<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/produk', function () {
    return view('produk.produk');
});
Route::get('/produk/{id}', function ($id) {
    return view('produk.produk-detail', ['id' => $id]);
});
Route::get('/kontak', function () {
    return view('kontak.kontak');
});
Route::get('/beranda', function () {
    return view('beranda.beranda');
});
