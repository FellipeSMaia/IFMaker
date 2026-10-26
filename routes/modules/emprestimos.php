<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web,monitor', 'verified'])->group(function () {
    Route::view('/emprestimos', 'pages.emprestimo.index')->name('emprestimos');
    Route::view('/emprestimos/create', 'pages.emprestimo.create')->name('emprestimos.create');
});

Route::middleware(['auth:web', 'verified', 'admin'])->group(function () {
    Route::view('/emprestimos/manage', 'pages.emprestimo.manage')->name('emprestimos.manage');
});
