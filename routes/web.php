<?php


use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

Route::prefix('books')->group(function () {
    Route::get('',[BookController::class,'index'])->name('books.index');
    Route::get('/create',[BookController::class,'create'])->name('books.cretae');
    Route::post('',[BookController::class,'store'])->name('books.store');
    Route::get('/{id}',[BookController::class,'show'])->name('books.show');
    Route::get('{id}/edit',[BookController::class,'edit'])->name('books.edit');
     Route::put('/{id}',[BookController::class,'update'])->name('books.update');
     Route::delete('/{id}',[BookController::class,'destroy'])->name('books.destory');
});

Route::get('/', function () {
    return view('welcome');
});

