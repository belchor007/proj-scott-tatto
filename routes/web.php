<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TattoController;

Route::get('/', function () {
    return view('home');
})->name('home');

