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
Route::get('/admin/create', [AdminController::class, 'create'])->middleware('auth');
Route::post('/admin/store', [AdminController::class, 'store'])->middleware('auth');
Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->middleware('auth');
Route::post('/admin/update/{id}', [AdminController::class, 'update'])->middleware('auth');
Route::post('/admin/delete/{id}', [AdminController::class, 'delete'])->middleware('auth');

Route::get('/petugas', [PetugasController::class,'index'])->middleware('auth');
Route::get('/struk/{id}', [PetugasController::class, 'struk']);
Route::get('/selesai/{id}', [PetugasController::class,'selesai']);
Route::post('/pay/{id}', [PetugasController::class, 'selesai'])->middleware('auth');

Route::get('/owner', [OwnerController::class,'index'])->middleware('auth');
Route::get('/owner/export', [OwnerController::class, 'export']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');





