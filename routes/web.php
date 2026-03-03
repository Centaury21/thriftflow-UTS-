<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'index'])->name('katalog.index');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    
    Route::resource('produk', ProdukController::class); 

    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::delete('/booking/hapus/{id}', [BookingController::class, 'hapusBooking'])->name('booking.hapus');

    Route::get('/laporan', [BookingController::class, 'laporan'])->name('booking.laporan');

    Route::get('/booking/cetak/{id}', [BookingController::class, 'cetakBukti'])->name('booking.cetak');
});

// require __DIR__.'/auth.php';