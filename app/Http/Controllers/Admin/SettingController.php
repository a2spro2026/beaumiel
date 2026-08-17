<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const KEYS = [
        'site_name', 'logo_path', 'phone', 'email', 'address',
        'facebook', 'instagram', 'whatsapp',
    ];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::query()->whereIn('key', self::KEYS)->pluck('value', 'key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'facebook' => ['nullable', 'url', 'max:500'],
            'instagram' => ['nullable', 'url', 'max:500'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $request->file('logo')->store('settings', 'public');
        }
        unset($validated['logo']);

        foreach ($validated as $key => $value) {
            if (in_array($key, self::KEYS, true)) {
                Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        return back()->with('success', 'Les paramètres ont été mis à jour.');
    }
}
