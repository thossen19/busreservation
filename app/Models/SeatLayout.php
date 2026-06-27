<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatLayout extends Model
{
    protected $fillable = [
        'bus_id', 'name', 'description', 'layout_type', 'total_seats', 'rows_count',
        'columns_count', 'deck_count', 'is_active', 'layout_config',
    ];

    protected function casts(): array
    {
        return [
            'total_seats' => 'integer',
            'rows_count' => 'integer',
            'columns_count' => 'integer',
            'deck_count' => 'integer',
            'is_active' => 'boolean',
            'layout_config' => 'json',
        ];
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}
