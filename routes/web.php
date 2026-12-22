<?php

use Illuminate\Support\Facades\Route;

/* =====================
| ADMIN CONTROLLERS
===================== */
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\Sirkulasi\ApprovalController;
use App\Http\Controllers\Admin\Sirkulasi\LoanController;
use App\Http\Controllers\Admin\Sirkulasi\ReturnController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\AkunPenggunaController;

/* =====================
| USER CONTROLLERS
===================== */
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\UserAuthController;
use App\Http\Controllers\User\LoanRequestController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

/* ADMIN AUTH*/
Route::prefix('admin')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'login'])
        ->name('admin.login');

    Route::post('/login', [AdminAuthController::class, 'process'])
        ->name('admin.login.process');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');
    });
});

// ROUTE MANAJEMEN ADMIN
Route::get('/manajemen-admin', [AdminManagementController::class, 'index'])->name('admin.management.index');
Route::post('/manajemen-admin', [AdminManagementController::class, 'store'])->name('admin.management.store');
Route::delete('/manajemen-admin/{admin}', [AdminManagementController::class, 'destroy'])
    ->name('admin.management.destroy');
// ROUTE MANAJEMEN AKUN PENGGUNA
Route::get('/akun-pengguna', [AkunPenggunaController::class, 'index'])->name('admin.akun_pengguna.index');
// Pastikan parameter di sini adalah {user}
Route::delete('/akun-pengguna/{user}', [AkunPenggunaController::class, 'destroy'])
    ->name('admin.akun_pengguna.destroy');

/*ADMIN - MANAJEMEN BUKU*/
Route::prefix('admin')->group(function () {

    Route::get('/books', [BookController::class, 'index'])->name('admin.books');
    Route::get('/books/create', [BookController::class, 'create'])->name('admin.books.create');
    Route::post('/books', [BookController::class, 'store'])->name('admin.books.store');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('admin.books.show');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('admin.books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('admin.books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');
    // Route untuk download template Excel
    Route::get('/admin/books/template', [BookController::class, 'downloadTemplate'])->name('books.template');
    // Route untuk memproses import Excel
    Route::post('/admin/books/import', [BookController::class, 'importExcel'])->name('books.import');

    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

/* =====================
| ADMIN - SIRKULASI
===================== */
Route::prefix('admin/sirkulasi')->group(function () {

    // Approval
    Route::get('/permohonan', [ApprovalController::class, 'index'])
        ->name('sirkulasi.approvals.index');

    Route::get('/approval/{LoanRequest}/step-1', [ApprovalController::class, 'step1'])
        ->name('sirkulasi.approvals.step1');

    Route::get('/approval/{LoanRequest}/step-2', [ApprovalController::class, 'step2'])
        ->name('sirkulasi.approvals.step2');

    Route::post('/approvals/{LoanRequest}/quick-add-book', [ApprovalController::class, 'storeQuickBook'])
        ->name('sirkulasi.approvals.quick_add_book');

    Route::post('/approval/{LoanRequest}/step-2', [ApprovalController::class, 'storeStep2'])
        ->name('sirkulasi.approvals.step2.store');

    Route::get('/approval/{LoanRequest}/step-3', [ApprovalController::class, 'step3'])
        ->name('sirkulasi.approvals.step3');

    Route::post('/approval/{LoanRequest}/final', [ApprovalController::class, 'store'])
        ->name('sirkulasi.approvals.final');

    Route::put('/approval/{LoanRequest}/reject', [ApprovalController::class, 'reject'])
        ->name('sirkulasi.approvals.reject');

    // // Loans

    // Route::get('/loans/{loan}/items', [LoanController::class, 'items'])
    //     ->name('sirkulasi.loans.items');
});

Route::prefix('pengembalian')->name('sirkulasi.returns.')->group(function () {

    Route::get('/', [ReturnController::class, 'index'])
        ->name('index');

    Route::get('/{loan}/cetak', [ReturnController::class, 'cetakDetail'])
        ->name('cetak');

    Route::get('/{loan}/step-1', [ReturnController::class, 'step1'])
        ->name('step1');

    Route::get('/step-2', [ReturnController::class, 'step2'])
        ->name('step2');

    Route::post('/step-2', [ReturnController::class, 'store'])
        ->name('final');

    Route::get('/riwayat', [ReturnController::class, 'history'])
        ->name('history');

    Route::get('/export-excel', [ReturnController::class, 'exportExcel'])
        ->name('export_excel');

    Route::get('/cetak-laporan', [ReturnController::class, 'cetakLaporan'])
        ->name('cetak_pdf');

    Route::get('/cetak-laporan-penolakan', [ReturnController::class, 'cetakPdfPenolakan'])
        ->name('cetak_pdf_penolakan');

    Route::get('/riwayat/{loan}/cetak-bukti', [ReturnController::class, 'cetakBukti'])
        ->name('cetak_bukti');

    Route::get('/riwayat/{loan}', [ReturnController::class, 'show'])
        ->name('show');
});

/* =====================
| USER AUTH
===================== */
Route::get('/login', [UserAuthController::class, 'login'])->name('user.login');
Route::post('/login', [UserAuthController::class, 'process'])->name('user.login.process');
Route::post('/logout', [UserAuthController::class, 'userLogout'])->name('user.logout');

Route::get('/register', [UserAuthController::class, 'register'])->name('user.register');
Route::post('/register', [UserAuthController::class, 'registerProcess']);

Route::middleware('auth:web')->prefix('user')->group(function () {
    Route::get('/dashboard', fn() => view('frontend.user.dashboard'))
        ->name('user.dashboard');
});

/* =====================
| USER PEMINJAMAN
===================== */
// Route::middleware('auth')->prefix('user/peminjaman')->group(function () {

//     // STEP 1
//     Route::get('step-1', [LoanRequestController::class, 'step1'])
//         ->name('user.peminjaman.step1');
//     Route::post('step-1', [LoanRequestController::class, 'storeStep1'])
//         ->name('user.peminjaman.step1.store');

//     // STEP 2
//     Route::get('step-2', [LoanRequestController::class, 'step2'])
//         ->name('user.peminjaman.step2');
//     Route::post('step-2', [LoanRequestController::class, 'storeStep2'])
//         ->name('user.peminjaman.step2.store');

//     // STEP 3
//     Route::get('step-3', [LoanRequestController::class, 'step3'])
//         ->name('user.peminjaman.step3');
//     Route::post('step-3', [LoanRequestController::class, 'storeStep3'])
//         ->name('user.peminjaman.step3.store');

//     Route::post('/peminjaman/step-3/draft', [LoanRequestController::class, 'storeDraft'])->name('peminjaman.storeDraft');
//     Route::get('/peminjaman/draft/{id}/edit', [LoanRequestController::class, 'editDraft'])->name('peminjaman.editDraft');
// });

Route::middleware('auth')->prefix('user/peminjaman')->name('user.peminjaman.')->group(function () {

    // STEP 1
    Route::get('step-1', [LoanRequestController::class, 'step1'])->name('step1');
    Route::post('step-1', [LoanRequestController::class, 'storeStep1'])->name('step1.store');

    // STEP 2
    Route::get('step-2', [LoanRequestController::class, 'step2'])->name('step2');
    Route::post('step-2', [LoanRequestController::class, 'storeStep2'])->name('step2.store');

    // STEP 3
    Route::get('step-3', [LoanRequestController::class, 'step3'])->name('step3');
    Route::post('step-3', [LoanRequestController::class, 'storeStep3'])->name('step3.store');

    // DRAFT ROUTES
    Route::post('step-3/draft', [LoanRequestController::class, 'storeDraft'])->name('storeDraft');
    Route::get('draft/{id}/edit', [LoanRequestController::class, 'editDraft'])->name('editDraft');
    Route::post('draft/{id}/submit', [LoanRequestController::class, 'submitDraft'])->name('submitDraft');
});


Route::middleware('auth')->prefix('user')->group(function () {

    // PROFILE ROUTES
    Route::get('/profile', [ProfileController::class, 'index'])->name('user.profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('user.profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('user.profile.password');

    Route::get('/loan-requests', [LoanRequestController::class, 'index'])
        ->name('user.loan_requests.index');

    Route::get('/loan-requests/create', [LoanRequestController::class, 'create'])
        ->name('user.loan_requests.create');
    Route::get(
        '/loan-requests/{loanRequest}',
        [LoanRequestController::class, 'show']
    )->name('user.loan_requests.show');

    Route::delete(
        '/loan-requests/{loanRequest}',
        [LoanRequestController::class, 'destroy']
    )->name('user.loan_requests.destroy');
});
