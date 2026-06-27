<?php
namespace App\Models;

use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promotion extends Model
{
    use GeneratesUuidTrait;

    protected $fillable = [
        'uuid', 'company_id', 'name', 'slug', 'type', 'description',
        'discount_type', 'discount_value', 'start_date', 'end_date',
        'conditions', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'conditions' => 'json',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isActive(): bool
    {
        return $this->is_active
            && $this->start_date <= now()->toDateString()
            && $this->end_date >= now()->toDateString();
    }
}
