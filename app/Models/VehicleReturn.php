<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleReturn extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'rental_id',
        'inspected_by',
        'returned_at',
        'late_days',
        'late_hours',
        'body_condition',
        'tire_condition',
        'interior_condition',
        'fuel_level',
        'odometer_end',
        'late_fee',
        'damage_fee',
        'fuel_fee',
        'total_penalty',
        'deposit_refunded',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'returned_at' => 'datetime',
            'late_days' => 'integer',
            'late_hours' => 'integer',
            'fuel_level' => 'integer',
            'odometer_end' => 'integer',
            'late_fee' => 'decimal:2',
            'damage_fee' => 'decimal:2',
            'fuel_fee' => 'decimal:2',
            'total_penalty' => 'decimal:2',
            'deposit_refunded' => 'decimal:2',
        ];
    }

    /**
     * Get the rental associated with this return record.
     */
    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    /**
     * Get the admin user who inspected the returned vehicle.
     */
    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}
