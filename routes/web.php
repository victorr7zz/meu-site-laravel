<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('blog');
});

Route::get('/canada', function () {
    return view('canada');
});
Route::get('/inglaterra', function () {
    return view('inglaterra');
});
Route::get('/massachusetts', function () {
    return view('massachusetts');
});
Route::get('/australia', function () {
    return view('australia');
});