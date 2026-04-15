<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;

Route::get('/', function () {return view('welcome');});

// ADMIN
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD tugas oleh admin
    Route::post('/todos',          [AdminController::class, 'store'])->name('todos.store');
    Route::put('/todos/{todo}',    [AdminController::class, 'update'])->name('todos.update');
    Route::delete('/todos/{todo}', [AdminController::class, 'destroy'])->name('todos.destroy');

    // Attachment admin
    Route::get('/todos/{todo}/attachment/preview',
        [AdminController::class, 'previewAttachment'])->name('todos.attachment.preview');
    Route::get('/todos/{todo}/attachment/download',
        [AdminController::class, 'downloadAttachment'])->name('todos.attachment.download');
});

// USER
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [TodoController::class, 'index'])->name('dashboard');

    // User hanya boleh update (status & lampiran)
    Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');

    // Attachment
    Route::get('/todos/{todo}/attachment/preview',  [TodoController::class, 'previewAttachment'])->name('todos.attachment.preview');
    Route::get('/todos/{todo}/attachment/download', [TodoController::class, 'downloadAttachment'])->name('todos.attachment.download');
});

// LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::post('/register',[AuthController::class, 'register']);
});

// LOGOUT
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');