<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteStop extends Model
{
    protected $fillable = [
        'route_id', 'city_term_id', 'stop_order', 'name',
        'distance_from_start', 'estimated_arrival_minutes',
        'waiting_time_minutes', 'is_main_stop',
    ];

    protected function casts(): array
    {
        return [
            'stop_order' => 'integer',
            'distance_from_start' => 'decimal:2',
            'estimated_arrival_minutes' => 'integer',
            'waiting_time_minutes' => 'integer',
            'is_main_stop' => 'boolean',
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function cityTerm(): BelongsTo
    {
        return $this->belongsTo(CityTerm::class);
    }
}
