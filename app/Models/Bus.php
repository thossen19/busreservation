<?php
namespace App\Models;

use App\Traits\FilterableTrait;
use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bus extends Model
{
    use FilterableTrait, GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'company_id', 'branch_id', 'bus_type_id', 'bus_category_id',
        'bus_number', 'registration_number', 'chassis_number', 'engine_number',
        'capacity', 'manufacturer', 'manufacture_year', 'model', 'color',
        'floor_count', 'has_restroom', 'has_wifi', 'has_usb', 'has_ac',
        'entertainment_system', 'status', 'image',
    ];

    protected function casts(): array
    {
        return [
            'manufacture_year' => 'integer',
            'floor_count' => 'integer',
            'has_restroom' => 'boolean',
            'has_wifi' => 'boolean',
            'has_usb' => 'boolean',
            'has_ac' => 'boolean',
            'entertainment_system' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function busType(): BelongsTo
    {
        return $this->belongsTo(BusType::class);
    }

    public function busCategory(): BelongsTo
    {
        return $this->belongsTo(BusCategory::class);
    }

    public function seatLayouts(): HasMany
    {
        return $this->hasMany(SeatLayout::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    public function tripSchedules(): HasMany
    {
        return $this->hasMany(TripSchedule::class);
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    public function busAssignments(): HasMany
    {
        return $this->hasMany(BusAssignment::class);
    }
}
