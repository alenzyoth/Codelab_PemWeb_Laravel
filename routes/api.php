<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// =====================================================================
// PUBLIC ROUTE (tanpa token)
// =====================================================================
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // Protected: semua pengguna yang sudah login (user dan admin)
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Katalog buku boleh dilihat siapa saja
Route::apiResource('books', BookController::class)->only(['index', 'show']);

// =====================================================================
// PROTECTED ROUTE (wajib Bearer token JWT)
// Urutan middleware WAJIB: auth:api dulu, baru role (pengguna harus
// dikenali sebelum role-nya bisa diperiksa).
// =====================================================================
Route::middleware('auth:api')->group(function () {

    // Semua pengguna yang sudah login (user dan admin): belum ada route
    // tambahan selain auth/me dan auth/logout di atas.

    // ---------------- Khusus ADMIN ----------------
    Route::middleware('role:admin')->group(function () {
        // Kelola katalog: store, update, destroy
        Route::apiResource('books', BookController::class)->except(['index', 'show']);

        // Kelola data member + transaksi peminjaman (dijalankan petugas/admin)
        Route::prefix('members')->group(function () {
            Route::post('{member}/borrow-book', [MemberController::class, 'borrowBook']);
            Route::patch('{member}/return-book/{book}', [MemberController::class, 'returnBook']);
        });
        Route::apiResource('members', MemberController::class);
    });
});
