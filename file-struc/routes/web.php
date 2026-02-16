<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('greet', ['name' => 'Zai']);
});

Route::get('/greeting', function () {
    return 'Hello Laravel!';
});
