<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DriveController;
use App\Http\Controllers\GoogleAuthController; // PENTING
use Illuminate\Http\Request;


// =========================
// HALAMAN UTAMA
// =========================
Route::get('/', [PegawaiController::class, 'index']);


// =========================
// PEGAWAI CRUD
// =========================
Route::get('/pegawai/tambah', [PegawaiController::class, 'create']);
Route::post('/pegawai/simpan', [PegawaiController::class, 'store']);

Route::get('/pegawai/{id}', [PegawaiController::class, 'detail']);
Route::get('/pegawai/{id}/tambah-data', [PegawaiController::class, 'createData']);
Route::post('/pegawai/{id}/simpan-data', [PegawaiController::class, 'storeData']);


// =========================
// FOLDER CRUD (jika kamu pakai)
// =========================
Route::get('/folder', [FolderController::class, 'index'])->name('folder.index');
Route::post('/folder', [FolderController::class, 'store'])->name('folder.store');


// =========================
// TEST DRIVE
// =========================
Route::get('/test-drive', [DriveController::class, 'test']);


// =========================
// GOOGLE OAUTH RESMI
// =========================
Route::get('/google/auth', [GoogleAuthController::class, 'redirect']);
Route::get('/google/callback', [GoogleAuthController::class, 'callback']);
