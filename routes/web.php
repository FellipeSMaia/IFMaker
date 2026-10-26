<?php

use App\Http\Controllers\ProfileController;
use App\Models\NotaFiscal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('pages.home.index');
});

Route::get('/sobre', function () {
    return view('pages.sobre.index');
});


require __DIR__.'/modules/mural.php';

Route::get('/contatos', function () {
    return view('pages.contatos.index');
})->name('contatos');

/*
|--------------------------------------------------------------------------
| Rotas compartilhadas: administrador e monitor
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web,monitor', 'verified'])->group(function () {


    Route::view('/inventario', 'pages.inventario.index')
        ->name('inventario');

    Route::view('/inventario/create', 'pages.inventario.create')
        ->name('inventario.create');

    Route::get('/inventario/{item}/edit', function (\App\Models\Item $item) {
        return view('pages.inventario.edit', compact('item'));
    })->name('inventario.edit');






});


require __DIR__.'/modules/dashboard.php';
require __DIR__.'/modules/eventos.php';
require __DIR__.'/modules/emprestimos.php';
require __DIR__.'/modules/laboratorio.php';
require __DIR__.'/modules/notas.php';
require __DIR__.'/modules/relatorios.php';
require __DIR__.'/modules/monitores.php';

/*
|--------------------------------------------------------------------------
| Rotas exclusivas do administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'verified', 'admin'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
