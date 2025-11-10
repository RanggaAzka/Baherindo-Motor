<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\MotorController;



use App\Http\Controllers\TampilanController;

Route::resource('/welcome', WelcomeController::class);

Route::resource('about', AboutController::class);

Route::resource('contact', ContactController::class);

Route::resource('motor', MotorController::class);

Route::resource('mobil', FormController::class);
