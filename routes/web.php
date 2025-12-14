<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\DriveController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\KgbController;
use App\Http\Controllers\SkPangkatController;


// =========================
// HALAMAN HOME BARU
// =========================
// Halaman depan (kosong dulu, bebas kamu isi nanti)
Route::get('/', function () {
    return view('home'); 
})->name('home');

// =========================
// HALAMAN DAFTAR PEGAWAI
// =========================
Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');

// Tambah Pegawai
Route::get('/pegawai/tambah', [PegawaiController::class, 'create'])->name('pegawai.tambah');
Route::post('/pegawai/simpan', [PegawaiController::class, 'store'])->name('pegawai.simpan');

// Delete Pegawai
Route::delete('/pegawai/{id}/hapus', [PegawaiController::class, 'destroy'])->name('pegawai.hapus');

// Detail Pegawai
Route::get('/pegawai/{id}', [PegawaiController::class, 'detail'])->name('pegawai.detail');

Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])
    ->name('pegawai.destroy');


// Tambah Data Pegawai
Route::get('/pegawai/{id}/tambah-data', [PegawaiController::class, 'createData'])->name('pegawai.data.tambah');
Route::post('/pegawai/{id}/simpan-data', [PegawaiController::class, 'storeData'])->name('pegawai.data.simpan');

// Edit data pegawai
Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');


// hapus file di detail pegawai
Route::delete('/kgb/{id}/file', [KgbController::class, 'deleteFile'])
    ->name('kgb.file.delete');


// =========================
// MENU DAFTAR SURAT
// =========================
Route::get('/surat', function () {
    return view('pegawai.daftar_surat'); // buat file ini nanti
})->name('surat.index');

// =========================
// FOLDER CRUD (opsional)
// =========================
Route::get('/folder', [FolderController::class, 'index'])->name('folder.index');
Route::post('/folder', [FolderController::class, 'store'])->name('folder.store');

// =========================
// TEST DRIVE
// =========================
Route::get('/test-drive', [DriveController::class, 'test'])->name('drive.test');

// =========================
// GOOGLE OAUTH
// =========================
Route::get('/google/auth', [GoogleAuthController::class, 'redirect'])->name('google.auth');
Route::get('/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');


Route::delete('/pegawai/{id}/kgb/hapus-semua',
    [PegawaiController::class, 'deleteAllKgb']
)->name('pegawai.kgb.hapus.semua');


Route::delete('/sk-pangkat/{id}/file', [SkPangkatController::class, 'deleteFile'])
    ->name('sk.file.delete');
