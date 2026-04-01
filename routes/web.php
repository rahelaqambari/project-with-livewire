<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/navbar', function () {
    return view('navbar');
});

// Route::prefix('section')->group(function(){
//     Route::get('main',function(){

//     })
// });

