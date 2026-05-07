<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemManagementController extends Controller
{
    public function index()
    {
        $title = 'System Management';
        $setting = SystemSetting::query()->first();

        if (!$setting) {
            $setting = SystemSetting::create([
                'app_name' => 'E-Postore',
                'store_name' => 'Point of Sales',
                'notification_enabled' => true,
            ]);
        }

        return view('admin/system_management', compact('title', 'setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'store_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'notification_enabled' => 'nullable|in:0,1',
        ]);

        $setting = SystemSetting::query()->first();
        if (!$setting) {
            $setting = new SystemSetting();
        }

        $setting->fill([
            'app_name' => $validated['app_name'],
            'store_name' => $validated['store_name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'notification_enabled' => (bool) ($validated['notification_enabled'] ?? 0),
        ]);
        $setting->save();

        return redirect()
            ->route('system_management')
            ->with('success', 'System setting berhasil diperbarui.');
    }
}
