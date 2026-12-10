<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    /**
     * Menampilkan daftar seluruh armada kendaraan beserta relasi kategorinya.
     */
    public function index(): View
    {
        $vehicles = Vehicle::with('category')
            ->withCount('rentals')
            ->latest()
            ->get();

        return view('admin.vehicles.index', [
            'vehicles' => $vehicles,
        ]);
    }

    /**
     * Menampilkan form tambah unit kendaraan baru pada panel admin.
     */
    public function create(): View
    {
        $categories = VehicleCategory::orderBy('id')->get();

        return view('admin.vehicles.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Menyimpan unit kendaraan baru ke database beserta upload gambar opsional ke storage publik.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input data kendaraan dan file foto (maks 2MB)
        $validated = $request->validate([
            'vehicle_category_id' => ['required', 'exists:vehicle_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'year' => ['required', 'integer', 'min:1990', 'max:2035'],
            'transmission' => ['required', 'in:matic,manual'],
            'fuel_type' => ['nullable', 'in:bensin,diesel,hybrid,listrik'],
            'seat_capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'late_fee_per_hour' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,rented,maintenance'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        // 2. Simpan foto kendaraan ke storage/app/public/vehicles jika diunggah
        unset($validated['image']);
        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('vehicles', 'public');
        }

        $validated['fuel_type'] = $validated['fuel_type'] ?? 'bensin';
        $validated['late_fee_per_hour'] = $validated['late_fee_per_hour'] ?? 50000;

        $vehicle = Vehicle::create($validated);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', "Unit {$vehicle->brand} {$vehicle->model} ({$vehicle->plate_number}) berhasil ditambahkan.");
    }

    /**
     * Mengarahkan rute show resource admin ke halaman edit kendaraan.
     */
    public function show(Vehicle $vehicle): RedirectResponse
    {
        return redirect()->route('admin.vehicles.edit', $vehicle);
    }

    /**
     * Menampilkan form edit data kendaraan pada panel admin.
     */
    public function edit(Vehicle $vehicle): View
    {
        $categories = VehicleCategory::orderBy('id')->get();

        return view('admin.vehicles.edit', [
            'vehicle' => $vehicle,
            'categories' => $categories,
        ]);
    }

    /**
     * Memperbarui data kendaraan di database serta mengganti foto lama jika ada upload baru.
     */
    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        // 1. Validasi input atribut armada termasuk keunikan plat nomor dan file foto opsional
        $validated = $request->validate([
            'vehicle_category_id' => ['required', 'exists:vehicle_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'plate_number' => ['required', 'string', 'max:20', Rule::unique('vehicles', 'plate_number')->ignore($vehicle->id)],
            'year' => ['required', 'integer', 'min:1990', 'max:2035'],
            'transmission' => ['required', 'in:matic,manual'],
            'fuel_type' => ['nullable', 'in:bensin,diesel,hybrid,listrik'],
            'seat_capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'late_fee_per_hour' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,rented,maintenance'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        // 2. Jika ada upload gambar baru, hapus gambar lama di storage lalu simpan gambar baru
        unset($validated['image']);
        if ($request->hasFile('image')) {
            $this->deleteLocalImage($vehicle->image_url);
            $validated['image_url'] = $request->file('image')->store('vehicles', 'public');
        }

        $validated['fuel_type'] = $validated['fuel_type'] ?? $vehicle->fuel_type;
        $validated['late_fee_per_hour'] = $validated['late_fee_per_hour'] ?? $vehicle->late_fee_per_hour;

        $vehicle->update($validated);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', "Data unit {$vehicle->brand} {$vehicle->model} ({$vehicle->plate_number}) berhasil diperbarui.");
    }

    /**
     * Menghapus unit kendaraan jika tidak memiliki transaksi rental yang sedang berjalan atau menunggu pembayaran.
     */
    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        // 1. Tolak penghapusan jika unit masih memiliki transaksi ongoing atau menunggu pembayaran
        $hasActiveRentals = $vehicle->rentals()
            ->whereIn('status', ['ongoing', 'pending', 'confirmed'])
            ->exists();

        if ($hasActiveRentals) {
            return redirect()
                ->route('admin.vehicles.index')
                ->with('error', "Unit {$vehicle->brand} {$vehicle->model} ({$vehicle->plate_number}) tidak dapat dihapus karena masih memiliki transaksi rental berstatus ongoing atau menunggu pembayaran.");
        }

        // 2. Hapus file gambar dari storage publik (jika ada) lalu hapus record kendaraan
        $this->deleteLocalImage($vehicle->image_url);
        $vehicleLabel = "{$vehicle->brand} {$vehicle->model} ({$vehicle->plate_number})";
        $vehicle->delete();

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', "Unit {$vehicleLabel} berhasil dihapus dari daftar armada.");
    }

    /**
     * Menghapus file gambar kendaraan lokal dari disk public secara aman.
     */
    private function deleteLocalImage(?string $imageUrl): void
    {
        if (! $imageUrl || Str::startsWith($imageUrl, ['http://', 'https://'])) {
            return;
        }

        $storagePath = ltrim(Str::after($imageUrl, '/storage/'), '/');

        if ($storagePath !== '' && Storage::disk('public')->exists($storagePath)) {
            Storage::disk('public')->delete($storagePath);
        }
    }
}
