<?php

use Illuminate\Support\Facades\Route;

Route::view('/mural', 'pages.mural.index')->name('mural');
Route::permanentRedirect('/eventos', '/mural')->name('eventos');
