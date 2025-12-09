<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SheetController;
use App\Http\Controllers\AuthController;

// Homepage Route
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Legal Pages
Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/cookies', function () {
    return view('pages.cookies');
})->name('cookies');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {

    Route::get('/sheets', [SheetController::class, 'index'])->name('sheets.index');
    Route::get('/sheets/create', [SheetController::class, 'create'])->name('sheets.create');
    Route::get('/sheets/import', [SheetController::class, 'showImportForm'])->name('sheets.import');
    Route::post('/sheets/import', [SheetController::class, 'import'])->name('sheets.import.store');
    Route::post('/sheets/build', [SheetController::class, 'build'])->name('sheets.build');
    Route::post('/sheets', [SheetController::class, 'store'])->name('sheets.store');
    Route::get('/sheets/{id}', [SheetController::class, 'show'])->name('sheets.show');
    Route::get('/sheets/{id}/edit', [SheetController::class, 'edit'])->name('sheets.edit');
    Route::put('/sheets/{id}', [SheetController::class, 'update'])->name('sheets.update');
    Route::patch('/sheets/{id}/autosave', [SheetController::class, 'autosave'])->name('sheets.autosave');
    Route::get('/sheets/{id}/export', [SheetController::class, 'export'])->name('sheets.export');
    Route::get('/sheets/{id}/export-csv', [SheetController::class, 'exportCsv'])->name('sheets.export-csv');
    Route::post('/sheets/{id}/duplicate', [SheetController::class, 'duplicate'])->name('sheets.duplicate');
    Route::post('/sheets/bulk-delete', [SheetController::class, 'bulkDelete'])->name('sheets.bulk-delete');
    Route::delete('/sheets/{id}', [SheetController::class, 'destroy'])->name('sheets.destroy');
});
