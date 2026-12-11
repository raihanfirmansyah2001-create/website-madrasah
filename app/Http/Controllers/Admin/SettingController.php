<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::getAllCached();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_tagline' => ['required', 'string', 'max:200'],
            'school_motto' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'address_short' => ['required', 'string', 'max:200'],
            'address_full' => ['required', 'string', 'max:500'],
            'service_hours' => ['nullable', 'string', 'max:150'],
            'ppdb_hours' => ['nullable', 'string', 'max:255'],
            'maps_embed_url' => ['nullable', 'url', 'max:1000'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'hero_badge' => ['nullable', 'string', 'max:180'],
            'hero_title' => ['nullable', 'string', 'max:220'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'school_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($request->hasFile('school_logo')) {
            $logoPath = MediaService::storePublicFile($request->file('school_logo'), 'settings', 'Logo Madrasah');
            SiteSetting::setValue('school_logo', $logoPath, 'identity', 'Logo Madrasah', 'image');
        }

        if ($request->hasFile('hero_image')) {
            $heroPath = MediaService::storePublicFile($request->file('hero_image'), 'settings', 'Foto Hero Beranda');
            SiteSetting::setValue('hero_image', $heroPath, 'hero', 'Foto Hero Utama', 'image');
        }

        $groupMap = [
            'school_name' => 'identity',
            'school_tagline' => 'identity',
            'school_motto' => 'identity',
            'email' => 'contact',
            'phone' => 'contact',
            'whatsapp' => 'contact',
            'address_short' => 'contact',
            'address_full' => 'contact',
            'service_hours' => 'contact',
            'ppdb_hours' => 'contact',
            'maps_embed_url' => 'contact',
            'instagram_url' => 'social',
            'youtube_url' => 'social',
            'facebook_url' => 'social',
            'hero_badge' => 'hero',
            'hero_title' => 'hero',
            'hero_subtitle' => 'hero',
            'meta_description' => 'seo',
        ];

        foreach ($groupMap as $key => $group) {
            if (array_key_exists($key, $data)) {
                SiteSetting::setValue($key, $data[$key] ?? '', $group);
            }
        }

        ActivityLogger::log('settings.update', 'Memperbarui pengaturan identitas dan konfigurasi website');

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
