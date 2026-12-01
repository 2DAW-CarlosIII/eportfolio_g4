<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/perfil/{id?}', PerfilController::class)->whereNumber('id')->name('perfil');

require __DIR__ . '/evidencias.php';
/*issue principal prueba:
Route::get('/prueba-mensaje', function () {
    return redirect()->route('evidencias.index')
        ->with('mensaje', 'Esto es un mensaje de prueba.');
});*/



/*Route::prefix('evidencias')->name('evidencias.')->group(function () {
    Route::get('/', function () { 
        return 'Listado de evidencias'; 
        })->name('index');

Route::get('hola/{nombre?}', function ($nombre = 'mundo') {
     return '¡Hola, ' . e($nombre) . '!';
 });

require __DIR__ . '/ciclos-formativos.php';

     Route::get('edit/{id}', function ($id) { 
        return 'Modificar evidencia ' . $id; 
        })->name('edit')->whereNumber('id');
});*/

Route::get('/acerca', function () {
    return [
        'aplicacion' => config('app.name'),
        'centro'     => config('eportfolio.centro'),
    ];
})->name('acerca');

require __DIR__.'/modulos-formativos.php';
require __DIR__ .'/familias-profesionales.php';
require __DIR__ .'/ciclos-formativos.php';




use App\Http\Controllers\ProfileController;


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
