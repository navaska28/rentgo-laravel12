<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'vehicle_category_id',
        'brand',
        'model',
        'plate_number',
        'year',
        'transmission',
        'fuel_type',
        'seat_capacity',
        'daily_rate',
        'late_fee_per_hour',
        'status',
        'image_url',
        'description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'seat_capacity' => 'integer',
            'daily_rate' => 'decimal:2',
            'late_fee_per_hour' => 'decimal:2',
        ];
    }

    /**
     * Get the category that owns the vehicle.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }

    /**
     * Get the rentals associated with this vehicle.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
