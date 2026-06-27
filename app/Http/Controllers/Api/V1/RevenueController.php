<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = Payment::with(['booking.trip.route', 'user'])
            ->whereIn('status', ['completed', 'paid']);

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('booking', fn ($b) => $b->where('booking_number', 'LIKE', "%{$s}%"))
                  ->orWhereHas('booking.trip.route', fn ($r) => $r->where('name', 'LIKE', "%{$s}%"))
                  ->orWhere('transaction_id', 'LIKE', "%{$s}%")
                  ->orWhere('payment_method', 'LIKE', "%{$s}%");
            });
        }
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $items = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 100);

        $items->getCollection()->transform(function ($p) {
            return [
                'id' => $p->id,
                'date' => $p->paid_at?->format('Y-m-d') ?? $p->created_at->format('Y-m-d'),
                'description' => $p->booking
                    ? 'Booking #' . $p->booking->booking_number . ' — ' . ($p->booking->trip?->route?->name ?? 'N/A')
                    : 'Payment #' . $p->id,
                'category' => ucfirst(str_replace('_', ' ', $p->payment_method)),
                'amount' => (float) $p->amount,
                'status' => $p->status,
            ];
        });

        $stats = [
            'total' => (float) Payment::whereIn('status', ['completed', 'paid'])->sum('amount'),
            'today' => (float) Payment::whereIn('status', ['completed', 'paid'])
                ->whereDate('created_at', today())->sum('amount'),
            'this_month' => (float) Payment::whereIn('status', ['completed', 'paid'])
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->sum('amount'),
            'count' => Payment::whereIn('status', ['completed', 'paid'])->count(),
        ];

        return $this->paginatedSuccess($items, 'Success', 200, ['stats' => $stats]);
    }
}
