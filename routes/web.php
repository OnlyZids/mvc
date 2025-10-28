<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('beranda_tiket');
});

Route::get('/beranda', function () {
    return view('beranda');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});

// ini adalah route untuk form tambah produk
Route::get('/form-produk', function () {
    return view('form-produk');
});

Route::post('/kirim-produk', function (Request $request) { 
    $nama = $request->input('nama'); 
    $harga = $request->input('harga'); 
    $kategori = $request->input('kategori'); 
 
    return "Produk bernama <b>$nama</b> dengan harga <b>Rp$harga</b> 
termasuk kategori <b>$kategori</b> berhasil dikirim!"; 
});

// ini adalah route untuk form edit produk
Route::get('/produk/edit', function () { 
    return view('edit-produk'); 
}); 

// ini adalah untuk mengubah data produk
Route::put('/produk/update', function (Request $request) { 
    $namaBaru = $request->input('nama'); 
    $hargaBaru = $request->input('harga'); 
    $kategoriBaru = $request->input('kategori'); 
 
    return "Data produk berhasil diperbarui menjadi:<br> 
            <b>Nama:</b> $namaBaru <br> 
            <b>Harga:</b> Rp$hargaBaru <br> 
            <b>Kategori:</b> $kategoriBaru"; 
});

// ini adalah route untuk form edit harga produk saja
Route::get('/produk/edit-harga', function () { 
    return view('edit-harga'); 
}); 

Route::patch('/produk/update-harga', function (Request $request) { 
    $hargaBaru = $request->input('harga'); 
 
    return "Harga produk berhasil diperbarui menjadi <b>Rp$hargaBaru</b> 
(tanpa mengubah data lain)."; 
}); 

// ini adalah route dengan parameter
Route::get('/profil/{nama}', function ($nama) { 
return view('profil', ['nama' => $nama]); 
});

// ini adalah route dengan multiple parameter
Route::get('/produk/{kategori}/{id}', function ($kategori, $id) { 
return "Kategori: <b>$kategori</b> <br> ID Produk: <b>$id</b>"; 
}); 

// ini tugas membuat tugas tiket wisata
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) { 
return view('tiket', ['tempat' => $tempat, 'harga' => $harga]); 
}); 