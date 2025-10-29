<?php

use App\Http\Controllers\FruitController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('fruits.index');
});


Route::resource('fruits', FruitController::class)->except(['show']);


Route::get('/fruits/select-edit', [FruitController::class, 'selectForEdit'])->name('fruits.selectForEdit');


Route::get('/fruits/select-delete', [FruitController::class, 'selectForDelete'])->name('fruits.selectForDelete');

Route::get('/fruits/view', [FruitController::class, 'viewFruits'])->name('fruits.viewFruits');

Route::put('/fruits/update/{id}', [FruitController::class, 'update'])->name('fruits.update');

Route::get('/fruits/{id}/edit', [FruitController::class, 'edit'])->name('fruits.edit');

