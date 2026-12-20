<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSetting;
use Illuminate\Http\Request;

class PageSettingController extends Controller
{
    public function index()
    {
        $pages     = PageSetting::allPages();
        $settings  = PageSetting::all()->keyBy('page_key');

        return view('admin.page-settings.index', compact('pages', 'settings'));
    }

    public function update(Request $request, string $key)
    {
        $pages = PageSetting::allPages();

        if (!array_key_exists($key, $pages)) {
            abort(404);
        }

        $request->validate([
            'banner_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'banner_title'    => 'nullable|string|max:255',
            'banner_subtitle' => 'nullable|string|max:255',
        ]);

        $setting = PageSetting::firstOrNew(['page_key' => $key]);
        $setting->page_key   = $key;
        $setting->page_label = $pages[$key];

        if ($request->hasFile('banner_image')) {
            // Remove old image
            if ($setting->banner_image) {
                $old = public_path('assets/images/page-banners/' . $setting->banner_image);
                if (file_exists($old)) unlink($old);
            }

            $dir = public_path('assets/images/page-banners');
            if (!file_exists($dir)) mkdir($dir, 0755, true);

            $ext  = $request->file('banner_image')->getClientOriginalExtension();
            $name = time() . '_' . $key . '.' . $ext;
            $request->file('banner_image')->move($dir, $name);
            $setting->banner_image = $name;
        }

        $setting->banner_title    = $request->input('banner_title');
        $setting->banner_subtitle = $request->input('banner_subtitle');
        $setting->save();

        return redirect()->route('admin.page-settings.index')
            ->with('success', 'Page banner settings updated successfully!');
    }

    public function removeBanner(string $key)
    {
        $setting = PageSetting::where('page_key', $key)->first();

        if ($setting && $setting->banner_image) {
            $path = public_path('assets/images/page-banners/' . $setting->banner_image);
            if (file_exists($path)) unlink($path);
            $setting->banner_image = null;
            $setting->save();
        }

        return redirect()->route('admin.page-settings.index')
            ->with('success', 'Banner image removed.');
    }
}
