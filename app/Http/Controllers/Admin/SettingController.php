<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use \App\Traits\FileUploadTrait;

    public function index()
    {
        $settings = Setting::pluck('key_value', 'key_name')->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'site_title' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'site_logo' => 'nullable|image',
            'site_favicon' => 'nullable|image',
            'shipping_fee' => 'required|numeric|min:0',
        ]);

        // Handle Files
        if ($request->hasFile('site_logo')) {
            $oldLogo = Setting::where('key_name', 'site_logo')->first()?->key_value;
            $path = $this->uploadImage($request->file('site_logo'), 'settings', $oldLogo);
            Setting::updateOrCreate(['key_name' => 'site_logo'], ['key_value' => $path]);
        }

        if ($request->hasFile('site_favicon')) {
            $oldFavicon = Setting::where('key_name', 'site_favicon')->first()?->key_value;
            $path = $this->uploadImage($request->file('site_favicon'), 'settings', $oldFavicon);
            Setting::updateOrCreate(['key_name' => 'site_favicon'], ['key_value' => $path]);
        }

        // Handle Text Inputs
        $data = $request->except(['_token', 'site_logo', 'site_favicon']);
        
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key_name' => $key], ['key_value' => $value]);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Cập nhật cấu hình thành công.');
    }
}
