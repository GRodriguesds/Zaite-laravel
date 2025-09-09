<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoticiaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/noticias', [NoticiaController::class, 'index'])->name('noticias.index');


Route::get('/noticias/{noticia}', [NoticiaController::class, 'show'])->name('noticias.show');