<?php

use Illuminate\Support\Facades\Route;

Route::view('/', function(){
    echo 'Blade Layouts';
});


Route::view('/home', 'home');
Route::view('/other', 'other');
