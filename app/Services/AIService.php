<?php
namespace App\Services;

use App\Models\Booking;
use App\Models\Route;
use App\Models\Trip;
use Illuminate\Support\Facades\Cache;

class AIService
{
    public function predictSeatDemand(int $routeId, string $date): array
    {
        $cacheKey = "seat_demand_{$routeId}_{$date}";

        return Cache::remember($cacheKey, 3600, function () use ($routeId, $date) {
            $route = Route::find($routeId);
            if (!$route) return ['demand' => 'unknown', 'confidence' => 0];

            $historicalData = Booking::whereHas('trip.route', function ($q) use ($routeId) {
                $q->where('id', $routeId);
            })
                ->whereBetween('created_at', [now()->subMonths(3), now()])
                ->selectRaw('AVG(passenger_count) as avg_passengers, COUNT(*) as total_bookings')
                ->first();

            $dayOfWeek = date('N', strtotime($date));
            $isWeekend = in_array($dayOfWeek, [6, 7]);
            $isHoliday = $this->isHoliday($date);

            $demandScore = 0;
            $factors = [];

            if ($historicalData) {
                $avgPassengers = (float)($historicalData->avg_passengers ?? 5);
                $totalBookings = (int)($historicalData->total_bookings ?? 0);

                if ($avgPassengers > 40) {
                    $demandScore += 40;
                    $factors[] = 'historically high demand';
                } elseif ($avgPassengers > 30) {
                    $demandScore += 30;
                    $factors[] = 'moderate historical demand';
                } else {
                    $demandScore += 15;
                    $factors[] = 'low historical demand';
                }

                $demandScore += min($totalBookings * 0.5, 20);
            }

            if ($isWeekend) {
                $demandScore += 20;
                $factors[] = 'weekend';
            }

            if ($isHoliday) {
                $demandScore += 25;
                $factors[] = 'holiday season';
            }

            $demandLevel = match (true) {
                $demandScore >= 70 => 'very_high',
                $demandScore >= 50 => 'high',
                $demandScore >= 30 => 'medium',
                default => 'low',
            };

            return [
                'demand' => $demandLevel,
                'score' => $demandScore,
                'confidence' => min($demandScore / 100, 0.95),
                'factors' => $factors,
                'recommended_price_multiplier' => $this->getPriceMultiplier($demandLevel),
            ];
        });
    }

    public function predictRevenue(int $months = 3): array
    {
        $predictions = [];

        for ($i = 0; $i < $months; $i++) {
            $month = now()->addMonths($i);
            $year = $month->year;
            $monthNum = $month->month;

            $historicalRevenue = Booking::whereYear('created_at', $year - 1)
                ->whereMonth('created_at', $monthNum)
                ->where('payment_status', 'paid')
                ->sum('net_amount');

            $currentGrowth = Booking::whereYear('created_at', $year)
                ->whereMonth('created_at', $monthNum)
                ->where('payment_status', 'paid')
                ->sum('net_amount');

            $growthRate = $historicalRevenue > 0
                ? (($currentGrowth - $historicalRevenue) / $historicalRevenue) * 100
                : 10;

            $predictedRevenue = $currentGrowth > 0
                ? $currentGrowth * (1 + ($growthRate / 100))
                : ($historicalRevenue > 0 ? $historicalRevenue * 1.1 : 0);

            $predictions[] = [
                'month' => $month->format('Y-m'),
                'month_name' => $month->format('F Y'),
                'predicted_revenue' => round($predictedRevenue, 2),
                'confidence' => min(abs($growthRate) > 50 ? 0.5 : 0.8, 0.95),
                'historical_revenue' => round($historicalRevenue, 2),
                'growth_rate' => round($growthRate, 2),
            ];
        }

        return $predictions;
    }

    public function detectFraud(int $bookingId): array
    {
        $booking = Booking::with('user', 'trip')->find($bookingId);
        if (!$booking) return ['is_fraud' => false, 'score' => 0];

        $fraudScore = 0;
        $flags = [];

        if ($booking->passenger_count > 10) {
            $fraudScore += 20;
            $flags[] = 'large group booking';
        }

        $recentBookings = Booking::where('user_id', $booking->user_id)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        if ($recentBookings > 5) {
            $fraudScore += 30;
            $flags[] = 'excessive bookings in short period';
        }

        if ($booking->net_amount > 50000) {
            $fraudScore += 15;
            $flags[] = 'high value booking';
        }

        if (empty($booking->contact_email)) {
            $fraudScore += 10;
            $flags[] = 'no contact email';
        }

        $totalBookings = Booking::where('contact_phone', $booking->contact_phone)->count();
        if ($totalBookings > 10) {
            $fraudScore += 25;
            $flags[] = 'phone used in many bookings';
        }

        return [
            'is_fraud' => $fraudScore >= 50,
            'score' => $fraudScore,
            'risk_level' => $fraudScore >= 70 ? 'high' : ($fraudScore >= 40 ? 'medium' : 'low'),
            'flags' => $flags,
        ];
    }

    private function isHoliday(string $date): bool
    {
        $holidays = [
            '2026-01-01' => 'New Year',
            '2026-03-26' => 'Independence Day',
            '2026-04-14' => 'Bengali New Year',
            '2026-05-01' => 'May Day',
            '2026-12-16' => 'Victory Day',
            '2026-12-25' => 'Christmas',
        ];

        return isset($holidays[$date]);
    }

    private function getPriceMultiplier(string $demand): float
    {
        return match ($demand) {
            'very_high' => 1.3,
            'high' => 1.15,
            'medium' => 1.0,
            default => 0.9,
        };
    }
}
