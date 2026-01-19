<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(SettingService $settingService)
    {
        $settings = [
            'tax_enabled' => $settingService->get('tax_enabled', '1'),
            'tax_rate_percent' => $settingService->get('tax_rate_percent', '10'),
            'points_enabled' => $settingService->get('points_enabled', '1'),
            'points_per_rp' => $settingService->get('points_per_rp', '10000'),
            'store_name' => $settingService->get('store_name', 'Smart RestoPOS'),
            'store_address' => $settingService->get('store_address', ''),
            'store_phone' => $settingService->get('store_phone', ''),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'tax_enabled' => ['nullable', 'boolean'],
            'tax_rate_percent' => ['required', 'numeric', 'min:0'],
            'points_enabled' => ['nullable', 'boolean'],
            'points_per_rp' => ['required', 'integer', 'min:1'],
            'store_name' => ['required', 'string'],
            'store_address' => ['nullable', 'string'],
            'store_phone' => ['nullable', 'string'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved.');
    }
}
