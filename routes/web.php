<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AttendanceController;

// Autentikasi Login & Register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard & Manajemen Siswa (Satu & Massal Copy-Paste Excel)
Route::get('/', [AttendanceController::class, 'index'])->name('dashboard');
Route::post('/students', [AttendanceController::class, 'storeStudent'])->name('students.store');
Route::post('/students/bulk', [AttendanceController::class, 'bulkStore'])->name('students.bulk');
Route::get('/students/{id}/edit', [AttendanceController::class, 'editStudent'])->name('students.edit');
Route::put('/students/{id}', [AttendanceController::class, 'updateStudent'])->name('students.update');
Route::delete('/students/{id}', [AttendanceController::class, 'destroyStudent'])->name('students.destroy');

// Scanner QR & Rekapitulasi Absensi
Route::get('/scan', [AttendanceController::class, 'scanPage'])->name('attendance.scan');
Route::post('/scan', [AttendanceController::class, 'storeScan'])->name('attendance.store');
Route::post('/scan/manual', [AttendanceController::class, 'storeManual'])->name('attendance.manual');
Route::get('/report', [AttendanceController::class, 'report'])->name('attendance.report');
Route::get('/backup/database', [AttendanceController::class, 'backupDatabase'])->name('backup.database');