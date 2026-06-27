<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get();
        return $this->success($settings);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string|max:100',
            'settings.*.value' => 'nullable|string',
        ]);

        $updated = [];
        foreach ($validated['settings'] as $item) {
            $setting = Setting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'] ?? '']
            );
            $updated[] = $setting;
        }

        Cache::forget('site_settings');

        return $this->success($updated, 'Settings updated successfully');
    }

    public function upload(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => 'required|string|in:site_logo,site_favicon',
            'file' => 'required|image|mimes:png,jpg,jpeg,ico,svg|max:2048',
        ]);

        $file = $request->file('file');
        $key = $validated['key'];
        $ext = $file->getClientOriginalExtension();
        $filename = $key . '.' . $ext;
        $path = $file->storeAs('settings', $filename, 'public');

        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => 'storage/' . $path, 'type' => 'image']
        );

        Cache::forget('site_settings');

        return $this->success([
            'key' => $key,
            'value' => $setting->value,
            'url' => asset($setting->value),
        ], ucfirst(str_replace('_', ' ', $key)) . ' uploaded successfully');
    }

    public function deleteImage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => 'required|string|in:site_logo,site_favicon',
        ]);

        $setting = Setting::where('key', $validated['key'])->first();
        if ($setting && $setting->value) {
            $path = str_replace('storage/', '', $setting->value);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $setting->update(['value' => null]);
        }

        Cache::forget('site_settings');

        return $this->success(null, ucfirst(str_replace('_', ' ', $validated['key'])) . ' removed');
    }
}
