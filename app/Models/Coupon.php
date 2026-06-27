<?php
namespace App\Models;

use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coupon extends Model
{
    use GeneratesUuidTrait;

    protected $fillable = [
        'uuid', 'company_id', 'code', 'type', 'value', 'min_order_amount',
        'max_discount', 'usage_limit', 'used_count', 'expires_at',
        'is_active', 'description',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isValid(): bool
    {
        return $this->is_active
            && ($this->expires_at === null || $this->expires_at->isFuture())
            && ($this->usage_limit === null || $this->used_count < $this->usage_limit);
    }
}
