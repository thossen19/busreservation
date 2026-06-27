<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    protected $fillable = [
        'bus_id', 'seat_layout_id', 'seat_number', 'seat_label', 'row_number',
        'column_number', 'deck', 'seat_type', 'position_x', 'position_y',
        'is_window', 'is_aisle', 'is_near_exit', 'is_near_restroom', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'row_number' => 'integer',
            'column_number' => 'integer',
            'position_x' => 'integer',
            'position_y' => 'integer',
            'is_window' => 'boolean',
            'is_aisle' => 'boolean',
            'is_near_exit' => 'boolean',
            'is_near_restroom' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function seatLayout(): BelongsTo
    {
        return $this->belongsTo(SeatLayout::class);
    }

    public function bookingPassengers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BookingPassenger::class);
    }

    public function bookingSeats(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }
}
