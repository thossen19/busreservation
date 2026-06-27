<?php
namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BaseRepositoryInterface
{
    public function all(array $columns = ['*'], array $relations = []): Collection;
    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator;
    public function findById(int $id, array $columns = ['*'], array $relations = []): ?Model;
    public function findByUuid(string $uuid, array $columns = ['*'], array $relations = []): ?Model;
    public function create(array $attributes): Model;
    public function update(int $id, array $attributes): bool;
    public function deleteById(int $id): bool;
    public function restoreById(int $id): bool;
    public function forceDeleteById(int $id): bool;
}
