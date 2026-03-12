<?php

use App\Http\Controllers\CombustivelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CombustivelController::class, 'index']);
Route::get('/gasto', [CombustivelController::class, 'gasto']);



