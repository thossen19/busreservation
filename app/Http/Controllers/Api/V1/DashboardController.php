<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Trip;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use ApiResponseTrait;

    public function summary(): JsonResponse
    {
        $companyId = auth()->user()->company_id;
        $today = now()->toDateString();

        $data = [
            'total_bookings' => Booking::where('company_id', $companyId)->count(),
            'today_bookings' => Booking::where('company_id', $companyId)->where('booking_date', $today)->count(),
            'active_trips' => Trip::where('company_id', $companyId)->where('date', $today)->where('status', 'scheduled')->count(),
            'revenue_today' => Booking::where('company_id', $companyId)->where('booking_date', $today)->where('payment_status', 'paid')->sum('net_amount'),
            'revenue_month' => Booking::where('company_id', $companyId)->whereMonth('booking_date', now()->month)->whereYear('booking_date', now()->year)->where('payment_status', 'paid')->sum('net_amount'),
            'total_buses' => Bus::where('company_id', $companyId)->count(),
            'available_buses' => Bus::where('company_id', $companyId)->where('status', 'active')->count(),
            'total_users' => User::where('company_id', $companyId)->count(),
            'total_customers' => User::where('company_id', $companyId)->where('user_type', 'customer')->count(),
            'occupancy_rate' => $this->getOccupancyRate($companyId),
        ];

        return $this->success($data);
    }

    public function revenueChart(): JsonResponse
    {
        $companyId = auth()->user()->company_id;
        $year = now()->year;

        $revenue = Booking::where('company_id', $companyId)
            ->whereYear('booking_date', $year)
            ->where('payment_status', 'paid')
            ->select(
                DB::raw('MONTH(booking_date) as month'),
                DB::raw('SUM(net_amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = [
                'month' => now()->month($i)->format('F'),
                'revenue' => (float)($revenue[$i] ?? 0),
            ];
        }

        return $this->success($chartData);
    }

    public function topRoutes(): JsonResponse
    {
        $companyId = auth()->user()->company_id;

        $routes = Booking::where('bookings.company_id', $companyId)
            ->join('trips', 'bookings.trip_id', '=', 'trips.id')
            ->join('routes', 'trips.route_id', '=', 'routes.id')
            ->select(
                'routes.name',
                DB::raw('COUNT(*) as total_bookings'),
                DB::raw('SUM(bookings.net_amount) as total_revenue')
            )
            ->groupBy('routes.id', 'routes.name')
            ->orderByDesc('total_bookings')
            ->limit(10)
            ->get();

        return $this->success($routes);
    }

    private function getOccupancyRate(int $companyId): float
    {
        $trips = Trip::where('company_id', $companyId)
            ->where('date', '>=', now()->subDays(30))
            ->selectRaw('SUM(total_seats) as total, SUM(total_seats - available_seats) as occupied')
            ->first();

        if (!$trips || $trips->total == 0) {
            return 0;
        }

        return round(($trips->occupied / $trips->total) * 100, 2);
    }
}
