<?php
namespace App\Models;

use App\Traits\GeneratesBookingNumberTrait;
use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use GeneratesUuidTrait, GeneratesBookingNumberTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'booking_number', 'user_id', 'company_id', 'branch_id',
        'agent_id', 'trip_id', 'booking_type', 'status', 'passenger_count',
        'total_fare', 'discount_amount', 'tax_amount', 'commission_amount',
        'net_amount', 'paid_amount', 'due_amount', 'payment_status',
        'cancellation_reason', 'cancelled_at', 'booking_date',
        'contact_name', 'contact_email', 'contact_phone', 'special_requests',
    ];

    protected function casts(): array
    {
        return [
            'passenger_count' => 'integer',
            'total_fare' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_amount' => 'decimal:2',
            'booking_date' => 'date',
            'cancelled_at' => 'datetime',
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

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(BookingPassenger::class);
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }
}
