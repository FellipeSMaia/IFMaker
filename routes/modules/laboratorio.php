<?php

use Illuminate\Support\Facades\Route;

Route::view('/laboratorio', 'pages.laboratorio.index')->name('laboratorio');

Route::middleware(['auth:web,monitor', 'verified'])->group(function () {
    Route::view('/laboratorio/gerenciar', 'pages.laboratorio.manage')->name('laboratorio.manage');
});
