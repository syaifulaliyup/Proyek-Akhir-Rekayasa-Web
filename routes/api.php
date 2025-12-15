<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MapelController; 
use App\Http\Controllers\JadwalController; 


// 1. Pintu Masuk (Login)
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {

    // A. KELAS
    Route::get('/kelas/read', [KelasController::class, 'read']);
    Route::post('/kelas/create', [KelasController::class, 'create']);
    Route::put('/kelas/update/{id}', [KelasController::class, 'update']);
    Route::delete('/kelas/delete/{id}', [KelasController::class, 'delete']);

    // B. GURU
    Route::get('/guru/read', [GuruController::class, 'read']);
    Route::post('/guru/create', [GuruController::class, 'create']);
    Route::put('/guru/update/{id}', [GuruController::class, 'update']);
    Route::delete('/guru/delete/{id}', [GuruController::class, 'delete']);

    // C. SISWA
    Route::get('/siswa/read', [SiswaController::class, 'read']);
    Route::post('/siswa/create', [SiswaController::class, 'create']);
    Route::put('/siswa/update/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/delete/{id}', [SiswaController::class, 'delete']);

    // D. MAPEL (MATA PELAJARAN) 
    Route::get('/mapel/read', [MapelController::class, 'read']); 
    Route::post('/mapel/create', [MapelController::class, 'create']);
    Route::put('/mapel/update/{id}', [MapelController::class, 'update']);
    Route::delete('/mapel/delete/{id}', [MapelController::class, 'delete']);
    
    // JADWAL
    Route::get('/jadwal/read', [JadwalController::class, 'read']);
    Route::post('/jadwal/create', [JadwalController::class, 'create']);
    Route::put('/jadwal/update/{id}', [JadwalController::class, 'update']);
    Route::delete('/jadwal/delete/{id}', [JadwalController::class, 'delete']);

    // E. Logout (Hapus Token)
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Token dihapus, Logout berhasil']);
    });

});