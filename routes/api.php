<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanRequestController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FaqController;

// ENDPOINT PUBLIK
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint Katalog Buku
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);

// Endpoint Kategori
Route::get('/categories', [CategoryController::class, 'index']);


//ENDPOINT TERLINDUNGI
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return response()->json(['status' => 'success', 'data' => $request->user()]);
    });



    Route::middleware('auth:sanctum')->group(function () {
        // DASHBOARD API ROUTE
        Route::get('/dashboard', [DashboardController::class, 'index']);
    });

    Route::get('/loan-requests', [LoanRequestController::class, 'index']);

    // Rute untuk MENYIMPAN form resmi
    Route::post('/loan-requests', [LoanRequestController::class, 'store']);

    // Rute untuk MENYIMPAN draft
    Route::post('/loan-requests/draft', [LoanRequestController::class, 'storeDraft']);

    // TAMBAHKAN DUA RUTE BARU INI:
    Route::get('/loan-requests/{id}', [LoanRequestController::class, 'show']);
    Route::delete('/loan-requests/{id}', [LoanRequestController::class, 'destroy']);

    Route::get('/loan-history', [LoanRequestController::class, 'history']);
    Route::get('/loan-requests/{id}', [LoanRequestController::class, 'show']);



    Route::middleware('auth:sanctum')->group(function () {
        // PROFILE API ROUTES
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'updateProfile']);
        Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    });



    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/faqs', [FaqController::class, 'index']);
    });
});
