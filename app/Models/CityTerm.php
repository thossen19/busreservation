<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CityTerm extends Model
{
    protected $fillable = [
        'city_id', 'name', 'type', 'address', 'latitude', 'longitude', 'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'status' => 'boolean',
        ];
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function routeStops(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RouteStop::class, 'city_term_id');
    }
}
