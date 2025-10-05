<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kontakt', function () {
    return view('kontakt');
});

Route::get('/ONas', function () {
    return view('Onas');
});

Route::get('/test', function () {
    return view('test');
});
