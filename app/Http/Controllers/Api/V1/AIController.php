<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AIService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AIController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private AIService $aiService) {}

    public function seatDemand(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'route_id' => 'required|exists:routes,id',
            'date' => 'required|date_format:Y-m-d',
        ]);

        $result = $this->aiService->predictSeatDemand($validated['route_id'], $validated['date']);

        return $this->success($result);
    }

    public function revenuePrediction(): JsonResponse
    {
        $result = $this->aiService->predictRevenue();

        return $this->success($result);
    }

    public function fraudDetection(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $result = $this->aiService->detectFraud($validated['booking_id']);

        return $this->success($result);
    }
}
