<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // PRODUK
use App\Http\Controllers\CalculatorController; // CALCULATOR
use App\Http\Controllers\KaryawanController; // FORM KARYAWAN
use App\Http\Controllers\DiskonController; // DISKON
use App\Http\Controllers\LuasKelilingController; // LUAS DAN KELILING PERSEGI
use App\Http\Controllers\LuasPermVolume; // LUAS PERMUKAAN DAN VOLUME KUBUS

Route::get('/', function () {
    return view('welcome');
});

// PRODUK
Route::get('products', [ProductController::class, 'products']);
Route::get('xproducts', [ProductController::class, 'detailproducts']);
Route::get('nota/{id}/{nama}', [ProductController::class, 'noteproducts']);

// CALCULATOR
Route::get('calculator', [CalculatorController::class, 'formcalculator']); 
Route::post('calculator/add', [CalculatorController::class, 'add']); 
Route::post('calculator/subtract', [CalculatorController::class, 'subtract']); 
Route::post('calculator/multiply', [CalculatorController::class, 'multiply']); 
Route::post('calculator/divide', [CalculatorController::class, 'divide']); 

// FORM KARYAWAN
Route::get('formkaryawan', [KaryawanController::class, 'formkaryawan']); 
Route::post('formkaryawan/insertkaryawan', [KaryawanController::class, 'insertkaryawan']); 

// DISKON
Route::get('diskon', [DiskonController::class, 'formdiskon']); 
Route::post('diskon/hitungdiskon', [DiskonController::class, 'hitungdiskon']); 

// LUAS DAN KELILING PERSEGI
Route::get('luaskeliling', [LuasKelilingController::class, 'formluaskeliling']); 
Route::post('luaskeliling/hitungluaskeliling', [LuasKelilingController::class, 'hitungluaskeliling']);
Route::post('luaskeliling/hitungluas', [LuasKelilingController::class, 'hitungluas']);
Route::post('luaskeliling/hitungkeliling', [LuasKelilingController::class, 'hitungkeliling']);

// LUAS PERMUKAAN DAN VOLUME KUBUS
Route::get('luaspermvolume', [LuasPermVolume::class, 'luaspermvolume']); 
Route::post('luaspermvolume/hitungluaspermvolume', [LuasPermVolume::class, 'hitungluaspermvolume']); 
Route::post('luaspermvolume/hitungluas', [LuasPermVolume::class, 'hitungluas']); 
Route::post('luaspermvolume/hitungvolume', [LuasPermVolume::class, 'hitungvolume']);