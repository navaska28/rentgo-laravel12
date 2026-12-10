<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleVehicle(): Vehicle
    {
        $category = VehicleCategory::create([
            'name' => 'MPV Keluarga',
            'slug' => 'mpv-keluarga',
            'description' => 'Mobil keluarga.',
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
            'daily_rate' => 450000,
            'late_fee_per_hour' => 50000,
            'status' => 'available',
            'description' => 'MPV nyaman.',
        ]);
    }

    public function test_catalog_and_vehicle_detail_render_dynamic_database_records(): void
    {
        $vehicle = $this->createSampleVehicle();

        $this->get(route('customer.catalog'))
            ->assertOk()
            ->assertSee('MPV Keluarga')
            ->assertSee('Toyota Avanza 1.5 G CVT')
            ->assertSee('450.000');

        $this->get(route('customer.vehicles.show', $vehicle))
            ->assertOk()
            ->assertSee('Toyota Avanza 1.5 G CVT')
            ->assertSee('B 1892 KRF');
    }

    public function test_guest_is_redirected_to_login_from_booking_and_history(): void
    {
        $vehicle = $this->createSampleVehicle();

        $this->get(route('customer.booking.create', $vehicle))
            ->assertRedirect(route('login'));

        $this->get(route('customer.history'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_book_pay_and_view_rental_history(): void
    {
        $vehicle = $this->createSampleVehicle();
        $customer = User::factory()->create([
            'role' => 'customer',
            'phone' => '081234567890',
            'sim_number' => '3174051208950001',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.booking.create', $vehicle))
            ->assertOk()
            ->assertSee('Toyota Avanza 1.5 G CVT');

        $startDate = now()->addDay()->format('Y-m-d');
        $endDate = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($customer)->post(route('customer.booking.store', $vehicle), [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'pickup_time' => '09:00',
            'pickup_option' => 'pool',
            'with_driver' => '0',
            'extra_insurance' => '1',
            'sim_number' => '3174051208950001',
            'phone' => '081234567890',
        ]);

        $rental = Rental::firstOrFail();
        $response->assertRedirect(route('customer.payment.show', $rental));

        $this->assertSame(2, $rental->total_days);
        $this->assertEquals(1550000.00, (float) $rental->total_amount);

        $this->actingAs($customer)
            ->get(route('customer.payment.show', $rental))
            ->assertOk()
            ->assertSee($rental->booking_code);

        $this->actingAs($customer)
            ->post(route('customer.payment.confirm', $rental), [
                'payment_method' => 'qris',
            ])
            ->assertRedirect(route('customer.history'));

        $rental->refresh();
        $vehicle->refresh();
        $payment = Payment::where('rental_id', $rental->id)->firstOrFail();

        $this->assertSame('confirmed', $rental->status);
        $this->assertSame('available', $vehicle->status);
        $this->assertSame('pending', $payment->status);
        $this->assertSame('qris', $payment->payment_method);

        $this->actingAs($customer)
            ->get(route('customer.history'))
            ->assertOk()
            ->assertSee($rental->booking_code)
            ->assertSee('Toyota Avanza 1.5 G CVT');
    }

    public function test_other_user_cannot_access_payment_page(): void
    {
        $vehicle = $this->createSampleVehicle();
        $owner = User::factory()->create(['role' => 'customer']);
        $otherUser = User::factory()->create(['role' => 'customer']);

        $rental = Rental::create([
            'booking_code' => 'RG-TEST-0001',
            'user_id' => $owner->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'total_days' => 1,
            'with_driver' => false,
            'driver_fee' => 0,
            'insurance_fee' => 0,
            'deposit_amount' => 500000,
            'base_amount' => 450000,
            'total_amount' => 950000,
            'pickup_location' => 'Pool Pusat RentGo Cilandak',
            'status' => 'pending',
        ]);

        $this->actingAs($otherUser)
            ->get(route('customer.payment.show', $rental))
            ->assertForbidden();
    }
}
