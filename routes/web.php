<?php

use Illuminate\Support\Facades\Route;
use App\Models\Image;
use App\Http\Controllers\LogController;
use App\Http\Controllers\CreateController;


Route::get('laravel', function () { return view('welcome'); });
Route::get('/', function () { return view('home'); });

Route::get('login', [LogController::class, 'index']);
Route::post('login', [LogController::class, 'login']);

Route::get('create',[CreateController::class, 'index']);
Route::post('create',[CreateController::class, 'store']);