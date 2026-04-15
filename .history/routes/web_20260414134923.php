<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;

Route::get('/', function () {return view('welcome');});

// ADMIN
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/todos/{todo}/attachment/download', [AdminController::class, 'downloadAttachment'])->name('admin.todos.attachment.download');
    Route::get('/admin/todos/{todo}/attachment/preview', [AdminController::class, 'previewAttachment'])->name('admin.todos.attachment.preview');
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
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// LOGOUT
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');