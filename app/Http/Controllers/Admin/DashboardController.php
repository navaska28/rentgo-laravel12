<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard ringkasan KPI armada dan antrean transaksi yang perlu tindakan admin.
     */
    public function index(): View
    {
        // Hitung statistik ketersediaan unit armada menggunakan Eloquent ORM
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'available')->count();
        $rentedVehicles = Vehicle::where('status', 'rented')->count();
        $maintenanceVehicles = Vehicle::where('status', 'maintenance')->count();

        // Hitung total pendapatan yang sudah terverifikasi lunas pada bulan berjalan
        $monthlyRevenue = (float) Payment::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $ongoingRentalsCount = Rental::where('status', 'ongoing')->count();
        $pendingPaymentsCount = Payment::where('status', 'pending')
            ->whereHas('rental', function ($query): void {
                $query->whereIn('status', ['pending', 'confirmed']);
            })
            ->count();

        $categories = VehicleCategory::withCount('vehicles')
            ->orderByDesc('vehicles_count')
            ->get();

        $actionableRentals = Rental::with(['user', 'vehicle', 'payments'])
            ->whereIn('status', ['pending', 'confirmed', 'ongoing'])
            ->latest()
            ->take(10)
            ->get();

        $maintenanceList = Vehicle::with('category')
            ->where('status', 'maintenance')
            ->get();

        $totalActiveDeposit = (float) Rental::where('status', 'ongoing')->sum('deposit_amount');

        return view('admin.dashboard', [
            'totalVehicles' => $totalVehicles,
            'availableVehicles' => $availableVehicles,
            'rentedVehicles' => $rentedVehicles,
            'maintenanceVehicles' => $maintenanceVehicles,
            'monthlyRevenue' => $monthlyRevenue,
            'ongoingRentalsCount' => $ongoingRentalsCount,
            'pendingPaymentsCount' => $pendingPaymentsCount,
            'categories' => $categories,
            'actionableRentals' => $actionableRentals,
            'maintenanceList' => $maintenanceList,
            'totalActiveDeposit' => $totalActiveDeposit,
        ]);
    }
}
