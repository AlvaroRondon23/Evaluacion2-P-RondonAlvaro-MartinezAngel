<?php

use App\Http\Controllers\RutinaController;
use Illuminate\Support\Facades\Route;

Route::resource('rutinas', RutinaController::class);

Route::get('/', [RutinaController::class, 'index']);
