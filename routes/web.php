<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReturnController as AdminReturnController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\RentalController as CustomerRentalController;
use App\Http\Controllers\Customer\VehicleController as CustomerVehicleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. Rute publik: menampilkan katalog armada dan detail kendaraan untuk semua pengunjung
Route::get('/', [CustomerVehicleController::class, 'index'])->name('customer.catalog');
Route::get('/katalog', [CustomerVehicleController::class, 'index'])->name('customer.catalog.alias');
Route::get('/kendaraan/{vehicle}', [CustomerVehicleController::class, 'show'])->name('customer.vehicles.show');

// 2. Pengalihan dashboard setelah login sesuai role akun (admin -> panel admin, customer -> riwayat)
Route::get('/dashboard', function (Request $request): RedirectResponse {
    if ($request->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.history');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Rute khusus customer: dilindungi middleware auth + role:customer agar tidak bisa diakses akun admin
Route::middleware(['auth', 'role:customer'])->group(function (): void {
    // Alur booking kendaraan oleh customer
    Route::get('/booking/{vehicle}', [CustomerRentalController::class, 'create'])->name('customer.booking.create');
    Route::post('/booking/{vehicle}', [CustomerRentalController::class, 'store'])->name('customer.booking.store');

    // Alur pembayaran dan unggah bukti transfer
    Route::get('/pembayaran/{rental}', [CustomerPaymentController::class, 'show'])->name('customer.payment.show');
    Route::post('/pembayaran/{rental}', [CustomerPaymentController::class, 'update'])->name('customer.payment.confirm');

    // Riwayat rental dan pembatalan pesanan pending
    Route::get('/riwayat', [CustomerRentalController::class, 'index'])->name('customer.history');
    Route::patch('/riwayat/{rental}/batal', [CustomerRentalController::class, 'destroy'])->name('customer.rentals.cancel');
});

// 4. Rute khusus admin: dilindungi middleware auth + role:admin untuk dashboard, verifikasi bayar, dan pengembalian
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/operasional', [AdminReturnController::class, 'index'])->name('operations');

        // Pengelolaan data armada kendaraan oleh admin (CRUD)
        Route::resource('vehicles', AdminVehicleController::class);

        // Verifikasi pembayaran (ubah rental -> ongoing, vehicle -> rented) & pengembalian (completed -> available)
        Route::post('/pembayaran/{payment}/verifikasi', [AdminPaymentController::class, 'update'])->name('payments.verify');
        Route::post('/pengembalian/{rental}', [AdminReturnController::class, 'store'])->name('returns.store');
    });

// 5. Rute manajemen profil pengguna yang sudah login
Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
