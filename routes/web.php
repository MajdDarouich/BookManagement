<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/book',[BookController::class, 'index'])->name('book.index');
Route::get('/book/create',[BookController::class, 'create'])->name('book.create');
Route::get('/book/{book}/review',[ReviewController::class, 'show'])->name('book.review');
Route::post('/book',[BookController::class, 'store'])->name('book.store');
Route::get('/book/{book}',[BookController::class, 'edit'])->name('book.edit');
Route::put('/book/{book}',[BookController::class, 'update'])->name('book.update');
Route::delete('/book/{book}',[BookController::class, 'destroy'])->name('book.destroy');

Route::get('/category',[CategoryController::class, 'index'])->name('category.index');
Route::get('/category/create',[CategoryController::class, 'create'])->name('category.create');
Route::post('/category',[CategoryController::class, 'store'])->name('category.store');
Route::get('/category/{category}',[CategoryController::class, 'edit'])->name('category.edit');
Route::put('/category/{category}',[CategoryController::class, 'update'])->name('category.update');
Route::delete('/category/{category}',[CategoryController::class, 'destroy'])->name('category.destroy');