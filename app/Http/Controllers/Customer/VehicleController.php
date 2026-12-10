<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\View\View;

class VehicleController extends Controller
{
    /**
     * Menampilkan daftar seluruh kategori dan unit kendaraan pada halaman katalog.
     */
    public function index(): View
    {
        $categories = VehicleCategory::withCount('vehicles')
            ->orderBy('id')
            ->get();

        $vehicles = Vehicle::with('category')
            ->orderBy('id')
            ->get();

        return view('customer.catalog', [
            'categories' => $categories,
            'vehicles' => $vehicles,
        ]);
    }

    /**
     * Menampilkan halaman detail spesifikasi kendaraan dan kalkulator estimasi sewa.
     */
    public function show(Vehicle $vehicle): View
    {
        $vehicle->load('category');

        $relatedVehicles = Vehicle::with('category')
            ->where('id', '!=', $vehicle->id)
            ->take(3)
            ->get();

        return view('customer.vehicle-detail', [
            'vehicle' => $vehicle,
            'relatedVehicles' => $relatedVehicles,
        ]);
    }
}
