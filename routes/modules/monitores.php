<?php

use App\Http\Controllers\MonitorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas de Monitores (Exclusivas para Administradores)
|--------------------------------------------------------------------------
|
| Apenas contas de administradores autenticadas no guard 'web' e com a
| permissão 'manage-monitors' têm acesso ao gerenciamento e à criação
| de contas de monitores.
|
*/
Route::middleware(['auth:web', 'verified', 'admin'])->group(function () {
    Route::get('/monitores', [MonitorController::class, 'index'])->name('monitor');
    Route::get('/monitor/create', [MonitorController::class, 'create'])->name('monitor.create');
    Route::get('/monitores/{monitor}', [MonitorController::class, 'edit'])->name('monitores.show');
    Route::post('/monitores', [MonitorController::class, 'store'])->name('monitores.store');
    Route::put('/monitores/{monitor}', [MonitorController::class, 'update'])->name('monitores.update');
    Route::delete('/monitores/{monitor}', [MonitorController::class, 'destroy'])->name('monitores.destroy');
});
