<?php
namespace App\Services;

use App\Models\Agent;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AgentService
{
    use ApiResponseTrait;

    public function list(array $filters = []): JsonResponse
    {
        $query = Agent::with(['user', 'branch'])
            ->byCompany(auth()->user()->company_id ?? 0);

        if (!empty($filters['search'])) {
            $query->search($filters['search'], ['agency_name', 'agency_phone', 'agency_email']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['commission_type'])) {
            $query->where('commission_type', $filters['commission_type']);
        }

        $agents = $query->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($agents);
    }

    public function create(array $data): JsonResponse
    {
        $data['company_id'] = auth()->user()->company_id;
        $agent = Agent::create($data);

        return $this->success($agent->load(['user', 'branch']), 'Agent created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $agent = Agent::with(['user', 'branch', 'company', 'commissions'])->findOrFail($id);
        return $this->success($agent);
    }

    public function update(int $id, array $data): JsonResponse
    {
        $agent = Agent::findOrFail($id);
        $agent->update($data);

        return $this->success($agent->load(['user', 'branch']), 'Agent updated');
    }

    public function delete(int $id): JsonResponse
    {
        $agent = Agent::findOrFail($id);
        $agent->delete();

        return $this->success(null, 'Agent deleted');
    }
}
