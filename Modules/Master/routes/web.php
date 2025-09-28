<?php

use Illuminate\Support\Facades\Route;
use Modules\Master\Http\Controllers\JenjangController;
use Modules\Master\Http\Controllers\JurusanController;
use Modules\Master\Http\Controllers\KelasController;
use Modules\Master\Http\Controllers\MasterController;
use Modules\Master\Http\Controllers\RekeningController;
use Modules\Master\Http\Controllers\TahunAjarController;

Route::prefix('master')->middleware('auth')->group(function () {

  Route::get('/jenjang', [JenjangController::class, 'index'])->name('jenjang.index');
  Route::get('/jenjang/create', [JenjangController::class, 'create'])->name('jenjang.create');
  Route::get('/jenjang/{uuid}', [JenjangController::class, 'edit'])->name('jenjang.edit');
  Route::post('/jenjang/store', [JenjangController::class, 'store'])->name('jenjang.store');
  Route::delete('/jenjang/{id}/del', [JenjangController::class, 'destroy'])->name('jenjang.destroy');

  Route::get('/tahun_ajar', [TahunAjarController::class, 'index'])->name('tahun_ajar.index');
  Route::get('/tahun_ajar/create', [TahunAjarController::class, 'create'])->name('tahun_ajar.create');
  Route::get('/tahun_ajar/{uuid}', [TahunAjarController::class, 'edit'])->name('tahun_ajar.edit');
  Route::post('/tahun_ajar/store', [TahunAjarController::class, 'store'])->name('tahun_ajar.store');
  Route::delete('/tahun_ajar/{id}/del', [TahunAjarController::class, 'destroy'])->name('tahun_ajar.destroy');

  Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
  Route::get('/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
  Route::get('/jurusan/{uuid}', [JurusanController::class, 'edit'])->name('jurusan.edit');
  Route::post('/jurusan/store', [JurusanController::class, 'store'])->name('jurusan.store');
  Route::delete('/jurusan/{id}/del', [JurusanController::class, 'destroy'])->name('jurusan.destroy');

  Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
  Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
  Route::get('/kelas/{uuid}', [KelasController::class, 'edit'])->name('kelas.edit');
  Route::post('/kelas/store', [KelasController::class, 'store'])->name('kelas.store');
  Route::delete('/kelas/{id}/del', [KelasController::class, 'destroy'])->name('kelas.destroy');

  Route::get('/rekening', [RekeningController::class, 'index'])->name('rekening.index');
  Route::get('/rekening/create', [RekeningController::class, 'create'])->name('rekening.create');
  Route::get('/rekening/{uuid}', [RekeningController::class, 'edit'])->name('rekening.edit');
  Route::post('/rekening/store', [RekeningController::class, 'store'])->name('rekening.store');
  Route::delete('/rekening/{id}/del', [RekeningController::class, 'destroy'])->name('rekening.destroy');

});
