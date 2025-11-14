<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    
    return view('movies.index');
})->name('home');


Route::get('/filmy', function () {
    return view('movies.index');
})->name('movies.index');
