<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected array $keys = [
        'site_name', 'hero_title', 'hero_subtitle', 'discount_percent',
        'phone', 'whatsapp_number', 'email', 'address', 'website',
        'facebook_url', 'linkedin_url', 'instagram_url',
    ];

    public function edit()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($this->keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        return back()->with('success', 'Paramètres du site mis à jour.');
    }
}