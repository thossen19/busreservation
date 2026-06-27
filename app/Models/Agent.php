<?php
namespace App\Models;

use App\Traits\FilterableTrait;
use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agent extends Model
{
    use FilterableTrait, GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'company_id', 'branch_id', 'agency_name',
        'agency_phone', 'agency_email', 'commission_type', 'commission_value',
        'credit_limit', 'total_earned', 'status', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'commission_value' => 'decimal:2',
            'credit_limit' => 'decimal:2',
            'total_earned' => 'decimal:2',
            'approved_at' => 'datetime',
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

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(AgentCommission::class);
    }
}
