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

// FORM KARYAWAN
Route::get('formkaryawan', [KaryawanController::class, 'formkaryawan']); 
Route::post('insertkaryawan', [KaryawanController::class, 'insertkaryawan']); 

// CALCULATOR
Route::get('calculator', [CalculatorController::class, 'formcalculator']); 
Route::post('calculator/add', [CalculatorController::class, 'add']); 
Route::post('calculator/subtract', [CalculatorController::class, 'subtract']); 
Route::post('calculator/multiply', [CalculatorController::class, 'multiply']); 
Route::post('calculator/divide', [CalculatorController::class, 'divide']); 

// DISKON
Route::get('diskon', [DiskonController::class, 'formdiskon']); 
Route::post('diskon/hitungdiskon', [DiskonController::class, 'hitungdiskon']); 

// LUAS DAN KELILING PERSEGI
Route::get('luaskeliling', [LuasKelilingController::class, 'formluaskeliling']); 
Route::post('luaskeliling/hitungluaspersegi', [LuasKelilingController::class, 'hitungluaspersegi']);
Route::post('luaskeliling/hitungkelilingpersegi', [LuasKelilingController::class, 'hitungkelilingpersegi']);

Route::post('luaskeliling/hitungluaslingkaran', [LuasKelilingController::class, 'hitungluaslingkaran']);
Route::post('luaskeliling/hitungkelilinglingkaran', [LuasKelilingController::class, 'hitungkelilinglingkaran']);

// LUAS PERMUKAAN DAN VOLUME KUBUS
Route::get('luaspermvolume', [LuasPermVolume::class, 'luaspermvolume']); 

Route::post('luaspermvolume/hitungluaskubus', [LuasPermVolume::class, 'hitungluaskubus']);
Route::post('luaspermvolume/hitungvolumekubus', [LuasPermVolume::class, 'hitungvolumekubus']);

Route::post('luaspermvolume/hitungluasbalok', [LuasPermVolume::class, 'hitungluasbalok']);
Route::post('luaspermvolume/hitungvolumebalok', [LuasPermVolume::class, 'hitungvolumebalok']);

Route::post('luaspermvolume/hitungluastabung', [LuasPermVolume::class, 'hitungluastabung']);
Route::post('luaspermvolume/hitungvolumetabung', [LuasPermVolume::class, 'hitungvolumetabung']);
