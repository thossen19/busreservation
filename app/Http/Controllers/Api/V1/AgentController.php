<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function __construct(private AgentService $agentService) {}

    public function index(Request $request): JsonResponse
    {
        return $this->agentService->list($request->all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'branch_id' => 'nullable|exists:branches,id',
            'agency_name' => 'required|string|max:255',
            'agency_phone' => 'nullable|string|max:20',
            'agency_email' => 'nullable|email|max:255',
            'commission_type' => 'required|string|in:percentage,fixed',
            'commission_value' => 'required|numeric|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:active,inactive,pending,suspended',
        ]);

        return $this->agentService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->agentService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'agency_name' => 'sometimes|string|max:255',
            'agency_phone' => 'nullable|string|max:20',
            'agency_email' => 'nullable|email|max:255',
            'commission_type' => 'sometimes|string|in:percentage,fixed',
            'commission_value' => 'sometimes|numeric|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:active,inactive,pending,suspended',
        ]);

        return $this->agentService->update($id, $validated);
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->agentService->delete($id);
    }
}
