<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;

Route::get('/', function () {return view('welcome');});

    // ADMIN
    Route::middleware(['auth','admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/todos', [AdminController::class, 'todos'])->name('admin.todos');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
        Route::get('/admin/todos/{todo}/attachment/download', [AdminController::class, 'downloadAttachment'])->name('admin.todos.attachment.download');
        Route::get('/admin/todos/{todo}/attachment/preview', [AdminController::class, 'previewAttachment'])->name('admin.todos.attachment.preview');
    });

    // USER
    Route::middleware(['auth', 'user'])->group(function () {
        Route::get('/user', [TodoController::class, 'index'])->name('dashboard');
        Route::get('/user/todos', [TodoController::class, 'todos'])->name('user.todos');
        Route::get('/todos', fn() => redirect()->route('user.todos'));
        Route::get('/todos/{todo}', fn() => redirect()->route('user.todos'));
        Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
        Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])->name('todos.edit');
        Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
        Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
        Route::get('/todos/{todo}/attachment/download', [TodoController::class, 'downloadAttachment'])->name('todos.attachment.download');
        Route::get('/todos/{todo}/attachment/preview', [TodoController::class, 'previewAttachment'])->name('todos.attachment.preview');
    });

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// LOGOUT
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');