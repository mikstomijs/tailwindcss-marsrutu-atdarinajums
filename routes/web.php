<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/showcase', function () {
    return view('showcase');
});

Route::get('/sponsor', function () {
    return view('sponsor');
});

Route::get('/plus', function () {
    return view('plus');
});

Route::get('blog', function () {
    return view('blog');
});
