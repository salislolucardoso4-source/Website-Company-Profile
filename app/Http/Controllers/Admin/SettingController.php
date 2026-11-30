<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index()
    {
        $settings = $this->settingService->getAllGrouped();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $group = $request->input('group', 'general');
        $inputs = $request->input('settings', []);

        foreach ($inputs as $key => $val) {
            $this->settingService->set($key, $val, $group);
        }

        return redirect()->back()->with('success', "Settings for '" . ucfirst($group) . "' updated successfully.");
    }
}
