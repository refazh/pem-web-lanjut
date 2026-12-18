<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('items', [ItemController::class, 'index']);
//untuk menampilkan data di url 'items' di itemcontroller (class) di method index
Route::post('items', [ItemController::class, 'store']);
Route::put('items', [ItemController::class, 'update']);
Route::delete('items', [ItemController::class, 'destroy']);

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
//untuk menampilkan data di url 'transactions' di transactioncontroller (class) di method index. 'transactions.index' untuk mempermudah pemanggilan route di blade file
Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::get('/transactions/detail', [TransactionController::class, 'rekapDetail'])->name('transactions.rekapDetail');
Route::get('/transactions/show/{id}', [TransactionController::class, 'show'])->name('transactions.show');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
