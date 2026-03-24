<?php

use App\Http\Controllers\AtmController;
use Illuminate\Support\Facades\Route;

// 口座開設
Route::post('/bankTrading/accountOpening', [AtmController::class, 'accountOpen']);

// トークン生成
Route::get('/createToken', [AtmController::class, 'createToken']);

Route::get('/bankTrading/{id}', [AtmController::class, 'balanceReference']);

Route::post('/bankTrading/depositMoney/{accountId}', [AtmController::class, 'deposit']);

Route::post('/bankTrading/withdrawal/{accountId}', [AtmController::class, 'withdrawal']);