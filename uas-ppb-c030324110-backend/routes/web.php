<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\MemberWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [MemberWebController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/member', [MemberWebController::class, 'store'])->name('web.member.store');
    Route::get('/member/{id}/edit', [MemberWebController::class, 'edit'])->name('web.member.edit');
    Route::put('/member/{id}', [MemberWebController::class, 'update'])->name('web.member.update');
    Route::delete('/member/{id}', [MemberWebController::class, 'destroy'])->name('web.member.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
