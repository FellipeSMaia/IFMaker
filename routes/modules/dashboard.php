<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web,monitor', 'verified'])->group(function () {
    Route::view('/dashboard', 'pages.dashboard.index')->name('dashboard');
});
