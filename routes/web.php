<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MeController;

Route::get('/', [MeController::class, 'index']);
