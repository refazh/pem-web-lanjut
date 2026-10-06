<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PenjualanController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('items', [ItemController::class, 'index']);
Route::get('transaksi', [ItemController::class, 'transaksi']);
Route::get('karyawan', [App\Http\Controllers\KaryawanController::class, 'index']);
Route::get('supplier', [App\Http\Controllers\SupplierController::class, 'index']);
Route::get('praktikum', [App\Http\Controllers\PenjualanController::class, 'index']);