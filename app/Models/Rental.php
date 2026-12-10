<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'booking_code',
        'user_id',
        'vehicle_id',
        'start_date',
        'end_date',
        'total_days',
        'with_driver',
        'driver_fee',
        'insurance_fee',
        'deposit_amount',
        'base_amount',
        'total_amount',
        'pickup_location',
        'sim_number_snapshot',
        'notes',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'total_days' => 'integer',
            'with_driver' => 'boolean',
            'driver_fee' => 'decimal:2',
            'insurance_fee' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'base_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Get the customer who placed this rental.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rented vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the payments for this rental.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the return inspection record for this rental.
     */
    public function vehicleReturn(): HasOne
    {
        return $this->hasOne(VehicleReturn::class);
    }
}
