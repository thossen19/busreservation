<?php
namespace App\Models;

use App\Traits\GeneratesTicketNumberTrait;
use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use GeneratesUuidTrait, GeneratesTicketNumberTrait, SoftDeletes;

    protected $fillable = [
        'uuid', 'ticket_number', 'booking_id', 'booking_passenger_id',
        'trip_id', 'seat_id', 'status', 'issue_date', 'boarding_point',
        'dropping_point', 'qr_code', 'barcode', 'check_in_time',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'datetime',
            'check_in_time' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function bookingPassenger(): BelongsTo
    {
        return $this->belongsTo(BookingPassenger::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}
