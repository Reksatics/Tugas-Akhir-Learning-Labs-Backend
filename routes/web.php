<?php

use App\Http\Controllers\BarangController;

Route::get('/', fn() => redirect()->route('items.index'));

Route::resource('items', BarangController::class);

Route::get('/items', [BarangController::class, 'index'])->name('items.index');
Route::get('/items/create', [BarangController::class, 'create'])->name('items.create');
Route::post('/items', [BarangController::class, 'store'])->name('items.store');

Route::get('/items/{id}/edit', [BarangController::class, 'edit'])->name('items.edit');
Route::put('/items/{id}', [BarangController::class, 'update'])->name('items.update');

Route::delete('/items/{id}', [BarangController::class, 'destroy'])->name('items.destroy');
