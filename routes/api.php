<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\TipeController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PembayaranController;

Route::post('/tamu', [TamuController::class, 'store']);
Route::get('/tamu', [TamuController::class, 'index']);
Route::put('/tamu/{id}', [TamuController::class, 'update']);
Route::delete('/tamu/{id}', [TamuController::class, 'destroy']);

Route::post('/tipe', [TipeController::class, 'store']);
Route::get('/tipe', [TipeController::class, 'index']);
Route::put('/tipe/{id}', [TipeController::class, 'update']);
Route::delete('/tipe/{id}', [TipeController::class, 'destroy']);

Route::post('/kamar', [KamarController::class, 'store']);
Route::get('/kamar', [KamarController::class, 'index']);
Route::put('/kamar/{id}', [KamarController::class, 'update']);
Route::delete('/kamar/{id}', [KamarController::class, 'destroy']);

Route::post('/reservasi', [ReservasiController::class, 'store']);
Route::get('/reservasi', [ReservasiController::class, 'index']);
Route::put('/reservasi/{id}', [ReservasiController::class, 'update']);
Route::delete('/reservasi/{id}', [ReservasiController::class, 'destroy']);

Route::post('/pembayaran', [PembayaranController::class, 'store']);
Route::get('/pembayaran', [PembayaranController::class, 'index']);
Route::put('/pembayaran/{id}', [PembayaranController::class, 'update']);
Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
