<?php

use App\Http\Controllers\RelatorioHistoricoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas de Relatórios (Administrador)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'verified', 'admin'])->group(function () {
    Route::view('/relatorios/historico', 'pages.relatorios.historico')
        ->name('relatorios.historico');

    Route::get('/relatorios/historico/pdf', [RelatorioHistoricoController::class, 'gerar'])
        ->name('relatorios.historico.pdf');
});
