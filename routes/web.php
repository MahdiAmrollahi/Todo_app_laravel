<?php

use App\Http\Controllers\CategoryContoller;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todo.index');
Route::get('/todo/create', [TodoController::class, 'create'])->name('todo.create');
Route::get('/todo/{todo}', [TodoController::class, 'show'])->name('todo.show');
Route::get('/todo/{todo}/completed', [TodoController::class, 'completed'])->name('todo.completed');
Route::get('/todo/{todo}/edit', [TodoController::class, 'edit'])->name('todo.edit');
Route::put('/todo/{todo}/', [TodoController::class, 'update'])->name('todo.update');
Route::delete('/todo/{todo}/', [TodoController::class, 'delete'])->name('todo.delete');
Route::post('/todo', [TodoController::class, 'store'])->name('todo.store');

// Category Route
Route::get('/category/index', [CategoryContoller::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoryContoller::class, 'create'])->name('category.create');
Route::post('/category', [CategoryContoller::class, 'store'])->name('category.store');
Route::get('/category/{category}/edit', [CategoryContoller::class, 'edit'])->name('category.edit');
Route::put('/category/{category}', [CategoryContoller::class, 'update'])->name('category.update');
Route::delete('/category/{category}', [CategoryContoller::class, 'delete'])->name('category.delete');
