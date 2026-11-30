<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;


Route::get('/', function () {
    return view('welcome');
});

 Route::post('/register', 
[RegisterController::class, 'store']
);
Route::get('/register', 
[RegisterController::class, 'create']
);
