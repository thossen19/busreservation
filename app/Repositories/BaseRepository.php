<?php
namespace App\Repositories;

use App\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements BaseRepositoryInterface
{
    public function __construct(protected Model $model) {}

    public function all(array $columns = ['*'], array $relations = []): Collection
    {
        return $this->model->with($relations)->get($columns);
    }

    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator
    {
        return $this->model->with($relations)->paginate($perPage, $columns);
    }

    public function findById(int $id, array $columns = ['*'], array $relations = []): ?Model
    {
        return $this->model->with($relations)->find($id, $columns);
    }

    public function findByUuid(string $uuid, array $columns = ['*'], array $relations = []): ?Model
    {
        return $this->model->with($relations)->where('uuid', $uuid)->first($columns);
    }

    public function create(array $attributes): Model
    {
        return $this->model->create($attributes);
    }

    public function update(int $id, array $attributes): bool
    {
        $model = $this->findById($id);
        if (!$model) {
            return false;
        }
        return $model->update($attributes);
    }

    public function deleteById(int $id): bool
    {
        $model = $this->findById($id);
        if (!$model) {
            return false;
        }
        return $model->delete();
    }

    public function restoreById(int $id): bool
    {
        $model = $this->model->onlyTrashed()->find($id);
        if (!$model) {
            return false;
        }
        return $model->restore();
    }

    public function forceDeleteById(int $id): bool
    {
        $model = $this->model->onlyTrashed()->find($id);
        if (!$model) {
            return false;
        }
        return $model->forceDelete();
    }
}
