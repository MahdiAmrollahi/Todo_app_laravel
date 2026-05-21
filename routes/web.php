<?php

use App\Http\Controllers\CategoryContoller;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todo.index');

// Category Route
Route::get('/category/index', [CategoryContoller::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoryContoller::class, 'create'])->name('category.create');
Route::post('/category', [CategoryContoller::class, 'store'])->name('category.store');
Route::get('/category/{category}/edit', [CategoryContoller::class, 'edit'])->name('category.edit');
Route::put('/category/{category}', [CategoryContoller::class, 'update'])->name('category.update');
Route::delete('/category/{category}', [CategoryContoller::class, 'delete'])->name('category.delete');
