<?php
namespace App\Console\Commands;

use App\Models\TripSchedule;
use App\Services\TripService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateTripsFromSchedules extends Command
{
    protected $signature = 'trips:generate {--days=7 : Number of days to generate trips for}';
    protected $description = 'Generate trips from active schedules';

    public function handle(TripService $tripService): void
    {
        $days = (int)$this->option('days');

        for ($day = 0; $day < $days; $day++) {
            $date = Carbon::now()->addDays($day)->toDateString();
            $dayOfWeek = Carbon::now()->addDays($day)->dayOfWeek;

            $schedules = TripSchedule::where('status', 'active')
                ->where('start_date', '<=', $date)
                ->where(function ($q) use ($date) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $date);
                })
                ->get();

            foreach ($schedules as $schedule) {
                $daysOfWeek = $schedule->days_of_week ?? [0, 1, 2, 3, 4, 5, 6];

                if (in_array($dayOfWeek, $daysOfWeek)) {
                    $exists = $schedule->trips()->where('date', $date)->exists();

                    if (!$exists) {
                        $tripService->generateFromSchedule($schedule, $date);
                        $this->info("Generated trip for schedule {$schedule->id} on {$date}");
                    }
                }
            }
        }

        $this->info('Trip generation completed.');
    }
}
