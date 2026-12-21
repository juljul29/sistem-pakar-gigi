<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\JanjiTemuController as AdminJanjiTemuController;
use App\Http\Controllers\Admin\KonsultasiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\JanjiTemuController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Pasien (publik, tanpa login)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/konsultasi', [PageController::class, 'kuesioner'])->name('kuesioner');
Route::post('/proses-diagnosa', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');
Route::get('/hasil/{kode}', [PageController::class, 'hasil'])->name('hasil');
Route::post('/hasil/{kode}/janji-temu', [JanjiTemuController::class, 'store'])->name('janji.store');
Route::get('/terkirim/{kode}', [PageController::class, 'terkirim'])->name('terkirim');
Route::get('/cetak/{kode}', [PageController::class, 'cetak'])->name('cetak');
Route::get('/cek-status', [PageController::class, 'cekStatus'])->name('cek-status');
Route::post('/cek-status', [PageController::class, 'prosesCekStatus'])
    ->middleware('throttle:10,1')->name('cek-status.proses');

// Admin (login saja, drg. Margareth)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/login', [AuthController::class, 'prosesLogin'])
            ->middleware('throttle:10,1')->name('login.proses');
    });
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/gejala', [GejalaController::class, 'index'])->name('gejala');
        Route::post('/gejala', [GejalaController::class, 'store'])->name('gejala.store');
        Route::put('/gejala/{gejala}', [GejalaController::class, 'update'])->name('gejala.update');
        Route::post('/gejala/{gejala}/toggle', [GejalaController::class, 'toggle'])->name('gejala.toggle');
        Route::get('/rules', [RuleController::class, 'index'])->name('rules');
        Route::post('/rules', [RuleController::class, 'store'])->name('rules.store');
        Route::put('/rules/{rule}', [RuleController::class, 'update'])->name('rules.update');
        Route::post('/rules/{rule}/toggle', [RuleController::class, 'toggle'])->name('rules.toggle');
        Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi');
        Route::get('/konsultasi/{konsultasi}', [KonsultasiController::class, 'show'])->name('konsultasi.detail');
        Route::get('/janji-temu', [AdminJanjiTemuController::class, 'index'])->name('janji-temu');
        Route::post('/janji-temu/{janjiTemu}/status', [AdminJanjiTemuController::class, 'updateStatus'])->name('janji-temu.status');
        Route::get('/laporan', LaporanController::class)->name('laporan');
    });
});
