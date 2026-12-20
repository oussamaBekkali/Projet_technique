<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}', function ($x, $y) {
    return view('somme', ["x" => $x, "y" => $y]);
});
