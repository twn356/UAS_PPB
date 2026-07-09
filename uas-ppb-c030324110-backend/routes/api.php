<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MemberController;

// Endpoint Login Public
Route::post('/login', [AuthController::class, 'login']);

// Endpoint yang diproteksi token Sanctum (Harus sertakan Bearer Token di Flutter)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user(); // Untuk mengambil data profil yang sedang login
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Otomatis mendaftarkan route index, store, show, update, destroy
    Route::apiResource('/members', MemberController::class); 
});