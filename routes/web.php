<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\Api\LapanganApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return (auth()->user()->is_admin || auth()->user()->role === 'admin')
            ? redirect()->route('instruktur.index')
            : redirect()->route('alat.index');
    }
    return redirect()->route('admin.login');
});

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:6,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->middleware('admin')->name('admin.logout');

Route::get('/alat', [PenyewaanController::class, 'ketersediaan'])->name('alat.index');
Route::get('/sewa/create', [PenyewaanController::class, 'create'])->name('sewa.create');
Route::post('/sewa', [PenyewaanController::class, 'store'])->name('sewa.store');
Route::get('/booking', [PenyewaanController::class, 'index'])->name('booking.index');

Route::middleware('admin')->group(function (): void {
    Route::put('/booking/{penyewaan}', [PenyewaanController::class, 'update'])->name('booking.update');
    Route::delete('/booking/{penyewaan}', [PenyewaanController::class, 'destroy'])->name('booking.destroy');
});

Route::middleware('admin')->group(function (): void {
    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::post('/lapangan', [LapanganController::class, 'store'])->name('lapangan.store');
    Route::get('/lapangan/{id}/edit', [LapanganController::class, 'edit'])->name('lapangan.edit');
    Route::put('/lapangan/{id}', [LapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{id}', [LapanganController::class, 'destroy'])->name('lapangan.destroy');

    Route::get('/instruktur', [InstrukturController::class, 'index'])->name('instruktur.index');
    Route::post('/instruktur', [InstrukturController::class, 'store'])->name('instruktur.store');
    Route::put('/instruktur/{instruktur}', [InstrukturController::class, 'update'])->name('instruktur.update');
    Route::delete('/instruktur/{instruktur}', [InstrukturController::class, 'destroy'])->name('instruktur.destroy');
});

Route::get('/api/venues', function () {
    return \App\Models\Lapangan::all();
});

Route::get('/api/lapangan', [LapanganApiController::class, 'index']);
Route::get('/api/lapangan/{id}', [LapanganApiController::class, 'show']);