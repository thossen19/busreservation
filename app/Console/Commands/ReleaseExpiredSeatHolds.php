<?php
namespace App\Console\Commands;

use App\Models\BookingSeat;
use App\Models\SeatHold;
use Illuminate\Console\Command;

class ReleaseExpiredSeatHolds extends Command
{
    protected $signature = 'seats:release-expired';
    protected $description = 'Release expired seat holds';

    public function handle(): void
    {
        $count = 0;

        $expiredBookingSeats = BookingSeat::where('status', 'reserved')
            ->where('held_until', '<', now())
            ->get();

        foreach ($expiredBookingSeats as $hold) {
            $hold->trip->increment('available_seats');
            $hold->delete();
            $this->info("Released booking seat hold {$hold->id}");
            $count++;
        }

        $expiredSeatHolds = SeatHold::where('status', 'active')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($expiredSeatHolds as $hold) {
            $hold->update(['status' => 'expired']);
            $this->info("Released seat hold {$hold->id}");
            $count++;
        }

        if ($count === 0) {
            $this->info('No expired seat holds found.');
        } else {
            $this->info("Released {$count} expired seat hold(s).");
        }
    }
}
