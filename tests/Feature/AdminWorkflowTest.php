<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\VehicleReturn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createVehicle(float $dailyRate = 450000): Vehicle
    {
        $category = VehicleCategory::create([
            'name' => 'MPV Keluarga',
            'slug' => 'mpv-keluarga',
            'description' => 'MPV nyaman.',
        ]);

        return Vehicle::create([
            'vehicle_category_id' => $category->id,
            'brand' => 'Toyota',
            'model' => 'Avanza 1.5 G CVT',
            'plate_number' => 'B 1892 KRF',
            'year' => 2023,
            'transmission' => 'matic',
            'fuel_type' => 'bensin',
            'seat_capacity' => 7,
            'daily_rate' => $dailyRate,
            'late_fee_per_hour' => 50000,
            'status' => 'available',
        ]);
    }

    public function test_role_middleware_enforces_admin_and_customer_route_separation(): void
    {
        $vehicle = $this->createVehicle();
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('admin.operations'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('customer.history'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('customer.booking.create', $vehicle))
            ->assertForbidden()
            ->assertSee('Akun Admin tidak dapat mengakses halaman booking atau transaksi customer');

        $this->actingAs($admin)
            ->post(route('customer.booking.store', $vehicle), [])
            ->assertForbidden()
            ->assertSee('Akun Admin tidak dapat mengakses halaman booking atau transaksi customer');
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_preview_mode_hides_booking(): void
    {
        $vehicle = $this->createVehicle();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Mode Customer');

        $this->actingAs($admin)
            ->get(route('customer.catalog'))
            ->assertOk()
            ->assertSee('Mode Pratinjau Admin')
            ->assertSee(route('admin.vehicles.edit', $vehicle))
            ->assertDontSee(route('customer.booking.create', $vehicle));

        $this->actingAs($admin)
            ->get(route('customer.vehicles.show', $vehicle))
            ->assertOk()
            ->assertSee('Mode Pratinjau Admin')
            ->assertSee('Edit Kendaraan di Panel Admin')
            ->assertDontSee('Lanjut ke Form Booking');
    }

    public function test_admin_can_edit_and_update_vehicle(): void
    {
        $vehicle = $this->createVehicle();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.vehicles.edit', $vehicle))
            ->assertOk()
            ->assertSee($vehicle->plate_number);

        $this->actingAs($admin)
            ->put(route('admin.vehicles.update', $vehicle), [
                'vehicle_category_id' => $vehicle->vehicle_category_id,
                'brand' => 'Toyota',
                'model' => 'Avanza Veloz',
                'plate_number' => $vehicle->plate_number,
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'seat_capacity' => 7,
                'daily_rate' => 500000,
                'late_fee_per_hour' => 60000,
                'status' => 'maintenance',
                'description' => 'Updated unit.',
            ])
            ->assertRedirect(route('admin.vehicles.index'));

        $vehicle->refresh();
        $this->assertSame('Avanza Veloz', $vehicle->model);
        $this->assertSame('maintenance', $vehicle->status);
        $this->assertEquals(500000.00, (float) $vehicle->daily_rate);
    }

    public function test_admin_can_list_and_create_vehicle_with_uploaded_image_and_replace_it(): void
    {
        Storage::fake('public');

        $category = VehicleCategory::create([
            'name' => 'SUV',
            'slug' => 'suv',
            'description' => 'SUV tangguh.',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.vehicles.index'))
            ->assertOk()
            ->assertSee('Tambah Kendaraan');

        $this->actingAs($admin)
            ->get(route('admin.vehicles.create'))
            ->assertOk()
            ->assertSee('Tambah Kendaraan Baru');

        $firstImage = UploadedFile::fake()->image('hrv.png');

        $this->actingAs($admin)
            ->post(route('admin.vehicles.store'), [
                'vehicle_category_id' => $category->id,
                'brand' => 'Honda',
                'model' => 'HR-V RS',
                'plate_number' => 'B 9999 HRV',
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'seat_capacity' => 5,
                'daily_rate' => 750000,
                'late_fee_per_hour' => 75000,
                'status' => 'available',
                'image' => $firstImage,
                'description' => 'SUV nyaman.',
            ])
            ->assertRedirect(route('admin.vehicles.index'))
            ->assertSessionHas('success');

        $vehicle = Vehicle::where('plate_number', 'B 9999 HRV')->firstOrFail();
        $oldImagePath = $vehicle->image_url;

        $this->assertNotNull($oldImagePath);
        Storage::disk('public')->assertExists($oldImagePath);

        $secondImage = UploadedFile::fake()->image('hrv-new.png');

        $this->actingAs($admin)
            ->put(route('admin.vehicles.update', $vehicle), [
                'vehicle_category_id' => $category->id,
                'brand' => 'Honda',
                'model' => 'HR-V Turbo',
                'plate_number' => 'B 9999 HRV',
                'year' => 2024,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'seat_capacity' => 5,
                'daily_rate' => 800000,
                'late_fee_per_hour' => 75000,
                'status' => 'available',
                'image' => $secondImage,
            ])
            ->assertRedirect(route('admin.vehicles.index'));

        $vehicle->refresh();
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($vehicle->image_url);
        $this->assertSame('HR-V Turbo', $vehicle->model);
    }

    public function test_admin_destroy_blocks_active_rental_and_deletes_safe_vehicle_with_image(): void
    {
        Storage::fake('public');

        $vehicle = $this->createVehicle();
        $imagePath = UploadedFile::fake()->image('unit.png')->store('vehicles', 'public');
        $vehicle->update(['image_url' => $imagePath]);

        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $rental = Rental::create([
            'booking_code' => 'RG-DEL-001',
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now(),
            'end_date' => now()->addDay(),
            'total_days' => 1,
            'with_driver' => false,
            'driver_fee' => 0,
            'insurance_fee' => 0,
            'deposit_amount' => 500000,
            'base_amount' => 450000,
            'total_amount' => 950000,
            'pickup_location' => 'Pool Pusat RentGo Cilandak',
            'status' => 'ongoing',
        ]);

        // Ditolak ketika masih ada rental ongoing
        $this->actingAs($admin)
            ->delete(route('admin.vehicles.destroy', $vehicle))
            ->assertRedirect(route('admin.vehicles.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('vehicles', ['id' => $vehicle->id]);
        Storage::disk('public')->assertExists($imagePath);

        // Setelah rental selesai, kendaraan aman dihapus bersama fotonya
        $rental->update(['status' => 'completed']);

        $this->actingAs($admin)
            ->delete(route('admin.vehicles.destroy', $vehicle))
            ->assertRedirect(route('admin.vehicles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_payment_verification_sets_rental_ongoing_and_vehicle_rented(): void
    {
        $vehicle = $this->createVehicle();
        $customer = User::factory()->create(['role' => 'customer', 'sim_number' => '3174051208950001']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($customer)->post(route('customer.booking.store', $vehicle), [
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'pickup_time' => '09:00',
            'pickup_option' => 'pool',
            'with_driver' => '0',
            'extra_insurance' => '0',
            'sim_number' => '3174051208950001',
        ]);

        $rental = Rental::firstOrFail();
        $payment = Payment::where('rental_id', $rental->id)->firstOrFail();

        $this->actingAs($customer)->post(route('customer.payment.confirm', $rental), [
            'payment_method' => 'bank_transfer',
        ])->assertRedirect(route('customer.history'));

        $this->assertSame('confirmed', $rental->fresh()->status);
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertSame('available', $vehicle->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.payments.verify', $payment))
            ->assertRedirect();

        $payment->refresh();
        $rental->refresh();
        $vehicle->refresh();

        $this->assertSame('paid', $payment->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame('ongoing', $rental->status);
        $this->assertSame('rented', $vehicle->status);
    }

    public function test_admin_return_calculates_late_days_and_late_fee_and_restores_vehicle_available(): void
    {
        $vehicle = $this->createVehicle(450000);
        $vehicle->update(['status' => 'rented']);

        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $endDate = now()->subDays(2)->setTime(9, 0, 0);
        $rental = Rental::create([
            'booking_code' => 'RG-LATE-001',
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => $endDate->copy()->subDays(2),
            'end_date' => $endDate,
            'total_days' => 2,
            'with_driver' => false,
            'driver_fee' => 0,
            'insurance_fee' => 0,
            'deposit_amount' => 500000,
            'base_amount' => 900000,
            'total_amount' => 1400000,
            'pickup_location' => 'Pool Pusat RentGo Cilandak',
            'status' => 'ongoing',
        ]);

        $returnedAt = $endDate->copy()->addDays(2);

        $this->actingAs($admin)
            ->get(route('admin.operations'))
            ->assertOk()
            ->assertSee('RG-LATE-001');

        $this->actingAs($admin)
            ->post(route('admin.returns.store', $rental), [
                'returned_at' => $returnedAt->format('Y-m-d H:i:s'),
                'body_condition' => 'clean',
                'tire_condition' => 'normal',
                'interior_condition' => 'clean',
                'fuel_level' => 100,
                'odometer_end' => 15400,
                'damage_fee' => 0,
                'fuel_fee' => 0,
                'notes' => 'Terlambat 2 hari.',
            ])
            ->assertRedirect(route('admin.operations'));

        $rental->refresh();
        $vehicle->refresh();
        $returnRecord = VehicleReturn::where('rental_id', $rental->id)->firstOrFail();

        $this->assertSame('completed', $rental->status);
        $this->assertSame('available', $vehicle->status);
        $this->assertSame(2, $returnRecord->late_days);
        $this->assertEquals(900000.00, (float) $returnRecord->late_fee);
        $this->assertEquals(900000.00, (float) $returnRecord->total_penalty);
        $this->assertEquals(0.00, (float) $returnRecord->deposit_refunded);
        $this->assertSame($admin->id, $returnRecord->inspected_by);
    }

    public function test_admin_on_time_return_has_zero_late_fee_and_full_deposit_refund(): void
    {
        $vehicle = $this->createVehicle(500000);
        $vehicle->update(['status' => 'rented']);

        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $endDate = now()->addDay()->setTime(9, 0, 0);
        $rental = Rental::create([
            'booking_code' => 'RG-ONTIME-001',
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now(),
            'end_date' => $endDate,
            'total_days' => 1,
            'with_driver' => false,
            'driver_fee' => 0,
            'insurance_fee' => 0,
            'deposit_amount' => 500000,
            'base_amount' => 500000,
            'total_amount' => 1000000,
            'pickup_location' => 'Pool Pusat RentGo Cilandak',
            'status' => 'ongoing',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.returns.store', $rental), [
                'returned_at' => $endDate->copy()->subHour()->format('Y-m-d H:i:s'),
                'body_condition' => 'clean',
                'tire_condition' => 'normal',
                'interior_condition' => 'clean',
                'fuel_level' => 100,
                'damage_fee' => 0,
                'fuel_fee' => 0,
            ])
            ->assertRedirect(route('admin.operations'));

        $returnRecord = VehicleReturn::where('rental_id', $rental->id)->firstOrFail();

        $this->assertSame('completed', $rental->fresh()->status);
        $this->assertSame('available', $vehicle->fresh()->status);
        $this->assertSame(0, $returnRecord->late_days);
        $this->assertEquals(0.00, (float) $returnRecord->late_fee);
        $this->assertEquals(500000.00, (float) $returnRecord->deposit_refunded);
    }
}
