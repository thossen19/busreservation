<?php
namespace App\Models;

use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use GeneratesUuidTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'company_id', 'name', 'slug', 'email', 'phone', 'address',
        'city', 'state', 'country', 'postal_code', 'latitude', 'longitude',
        'manager_id', 'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class);
    }
}
