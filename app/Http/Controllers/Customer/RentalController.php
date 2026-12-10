<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RentalController extends Controller
{
    private const DRIVER_DAILY_FEE = 150000;

    private const INSURANCE_DAILY_FEE = 75000;

    private const DEPOSIT_AMOUNT = 500000;

    /**
     * Menampilkan daftar riwayat transaksi rental milik customer yang sedang login.
     */
    public function index(Request $request): View
    {
        $rentals = Rental::with(['vehicle.category', 'payments', 'vehicleReturn'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $activeRental = $rentals->first(fn (Rental $r): bool => in_array($r->status, ['ongoing', 'confirmed'], true));

        $counts = [
            'all' => $rentals->count(),
            'active' => $rentals->whereIn('status', ['ongoing', 'confirmed'])->count(),
            'pending' => $rentals->where('status', 'pending')->count(),
            'completed' => $rentals->where('status', 'completed')->count(),
            'cancelled' => $rentals->where('status', 'cancelled')->count(),
        ];

        return view('customer.history', [
            'rentals' => $rentals,
            'activeRental' => $activeRental,
            'counts' => $counts,
        ]);
    }

    /**
     * Menampilkan formulir booking rental untuk unit kendaraan yang dipilih.
     */
    public function create(Vehicle $vehicle): View|RedirectResponse
    {
        if ($vehicle->status !== 'available') {
            return redirect()
                ->route('customer.vehicles.show', $vehicle)
                ->with('error', 'Unit kendaraan ini sedang tidak tersedia untuk dipesan.');
        }

        $vehicle->load('category');

        return view('customer.booking', [
            'vehicle' => $vehicle,
            'driverDailyFee' => self::DRIVER_DAILY_FEE,
            'insuranceDailyFee' => self::INSURANCE_DAILY_FEE,
            'depositAmount' => self::DEPOSIT_AMOUNT,
        ]);
    }

    /**
     * Menyimpan transaksi booking baru beserta tagihan pembayaran awal secara atomik.
     */
    public function store(Request $request, Vehicle $vehicle): RedirectResponse
    {
        // 1. Validasi input tanggal sewa, opsi layanan, dan nomor SIM penyewa
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'pickup_time' => ['required', 'string', 'max:20'],
            'pickup_option' => ['required', 'in:pool,delivery'],
            'pickup_address' => ['nullable', 'string', 'max:255'],
            'with_driver' => ['nullable', 'boolean'],
            'extra_insurance' => ['nullable', 'boolean'],
            'sim_number' => ['required', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // 2. Hitung durasi hari dengan Carbon dan kalkulasi total biaya sewa
        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $totalDays = max(1, (int) $startDate->diffInDays($endDate));

        $withDriver = (bool) ($validated['with_driver'] ?? false);
        $extraInsurance = (bool) ($validated['extra_insurance'] ?? false);

        $baseAmount = (float) $vehicle->daily_rate * $totalDays;
        $driverFee = $withDriver ? self::DRIVER_DAILY_FEE * $totalDays : 0;
        $insuranceFee = $extraInsurance ? self::INSURANCE_DAILY_FEE * $totalDays : 0;
        $totalAmount = $baseAmount + $driverFee + $insuranceFee + self::DEPOSIT_AMOUNT;

        $pickupLocation = $validated['pickup_option'] === 'delivery'
            ? 'Antar ke Alamat: '.($validated['pickup_address'] ?: 'Area Jabodetabek')
            : 'Pool Pusat RentGo Cilandak';

        $user = $request->user();

        // 3. Transaksi database: kunci kendaraan, simpan booking ke rentals & tagihan awal ke payments
        $rental = DB::transaction(function () use (
            $user,
            $vehicle,
            $startDate,
            $endDate,
            $totalDays,
            $withDriver,
            $driverFee,
            $insuranceFee,
            $baseAmount,
            $totalAmount,
            $pickupLocation,
            $validated
        ): ?Rental {
            $lockedVehicle = Vehicle::lockForUpdate()->findOrFail($vehicle->id);

            if ($lockedVehicle->status !== 'available') {
                return null;
            }

            if (empty($user->sim_number) || (empty($user->phone) && ! empty($validated['phone']))) {
                $user->update([
                    'sim_number' => $user->sim_number ?: $validated['sim_number'],
                    'phone' => $user->phone ?: ($validated['phone'] ?? null),
                ]);
            }

            $rental = Rental::create([
                'booking_code' => 'RG-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                'user_id' => $user->id,
                'vehicle_id' => $lockedVehicle->id,
                'start_date' => $startDate->copy()->setTimeFromTimeString($validated['pickup_time']),
                'end_date' => $endDate->copy()->setTimeFromTimeString($validated['pickup_time']),
                'total_days' => $totalDays,
                'with_driver' => $withDriver,
                'driver_fee' => $driverFee,
                'insurance_fee' => $insuranceFee,
                'deposit_amount' => self::DEPOSIT_AMOUNT,
                'base_amount' => $baseAmount,
                'total_amount' => $totalAmount,
                'pickup_location' => $pickupLocation,
                'sim_number_snapshot' => $validated['sim_number'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            Payment::create([
                'rental_id' => $rental->id,
                'payment_code' => 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'payment_type' => 'rental',
                'payment_method' => 'virtual_account',
                'amount' => $totalAmount,
                'status' => 'pending',
            ]);

            return $rental;
        });

        if ($rental === null) {
            return redirect()
                ->route('customer.vehicles.show', $vehicle)
                ->with('error', 'Maaf, unit kendaraan ini baru saja tidak tersedia.');
        }

        return redirect()
            ->route('customer.payment.show', $rental)
            ->with('success', "Booking #{$rental->booking_code} berhasil dibuat! Silakan selesaikan pembayaran.");
    }

    /**
     * Membatalkan pesanan rental yang masih berstatus menunggu pembayaran.
     */
    public function destroy(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($rental->status !== 'pending') {
            return redirect()
                ->route('customer.history')
                ->with('error', 'Hanya pesanan berstatus menunggu pembayaran yang dapat dibatalkan.');
        }

        // Transaksi database: ubah status rental menjadi cancelled dan tandai tagihan failed
        DB::transaction(function () use ($rental): void {
            $rental->update(['status' => 'cancelled']);
            $rental->payments()->where('status', 'pending')->update(['status' => 'failed']);
        });

        return redirect()
            ->route('customer.history')
            ->with('success', "Pesanan #{$rental->booking_code} berhasil dibatalkan.");
    }
}
