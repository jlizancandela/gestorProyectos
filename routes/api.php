<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [App\Http\Controllers\Auth::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth::class, 'logout'])->middleware('auth:sanctum');
