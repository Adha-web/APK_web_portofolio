<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
//use App\Http\Controllers\PortofolioController;

Route::get('/', function () {
    return view('index');
});

Route::get('/', [PortfolioController::class, 'index']);
//Route::get('/', [PortofolioController::class, 'home']);