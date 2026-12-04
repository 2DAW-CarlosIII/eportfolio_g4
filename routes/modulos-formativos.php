<?php

use App\Http\Controllers\ModuloFormativoController;
use Illuminate\Support\Facades\Route;

Route::controller(ModuloFormativoController::class)->prefix('modulos-formativos')->name('modulos-formativos.')->group(function () {

    Route::get('/', 'index')->name('index');
    Route::get('show/{id}', 'show')->whereNumber('id')->name('show');

    Route::middleware('auth')->group(function () {
        Route::get('create', 'create')->name('create');
        Route::get('edit/{id}', 'edit')->whereNumber('id')->name('edit');
        Route::post('/', 'store')->name('store');
        Route::put('edit/{id}', 'update')->whereNumber('id')->name('update');
    });
});