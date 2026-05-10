<?php

use App\Http\Controllers\EcoleController;
use Illuminate\Support\Facades\Route;

Route::get('/ecoles', [EcoleController::class, 'getEcoles']);
Route::get('/ecoles/{id}', [EcoleController::class, 'show']);