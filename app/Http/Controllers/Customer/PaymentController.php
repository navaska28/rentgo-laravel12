<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Menampilkan halaman ringkasan tagihan dan metode pembayaran untuk pesanan rental.
     */
    public function show(Request $request, Rental $rental): View
    {
        if ($rental->user_id !== $request->user()->id) {
            abort(403);
        }

        $rental->load(['vehicle.category', 'user', 'payments']);

        $payment = $rental->payments->sortByDesc('id')->first();

        return view('customer.payment', [
            'rental' => $rental,
            'payment' => $payment,
        ]);
    }

    /**
     * Menyimpan konfirmasi metode pembayaran dan bukti transfer dari customer untuk diverifikasi admin.
     */
    public function update(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->user_id !== $request->user()->id) {
            abort(403);
        }

        // Validasi input metode pembayaran dan file bukti transfer (opsional)
        $validated = $request->validate([
            'payment_method' => ['required', 'in:virtual_account,qris,bank_transfer,credit_card,cash'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payment-proofs', 'public');
        }

        // Proses DB::transaction untuk memperbarui data pembayaran dan status rental menjadi confirmed
        DB::transaction(function () use ($rental, $validated, $proofPath): void {
            $lockedRental = Rental::lockForUpdate()->findOrFail($rental->id);

            if ($lockedRental->status !== 'pending') {
                return;
            }

            $payment = $lockedRental->payments()
                ->where('payment_type', 'rental')
                ->latest()
                ->lockForUpdate()
                ->first();

            if ($payment !== null) {
                $payment->update([
                    'payment_method' => $validated['payment_method'],
                    'status' => 'pending',
                    'proof_url' => $proofPath ?: $payment->proof_url,
                    'notes' => $validated['notes'] ?? $payment->notes,
                ]);
            } else {
                Payment::create([
                    'rental_id' => $lockedRental->id,
                    'payment_code' => 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                    'payment_type' => 'rental',
                    'payment_method' => $validated['payment_method'],
                    'amount' => $lockedRental->total_amount,
                    'status' => 'pending',
                    'proof_url' => $proofPath,
                    'notes' => $validated['notes'] ?? null,
                ]);
            }

            $lockedRental->update(['status' => 'confirmed']);
        });

        return redirect()
            ->route('customer.history')
            ->with('success', "Konfirmasi pembayaran untuk #{$rental->booking_code} telah dikirim dan menunggu verifikasi admin.");
    }
}
