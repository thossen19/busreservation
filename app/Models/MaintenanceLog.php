<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceLog extends Model
{
    protected $fillable = [
        'bus_id', 'driver_id', 'service_type', 'description', 'service_date',
        'completion_date', 'cost', 'vendor_name', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'completion_date' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
