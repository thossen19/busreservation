<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(private MenuService $menuService) {}

    public function index(): JsonResponse
    {
        return $this->menuService->list();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'nullable|integer|min:0',
            'location' => 'required|string|in:header,footer,both',
            'is_active' => 'nullable|boolean',
            'target' => 'nullable|string|in:_self,_blank',
            'icon' => 'nullable|string|max:100',
        ]);

        return $this->menuService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->menuService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'label' => 'sometimes|string|max:255',
            'url' => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'nullable|integer|min:0',
            'location' => 'sometimes|string|in:header,footer,both',
            'is_active' => 'nullable|boolean',
            'target' => 'nullable|string|in:_self,_blank',
            'icon' => 'nullable|string|max:100',
        ]);

        return $this->menuService->update($id, $validated);
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->menuService->delete($id);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menus,id',
            'items.*.order' => 'required|integer|min:0',
            'items.*.parent_id' => 'nullable|exists:menus,id',
        ]);

        return $this->menuService->reorder($validated['items']);
    }
}
