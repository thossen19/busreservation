<?php
namespace App\Models;

use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'trip_schedule_id', 'route_id', 'bus_id', 'company_id',
        'driver_id', 'date', 'departure_time', 'arrival_time',
        'estimated_arrival_time', 'status', 'available_seats', 'total_seats',
        'fare_amount', 'dynamic_fare', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'departure_time' => 'datetime:H:i',
            'arrival_time' => 'datetime:H:i',
            'estimated_arrival_time' => 'datetime:H:i',
            'available_seats' => 'integer',
            'total_seats' => 'integer',
            'fare_amount' => 'decimal:2',
            'dynamic_fare' => 'boolean',
        ];
    }

    public function tripSchedule(): BelongsTo
    {
        return $this->belongsTo(TripSchedule::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function tripPrices(): HasMany
    {
        return $this->hasMany(TripPrice::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeAvailable(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('status', 'scheduled')
            ->where('date', '>=', now()->toDateString())
            ->where('available_seats', '>', 0);
    }
}
