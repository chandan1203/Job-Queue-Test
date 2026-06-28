<?php

use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/get-transfer', [TransferController::class, 'index'])->name('get-transfer');
Route::post('/get-transfer', [TransferController::class, 'send'])->name('transfer.send');
