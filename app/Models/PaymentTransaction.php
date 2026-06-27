<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'payment_id', 'gateway', 'transaction_id', 'request_data',
        'response_data', 'status', 'raw_response', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'request_data' => 'json',
            'response_data' => 'json',
            'raw_response' => 'json',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
