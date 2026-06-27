<?php

namespace App\Services;

use App\Models\Menu;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    use ApiResponseTrait;

    public function list(): JsonResponse
    {
        $menus = Menu::with('children')->orderBy('order')->get();
        return $this->success($menus);
    }

    public function create(array $data): JsonResponse
    {
        $menu = Menu::create($data);
        $this->forgetCache();
        return $this->success($menu->load('children'), 'Menu created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $menu = Menu::with('children')->findOrFail($id);
        return $this->success($menu);
    }

    public function update(int $id, array $data): JsonResponse
    {
        $menu = Menu::findOrFail($id);
        $menu->update($data);
        $this->forgetCache();
        return $this->success($menu->load('children'), 'Menu updated successfully');
    }

    public function delete(int $id): JsonResponse
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        $this->forgetCache();
        return $this->success(null, 'Menu deleted successfully');
    }

    public function reorder(array $items): JsonResponse
    {
        foreach ($items as $item) {
            Menu::where('id', $item['id'])->update([
                'order' => $item['order'],
                'parent_id' => $item['parent_id'] ?? null,
            ]);
        }
        $this->forgetCache();
        return $this->success(null, 'Menu order updated successfully');
    }

    private function forgetCache(): void
    {
        Cache::forget('header_menus');
        Cache::forget('footer_menus');
    }
}
