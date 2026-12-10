<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Vehicle;
use App\Models\VehicleReturn;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReturnController extends Controller
{
    /**
     * Menampilkan halaman operasional pengembalian armada, verifikasi bayar, dan inventaris unit.
     */
    public function index(): View
    {
        $vehicles = Vehicle::with('category')
            ->withCount('rentals')
            ->orderBy('id')
            ->get();

        $ongoingRentals = Rental::with(['user', 'vehicle.category', 'payments'])
            ->where('status', 'ongoing')
            ->orderBy('end_date')
            ->get();

        $pendingPayments = Payment::with(['rental.user', 'rental.vehicle'])
            ->where('status', 'pending')
            ->whereHas('rental', function ($query): void {
                $query->whereIn('status', ['pending', 'confirmed']);
            })
            ->latest()
            ->get();

        $recentReturns = VehicleReturn::with(['rental.user', 'rental.vehicle', 'inspector'])
            ->latest('returned_at')
            ->take(15)
            ->get();

        $stats = [
            'total_vehicles' => $vehicles->count(),
            'available_vehicles' => $vehicles->where('status', 'available')->count(),
            'rented_vehicles' => $vehicles->where('status', 'rented')->count(),
            'maintenance_vehicles' => $vehicles->where('status', 'maintenance')->count(),
            'ongoing_returns_count' => $ongoingRentals->count(),
            'pending_payments_count' => $pendingPayments->count(),
            'monthly_revenue' => (float) Payment::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.operations', [
            'vehicles' => $vehicles,
            'ongoingRentals' => $ongoingRentals,
            'pendingPayments' => $pendingPayments,
            'recentReturns' => $recentReturns,
            'stats' => $stats,
        ]);
    }

    /**
     * Memproses pengembalian unit kendaraan, menghitung denda keterlambatan, dan memulihkan status armada.
     */
    public function store(Request $request, Rental $rental): RedirectResponse
    {
        // 1. Validasi input waktu pengembalian aktual, checklist fisik, dan biaya tambahan
        $validated = $request->validate([
            'returned_at' => ['required', 'date'],
            'body_condition' => ['required', 'in:clean,scratched,damaged'],
            'tire_condition' => ['required', 'in:normal,damaged'],
            'interior_condition' => ['required', 'in:clean,dirty'],
            'fuel_level' => ['required', 'integer', 'min:0', 'max:100'],
            'odometer_end' => ['nullable', 'integer', 'min:0'],
            'damage_fee' => ['nullable', 'numeric', 'min:0'],
            'fuel_fee' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // 2. Transaksi database: hitung denda -> simpan vehicle_returns -> update rentals & vehicles
        $result = DB::transaction(function () use ($request, $rental, $validated): array {
            $lockedRental = Rental::with('vehicle')->lockForUpdate()->findOrFail($rental->id);
            $lockedVehicle = Vehicle::lockForUpdate()->findOrFail($lockedRental->vehicle_id);

            if ($lockedRental->status !== 'ongoing' || $lockedRental->vehicleReturn()->exists()) {
                return [
                    'ok' => false,
                    'message' => "Pengembalian untuk #{$lockedRental->booking_code} tidak dapat diproses karena status saat ini adalah {$lockedRental->status}.",
                ];
            }

            // 2a. Hitung selisih hari keterlambatan jika returned_at melewati end_date
            $returnedAt = Carbon::parse($validated['returned_at']);
            $overdueMinutes = $returnedAt->greaterThan($lockedRental->end_date)
                ? $lockedRental->end_date->diffInMinutes($returnedAt)
                : 0;
            $lateHours = $overdueMinutes > 0 ? (int) ceil($overdueMinutes / 60) : 0;
            $lateDays = $overdueMinutes > 0 ? (int) ceil($overdueMinutes / (60 * 24)) : 0;

            // 2b. Hitung nominal denda keterlambatan, total penalti, dan sisa refund deposit
            $lateFee = $lateDays * (float) $lockedVehicle->daily_rate;
            $damageFee = (float) ($validated['damage_fee'] ?? 0);
            $fuelFee = (float) ($validated['fuel_fee'] ?? 0);
            $totalPenalty = $lateFee + $damageFee + $fuelFee;
            $depositRefunded = max(0.0, (float) $lockedRental->deposit_amount - $totalPenalty);

            // 2c. Simpan hasil inspeksi dan kalkulasi denda ke tabel vehicle_returns
            VehicleReturn::create([
                'rental_id' => $lockedRental->id,
                'inspected_by' => $request->user()->id,
                'returned_at' => $returnedAt,
                'late_days' => $lateDays,
                'late_hours' => $lateHours,
                'body_condition' => $validated['body_condition'],
                'tire_condition' => $validated['tire_condition'],
                'interior_condition' => $validated['interior_condition'],
                'fuel_level' => (int) $validated['fuel_level'],
                'odometer_end' => $validated['odometer_end'] ?? null,
                'late_fee' => $lateFee,
                'damage_fee' => $damageFee,
                'fuel_fee' => $fuelFee,
                'total_penalty' => $totalPenalty,
                'deposit_refunded' => $depositRefunded,
                'notes' => $validated['notes'] ?? null,
            ]);

            // 2d. Ubah status rental menjadi completed dan kembalikan status kendaraan menjadi available
            $lockedRental->update(['status' => 'completed']);
            $lockedVehicle->update(['status' => 'available']);

            return [
                'ok' => true,
                'message' => "Pengembalian #{$lockedRental->booking_code} selesai! Terlambat: {$lateDays} hari (Denda Rp "
                    .number_format($lateFee, 0, ',', '.')."). Unit {$lockedVehicle->plate_number} kini tersedia kembali.",
            ];
        });

        return redirect()
            ->route('admin.operations')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
