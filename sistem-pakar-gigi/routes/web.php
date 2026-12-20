<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/konsultasi', function () {
    $gejalas = \App\Models\Gejala::all();
    return view('kuesioner', compact('gejalas'));
});

Route::post('/proses-diagnosa', [\App\Http\Controllers\DiagnosaController::class, 'proses']);