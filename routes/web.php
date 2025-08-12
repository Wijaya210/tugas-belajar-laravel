<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about',[
        'nama' => 'Mohamad Wijaya',
        'umur' =>18,
        'alamat' => 'indonesia',
    ]);
});


Route::view('/contact','pages.contact');
Route::view('/product','pages.product');