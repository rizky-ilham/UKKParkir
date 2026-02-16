<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\MqttController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/admin', [AdminController::class,'index'])->middleware('auth');
Route::get('/petugas', [PetugasController::class,'index'])->middleware('auth');
Route::get('/selesai/{id}', [PetugasController::class,'selesai']);
Route::get('/owner', [OwnerController::class,'index'])->middleware('auth');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');





