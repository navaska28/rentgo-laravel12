<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Memverifikasi pembayaran customer dan mengaktifkan transaksi sewa serta status unit.
     */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        // 1. Transaksi database: kunci data pembayaran, rental, dan kendaraan agar konsisten
        $verified = DB::transaction(function () use ($request, $payment): array {
            $lockedPayment = Payment::lockForUpdate()->findOrFail($payment->id);
            $lockedRental = Rental::lockForUpdate()->findOrFail($lockedPayment->rental_id);
            $lockedVehicle = Vehicle::lockForUpdate()->findOrFail($lockedRental->vehicle_id);

            // 2. Validasi status sebelum verifikasi agar tidak terjadi verifikasi ganda atau unit bentrok
            if ($lockedPayment->status === 'paid') {
                return [
                    'ok' => false,
                    'message' => "Pembayaran #{$lockedPayment->payment_code} sudah terverifikasi sebelumnya.",
                ];
            }

            if (in_array($lockedRental->status, ['cancelled', 'completed'], true)) {
                return [
                    'ok' => false,
                    'message' => "Transaksi #{$lockedRental->booking_code} tidak dalam status yang dapat diverifikasi.",
                ];
            }

            if ($lockedVehicle->status !== 'available') {
                return [
                    'ok' => false,
                    'message' => "Unit {$lockedVehicle->brand} {$lockedVehicle->model} ({$lockedVehicle->plate_number}) sedang tidak tersedia.",
                ];
            }

            // 3. Tandai pembayaran lunas, ubah status rental -> ongoing, dan ubah status unit -> rented
            $lockedPayment->update([
                'status' => 'paid',
                'paid_at' => $lockedPayment->paid_at ?? now(),
                'verified_by' => $request->user()->id,
            ]);

            $lockedRental->update(['status' => 'ongoing']);
            $lockedVehicle->update(['status' => 'rented']);

            return [
                'ok' => true,
                'message' => "Pembayaran #{$lockedPayment->payment_code} terverifikasi! Rental #{$lockedRental->booking_code} kini berstatus ongoing dan unit berstatus rented.",
            ];
        });

        return back()->with($verified['ok'] ? 'success' : 'error', $verified['message']);
    }
}
