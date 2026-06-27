<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    protected $fillable = [
        'code', 'name', 'type', 'is_active', 'is_test_mode', 'logo_url',
        'sort_order', 'credentials', 'supported_currencies', 'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_test_mode' => 'boolean',
            'sort_order' => 'integer',
            'credentials' => 'json',
            'supported_currencies' => 'json',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBangladeshi($query)
    {
        return $query->where('type', 'bangladeshi');
    }

    public function scopeInternational($query)
    {
        return $query->where('type', 'international');
    }
}