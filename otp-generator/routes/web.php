<?php

use App\Http\Controllers\OtpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OtpController::class, 'index']);
Route::post('/otp/generate', [OtpController::class, 'generate']);
