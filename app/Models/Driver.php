<?php
namespace App\Models;

use App\Traits\FilterableTrait;
use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use FilterableTrait, GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'company_id', 'branch_id', 'license_number',
        'license_expiry_date', 'experience_years', 'emergency_contact_name',
        'emergency_contact_phone', 'blood_group', 'medical_condition', 'status',
    ];

    protected function casts(): array
    {
        return [
            'license_expiry_date' => 'date',
            'experience_years' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

    public function busAssignments(): HasMany
    {
        return $this->hasMany(BusAssignment::class);
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }
}
