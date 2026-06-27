<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FareSetting extends Model
{
    protected $fillable = [
        'route_id', 'bus_type_id', 'seat_type', 'base_fare', 'price_per_km',
        'min_fare', 'max_fare', 'currency', 'effective_from', 'effective_to',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_fare' => 'decimal:2',
            'price_per_km' => 'decimal:2',
            'min_fare' => 'decimal:2',
            'max_fare' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function busType(): BelongsTo
    {
        return $this->belongsTo(BusType::class);
    }
}
