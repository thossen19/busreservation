<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPassenger extends Model
{
    protected $fillable = [
        'booking_id', 'seat_id', 'name', 'email', 'phone', 'age', 'gender',
        'id_type', 'id_number', 'address', 'emergency_contact_name',
        'emergency_contact_phone',
    ];

    protected function casts(): array
    {
        return ['age' => 'integer'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    public function ticket(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Ticket::class, 'booking_passenger_id');
    }
}
