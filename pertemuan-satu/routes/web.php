<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return "Halo Praktikum Laravel!";
});

Route::get('/profil/{nama}/{umur}', function ($nama, $umur) {
    return "Nama saya $nama, umur
saya $umur tahun.";
});

