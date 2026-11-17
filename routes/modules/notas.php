<?php

use App\Models\NotaFiscal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::middleware(['auth:web,monitor', 'verified'])->group(function () {
    Route::view('/notasFiscais', 'pages.notas.index')->name('notas.index');
    Route::permanentRedirect('/notas', '/notasFiscais')->name('notas');

    Route::get('/notas/{nota}/arquivo', function (Request $request, NotaFiscal $nota) {
        abort_unless($nota->caminho_arquivo && Storage::disk('public')->exists($nota->caminho_arquivo), 404);

        if ($request->boolean('download')) {
            return response()->download(Storage::disk('public')->path($nota->caminho_arquivo), basename($nota->caminho_arquivo));
        }

        return response()->file(Storage::disk('public')->path($nota->caminho_arquivo));
    })->name('notas.arquivo');
});

Route::middleware(['auth:web', 'verified', 'admin'])->group(function () {
    Route::get('/notas/{nota}', function (NotaFiscal $nota) {
        return view('pages.notas.show', compact('nota'));
    })->name('notas.show');

});
