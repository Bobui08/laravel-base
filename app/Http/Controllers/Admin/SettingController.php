<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display settings page.
     */
    public function index(): View
    {
        $settings = Setting::all()->groupBy('group');
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $settings = $request->except('_token', '_method');

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value, $request->input('group', 'general'));
        }

        // Clear settings cache
        Cache::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Cài đặt đã được cập nhật thành công.');
    }

    /**
     * Update general settings.
     */
    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'site_logo' => ['nullable', 'string', 'max:255'],
            'site_favicon' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_address' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value, 'general');
        }

        Cache::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Cài đặt chung đã được cập nhật thành công.');
    }

    /**
     * Update SEO settings.
     */
    public function updateSeo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'seo_keywords' => ['nullable', 'string', 'max:500'],
            'google_analytics' => ['nullable', 'string', 'max:50'],
            'facebook_pixel' => ['nullable', 'string', 'max:50'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value, 'seo');
        }

        Cache::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Cài đặt SEO đã được cập nhật thành công.');
    }

    /**
     * Update social settings.
     */
    public function updateSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value, 'social');
        }

        Cache::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Cài đặt mạng xã hội đã được cập nhật thành công.');
    }
}
