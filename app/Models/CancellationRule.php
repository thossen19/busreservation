<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CancellationRule extends Model
{
    protected $fillable = [
        'company_id', 'hours_before_departure', 'refund_percentage', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'hours_before_departure' => 'integer',
            'refund_percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
