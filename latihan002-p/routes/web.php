<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ganti route dan return - soal 01
Route::get('/halo', function () {
    return 'Halo Laravel!';
});

// menggunakan function dan variabel - soal 02
Route::get('/profil/{nama}', function ($nama) {
    return 'Nama saya: ' . $nama ;
});
