<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ganti route dan return
Route::get('halo', function () {
    return 'Halo Laravel Praktikum!';
});

// menggunakan function dan variabel
Route::get('profil/{nama}/{umur}', function ($nama, $umur) {
    return 'Halo ' . $nama . ', umur saya ' . $umur . ' tahun.';
});
