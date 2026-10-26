<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web,monitor', 'verified'])->group(function () {
    Route::view('/eventos/gerenciar', 'pages.eventos.manage')->name('eventos.manage');
});
