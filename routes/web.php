<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/halo/{nama}', function (string $nama) {
    return "Hallo {$nama}!";
});