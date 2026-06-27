<?php
namespace App\Services;

use App\Models\Driver;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class DriverService
{
    use ApiResponseTrait;

    public function list(array $filters = []): JsonResponse
    {
        $query = Driver::with(['user', 'branch'])
            ->byCompany(auth()->user()->company_id ?? 0);

        if (!empty($filters['search'])) {
            $query->search($filters['search'], ['license_number', 'emergency_contact_name']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['blood_group'])) {
            $query->where('blood_group', $filters['blood_group']);
        }

        $drivers = $query->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($drivers);
    }

    public function create(array $data): JsonResponse
    {
        $data['company_id'] = auth()->user()->company_id;
        $driver = Driver::create($data);

        return $this->success($driver->load(['user', 'branch']), 'Driver created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $driver = Driver::with(['user', 'branch', 'company'])->findOrFail($id);
        return $this->success($driver);
    }

    public function update(int $id, array $data): JsonResponse
    {
        $driver = Driver::findOrFail($id);
        $driver->update($data);

        return $this->success($driver->load(['user', 'branch']), 'Driver updated');
    }

    public function delete(int $id): JsonResponse
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        return $this->success(null, 'Driver deleted');
    }
}
