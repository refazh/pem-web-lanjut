<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ganti route dan return
Route::get('halo', function () {
    return 'Halo Dinamika!';
});

// menggunakan function dan variabel
Route::get('profil/{nama}', function ($nama) {
    return 'Halo ' . $nama;
});
