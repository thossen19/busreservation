<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = Permission::query();

        if ($request->has('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        if ($request->has('group')) {
            $query->where('group', $request->group);
        }
        if ($request->has('guard_name')) {
            $query->where('guard_name', $request->guard_name);
        }

        $permissions = $query->orderBy('group')->orderBy('name')->paginate($request->per_page ?? 100);

        return $this->paginatedSuccess($permissions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,NULL,id,guard_name,' . ($request->guard_name ?? 'web'),
            'guard_name' => 'nullable|string|max:255',
            'group' => 'nullable|string|max:255',
        ]);

        $validated['guard_name'] ??= 'web';

        $permission = Permission::create($validated);

        return $this->success($permission, 'Permission created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $permission = Permission::findOrFail($id);
        return $this->success($permission);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:permissions,name,' . $id . ',id,guard_name,' . ($request->guard_name ?? $permission->guard_name),
            'guard_name' => 'nullable|string|max:255',
            'group' => 'nullable|string|max:255',
        ]);

        $permission->update($validated);

        return $this->success($permission, 'Permission updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $permission = Permission::findOrFail($id);

        if (in_array($permission->name, ['view-users', 'create-users', 'edit-users', 'delete-users'])) {
            return $this->error('Core permissions cannot be deleted', 403);
        }

        $permission->delete();

        return $this->success(null, 'Permission deleted successfully');
    }

    public function groups(): JsonResponse
    {
        $groups = Permission::select('group')->whereNotNull('group')->distinct()->orderBy('group')->pluck('group');
        return $this->success($groups);
    }
}