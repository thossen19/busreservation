<?php
namespace App\Models;

use App\Traits\FilterableTrait;
use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use FilterableTrait, GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'company_id', 'name', 'slug', 'source_city_id',
        'destination_city_id', 'distance_km', 'estimated_duration_minutes',
        'status', 'description',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
            'estimated_duration_minutes' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function sourceCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'source_city_id');
    }

    public function destinationCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'destination_city_id');
    }

    public function routeStops(): HasMany
    {
        return $this->hasMany(RouteStop::class)->orderBy('stop_order');
    }

    public function tripSchedules(): HasMany
    {
        return $this->hasMany(TripSchedule::class);
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    public function fareSettings(): HasMany
    {
        return $this->hasMany(FareSetting::class);
    }
}
