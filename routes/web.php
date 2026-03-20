<?php

use Illuminate\Support\Facades\Route;
use App\Models\Danh_muc;
use App\Models\San_pham;
use App\Http\Controllers\Danh_mucController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/categories', [Danh_mucController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [Danh_mucController::class, 'create'])->name('categories.create');
Route::post('/categories/store', [Danh_mucController::class, 'store'])->name('categories.store');
Route::get('/categories/edit/{id}', [Danh_mucController::class, 'edit'])->name('categories.edit');
Route::put('/categories/update/{id}', [Danh_mucController::class, 'update'])->name('categories.update');
Route::delete('/categories/delete/{id}', [Danh_mucController::class, 'destroy'])->name('categories.delete');
Route::get('/categories/{slug}', [Danh_mucController::class, 'show'])->name('categories.show'); 