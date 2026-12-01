<?php

use App\Http\Controllers\GudangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('gudang.index');
});

Route::get('/gudang', [GudangController::class, 'index'])->name('gudang.index');
Route::get('/gudang/create', [GudangController::class, 'showCreateForm'])->name('gudang.showCreateForm');
Route::post('/gudang/create', [GudangController::class, 'create'])->name('gudang.create');
Route::post('/gudang/import', [GudangController::class, 'import'])->name('gudang.import');
Route::post('/gudang/store', [GudangController::class, 'store'])->name('gudang.store');
