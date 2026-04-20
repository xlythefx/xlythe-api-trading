<?php

use App\Http\Controllers\Dev\ApiPlaygroundController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local')) {
    Route::get('/dev/api-playground',         [ApiPlaygroundController::class, 'index']);
    Route::post('/dev/api-playground/token',  [ApiPlaygroundController::class, 'issueToken']);
}
