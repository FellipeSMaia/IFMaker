<?php

use App\Http\Controllers\ProfileController;
use App\Models\NotaFiscal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\RelatorioHistoricoController;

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

Route::livewire('/laboratorio', 'pages::laboratorio.index')
    ->name('laboratorio');

Route::get('/eventos', function () {
    return view('pages.eventos.index');
})->name('eventos');

Route::get('/contatos', function () {
    return view('pages.contatos.index');
})->name('contatos');

/*
|--------------------------------------------------------------------------
| Rotas compartilhadas: administrador e monitor
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web,monitor', 'verified'])->group(function () {
    Route::livewire('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/inventario', function () {
        return view('pages.inventario.index');
    })->name('inventario');

    Route::livewire('/inventario/create', 'inventario.create')
        ->name('inventario.create');

    Route::livewire('/inventario/{item}/edit', 'inventario.edit')
        ->name('inventario.edit');

    Route::get('emprestimos', function () {
        return view('pages.emprestimo.index');
    })->name('emprestimos');

    Route::livewire('/emprestimos/create', 'emprestimos.create')
        ->name('emprestimos.create');

    Route::livewire('/eventos/gerenciar', 'eventos.manage')
        ->name('eventos.manage');

    Route::livewire('/notasFiscais', 'pages::notas.index')
        ->name('notas.index');

    Route::livewire('/laboratorio/gerenciar', 'laboratorio.manage')
        ->name('laboratorio.manage');


});

/*
|--------------------------------------------------------------------------
| Rotas exclusivas do administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'verified', 'admin'])->group(function () {
    Route::livewire('/emprestimos/manage', 'emprestimos.manage')
        ->name('emprestimos.manage');

    Route::livewire('/monitores', 'pages::monitor.index')
        ->name('monitor');

    Route::livewire('/monitores/{monitor}', 'monitores.edit')
        ->name('monitores.show');

    Route::livewire('/monitor/create', 'monitores.create')
        ->name('monitor.create');

    Route::livewire('/notas/{nota}', 'pages::notas.show')
        ->name('notas.show');

    Route::get('/notas/{nota}/arquivo', function (Request $request, NotaFiscal $nota) {
        abort_unless($nota->caminho_arquivo && Storage::disk('public')->exists($nota->caminho_arquivo), 404);

        if ($request->boolean('download')) {
            return response()->download(Storage::disk('public')->path($nota->caminho_arquivo), basename($nota->caminho_arquivo));
        }

        return response()->file(Storage::disk('public')->path($nota->caminho_arquivo));
    })->name('notas.arquivo');

    Route::livewire(
        '/relatorios/historico',
        'pages::relatorios.historico'
    )->name('relatorios.historico');

    Route::get(
        '/relatorios/historico/pdf',
        [RelatorioHistoricoController::class, 'gerar']
    )->name('relatorios.historico.pdf');
 
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
