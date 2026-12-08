<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class AppearanceController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLog
    ) {}

    public function index()
    {
        $settings = [
            'site_title' => Setting::get('site_title', Setting::get('site_name', 'Lolucloud Technologies')),
            'site_tagline' => Setting::get('site_tagline', 'Enterprise Software, Cybersecurity & Cloud Infrastructure'),
            'site_logo' => Setting::get('site_logo', ''),
            'site_favicon' => Setting::get('site_favicon', ''),
            'admin_brand_name' => Setting::get('admin_brand_name', 'LOLUCLOUD'),
            'admin_brand_subtitle' => Setting::get('admin_brand_subtitle', 'ADMIN CONSOLE'),
            'footer_copyright' => Setting::get('footer_copyright', '© ' . date('Y') . ' Lolucloud Technologies. All rights reserved.'),
            'social_facebook' => Setting::get('social_facebook', 'https://facebook.com/lolucloud'),
            'social_instagram' => Setting::get('social_instagram', 'https://instagram.com/lolucloud'),
            'social_youtube' => Setting::get('social_youtube', 'https://youtube.com/@lolucloud'),
            // Dynamic Theme Colors
            'theme_primary' => Setting::get('theme_primary', '#f97316'),
            'theme_secondary' => Setting::get('theme_secondary', '#ea580c'),
            'theme_dark' => Setting::get('theme_dark', '#9a3412'),
            'theme_soft' => Setting::get('theme_soft', '#fff7ed'),
            'theme_bg' => Setting::get('theme_bg', '#ffffff'),
            'theme_footer_bg' => Setting::get('theme_footer_bg', '#1c1917'),
        ];

        return view('admin.appearance.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_title' => ['required', 'string', 'max:255'],
            'site_tagline' => ['nullable', 'string', 'max:500'],
            'admin_brand_name' => ['nullable', 'string', 'max:100'],
            'admin_brand_subtitle' => ['nullable', 'string', 'max:100'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],
            'site_logo_url' => ['nullable', 'string', 'max:500'],
            'site_favicon_url' => ['nullable', 'string', 'max:500'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'social_youtube' => ['nullable', 'string', 'max:255'],
            'logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:3072'],
            'favicon_file' => ['nullable', 'mimes:ico,png,svg,jpg,jpeg', 'max:1024'],
            'theme_primary' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_secondary' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_dark' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_soft' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_bg' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_footer_bg' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $brandingDir = public_path('uploads/branding');
        if (!file_exists($brandingDir)) {
            mkdir($brandingDir, 0755, true);
        }

        // 1. Text & Titles
        Setting::set('site_title', $request->input('site_title'), 'appearance');
        Setting::set('site_name', $request->input('site_title'), 'general'); // keep sync
        Setting::set('site_tagline', $request->input('site_tagline'), 'appearance');
        Setting::set('admin_brand_name', $request->input('admin_brand_name', 'LOLUCLOUD'), 'appearance');
        Setting::set('admin_brand_subtitle', $request->input('admin_brand_subtitle', 'ADMIN CONSOLE'), 'appearance');
        Setting::set('footer_copyright', $request->input('footer_copyright'), 'appearance');
        Setting::set('social_facebook', $request->input('social_facebook', 'https://facebook.com/lolucloud'), 'appearance');
        Setting::set('social_instagram', $request->input('social_instagram', 'https://instagram.com/lolucloud'), 'appearance');
        Setting::set('social_youtube', $request->input('social_youtube', 'https://youtube.com/@lolucloud'), 'appearance');

        // 1b. Dynamic Theme Colors
        if ($request->filled('theme_primary')) Setting::set('theme_primary', $request->input('theme_primary'), 'appearance');
        if ($request->filled('theme_secondary')) Setting::set('theme_secondary', $request->input('theme_secondary'), 'appearance');
        if ($request->filled('theme_dark')) Setting::set('theme_dark', $request->input('theme_dark'), 'appearance');
        if ($request->filled('theme_soft')) Setting::set('theme_soft', $request->input('theme_soft'), 'appearance');
        if ($request->filled('theme_bg')) Setting::set('theme_bg', $request->input('theme_bg'), 'appearance');
        if ($request->filled('theme_footer_bg')) Setting::set('theme_footer_bg', $request->input('theme_footer_bg'), 'appearance');

        // 2. Logo Handling
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($brandingDir, $filename);
            Setting::set('site_logo', '/uploads/branding/' . $filename, 'appearance');
        } elseif ($request->filled('site_logo_url')) {
            Setting::set('site_logo', $request->input('site_logo_url'), 'appearance');
        } elseif ($request->boolean('remove_logo')) {
            Setting::set('site_logo', '', 'appearance');
        }

        // 3. Favicon Handling
        if ($request->hasFile('favicon_file')) {
            $file = $request->file('favicon_file');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($brandingDir, $filename);
            Setting::set('site_favicon', '/uploads/branding/' . $filename, 'appearance');
        } elseif ($request->filled('site_favicon_url')) {
            Setting::set('site_favicon', $request->input('site_favicon_url'), 'appearance');
        } elseif ($request->boolean('remove_favicon')) {
            Setting::set('site_favicon', '', 'appearance');
        }

        $this->auditLog->log('update', 'settings', 'Updated website appearance: Logo, Favicon, Title, and Branding', Setting::class);

        return redirect()->back()->with('success', 'Website appearance and branding updated successfully!');
    }
}
