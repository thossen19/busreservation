<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DriverService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function __construct(private DriverService $driverService) {}

    public function index(Request $request): JsonResponse
    {
        return $this->driverService->list($request->all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'branch_id' => 'nullable|exists:branches,id',
            'license_number' => 'required|string|max:100|unique:drivers',
            'license_expiry_date' => 'nullable|date',
            'experience_years' => 'nullable|integer|min:0',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'blood_group' => 'nullable|string|max:10',
            'medical_condition' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive,suspended',
        ]);

        return $this->driverService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->driverService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'license_number' => 'sometimes|string|max:100|unique:drivers,license_number,' . $id,
            'license_expiry_date' => 'nullable|date',
            'experience_years' => 'nullable|integer|min:0',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'blood_group' => 'nullable|string|max:10',
            'medical_condition' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive,suspended',
        ]);

        return $this->driverService->update($id, $validated);
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->driverService->delete($id);
    }
}
