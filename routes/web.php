<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DpoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/dpo', [DpoController::class, 'index'])
    ->name('dpo.index');

Route::post('/admin/dpo', [DpoController::class, 'store'])
    ->name('dpo.add');

Route::get('/admin/dpo/edit/{kode_drop_point}', [DpoController::class, 'edit'])
    ->name('dpo.edit');

Route::put('/admin/dpo/{kode_drop_point}', [DpoController::class, 'update'])
    ->name('dpo.update');

Route::delete('/admin/dpo/{kode_drop_point}', [DpoController::class, 'destroy'])
    ->name('dpo.destroy');