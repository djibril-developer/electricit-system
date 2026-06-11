<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $defaults = [
            'price_per_unit' => 150,
            'tier_1_limit' => 100,
            'tier_1_rate' => 100,
            'tier_2_rate' => 150,
            'tier_3_rate' => 200,
            'penalty_percentage' => 5,
            'due_days' => 30,
        ];

        $settingsFile = storage_path('app/settings.json');
        if (file_exists($settingsFile)) {
            $data = json_decode(file_get_contents($settingsFile), true);
            if (is_array($data)) {
                $settings = array_merge($defaults, $data);
            } else {
                $settings = $defaults;
            }
        } else {
            $settings = $defaults;
        }

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'price_per_unit' => 'required|numeric|min:0',
            'tier_1_limit' => 'required|numeric|min:0',
            'tier_1_rate' => 'required|numeric|min:0',
            'tier_2_rate' => 'required|numeric|min:0',
            'tier_3_rate' => 'required|numeric|min:0',
            'penalty_percentage' => 'required|numeric|min:0|max:100',
            'due_days' => 'required|integer|min:1|max:365',
        ]);

        // Store settings in database or config cache
        $settingsFile = storage_path('app/settings.json');
        file_put_contents($settingsFile, json_encode($validated));

        AuditLog::log('settings_update', 'Updated system billing settings');

        return redirect()->route('settings.index')
            ->with('success', 'Billing settings updated successfully.');
    }
}
