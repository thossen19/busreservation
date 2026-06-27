<?php
namespace App\Models;

use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TripSchedule extends Model
{
    use GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'route_id', 'bus_id', 'company_id', 'branch_id',
        'departure_time', 'arrival_time', 'frequency', 'days_of_week',
        'start_date', 'end_date', 'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime:H:i',
            'arrival_time' => 'datetime:H:i',
            'days_of_week' => 'json',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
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

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
