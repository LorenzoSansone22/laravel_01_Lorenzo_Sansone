<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('homepage');
});


Route::get('/pagina-uno', function () {
    return view('pagina1');
});


Route::get('/pagina-due', function () {
    return view('pagina2');
});