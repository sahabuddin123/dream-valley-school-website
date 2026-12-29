<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:superadmin,admin']);
    }

    public function edit()
    {
        $keys = [
            'app_name','app_name_en','app_name_bn',
            'site_tagline','site_tagline_en','site_tagline_bn',
            'timezone','meta_title','meta_title_en','meta_title_bn','seo_content','seo_content_en','seo_content_bn','seo_keyword','seo_keyword_en','seo_keyword_bn',
            'school_eiin','school_mail','school_address','school_phone','school_maps_iframe','school_opening_hours','school_founded',
            'default_video','facebook','instagram','youtube','linkedin',
            // color keys
            'base_color','primary_color','secondary_color','success_color','accent_color','info_color','warning_color','danger_color','light_color','dark_color','body_color','body_bg','muted_text','border_color','card_bg','header_bg','footer_bg','hover_color',
            'footer_copyright','home_page_section',
            'logo_light','logo_dark',
            // welcome section settings
            'welcome_title','welcome_description','welcome_button_text','welcome_button_link','welcome_image',
            // Cloudflare Turnstile & legacy captcha settings
            'turnstile_enabled','turnstile_site_key','turnstile_secret_key',
            'captcha_enabled','captcha_site_key','captcha_secret_key',
            // complaint officers
            'complaint_officer_1_name','complaint_officer_1_phone',
            'complaint_officer_2_name','complaint_officer_2_phone',
            'complaint_officer_3_name','complaint_officer_3_phone'
        ];

        $settings = [];
        foreach ($keys as $k) {
            $settings[$k] = Setting::get($k);
        }

        // pass all settings to view
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [
            'app_name' => 'nullable|string|max:255',
            'app_name_en' => 'nullable|string|max:255',
            'app_name_bn' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_tagline_en' => 'nullable|string|max:255',
            'site_tagline_bn' => 'nullable|string|max:255',
            'timezone' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'meta_title_en' => 'nullable|string|max:255',
            'meta_title_bn' => 'nullable|string|max:255',
            'seo_content' => 'nullable|string',
            'seo_content_en' => 'nullable|string',
            'seo_content_bn' => 'nullable|string',
            'seo_keyword' => 'nullable|string|max:500',
            'seo_keyword_en' => 'nullable|string|max:500',
            'seo_keyword_bn' => 'nullable|string|max:500',
            'school_eiin' => 'nullable|string|max:100',
            'school_mail' => 'nullable|email|max:255',
            'school_address' => 'nullable|string',
            'school_phone' => 'nullable|string|max:50',
            'school_founded' => 'nullable|numeric|min:1900|max:2100',
            'school_maps_iframe' => 'nullable|string',
            'school_opening_hours' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'base_color' => 'nullable|string|max:20',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'success_color' => 'nullable|string|max:20',
            'accent_color' => 'nullable|string|max:20',
            'info_color' => 'nullable|string|max:20',
            'warning_color' => 'nullable|string|max:20',
            'danger_color' => 'nullable|string|max:20',
            'light_color' => 'nullable|string|max:20',
            'dark_color' => 'nullable|string|max:20',
            'body_color' => 'nullable|string|max:20',
            'body_bg' => 'nullable|string|max:20',
            'muted_text' => 'nullable|string|max:20',
            'border_color' => 'nullable|string|max:20',
            'card_bg' => 'nullable|string|max:20',
            'header_bg' => 'nullable|string|max:20',
            'footer_bg' => 'nullable|string|max:20',
            'hover_color' => 'nullable|string|max:20',
            'footer_copyright' => 'nullable|string',
            'home_page_section' => 'nullable|string',
            'default_video' => 'nullable|file|mimes:mp4,avi,mov|max:200000',
            'logo_light' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'logo_dark' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            // welcome section validation
            'welcome_title' => 'nullable|string|max:255',
            'welcome_description' => 'nullable|string',
            'welcome_button_text' => 'nullable|string|max:255',
            'welcome_button_link' => 'nullable|string|max:100',
            'welcome_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'turnstile_enabled' => 'nullable|in:0,1',
            'turnstile_site_key' => 'nullable|string|max:500',
            'turnstile_secret_key' => 'nullable|string|max:500',
            'captcha_enabled' => 'nullable|in:0,1',
            'captcha_site_key' => 'nullable|string|max:500',
            'captcha_secret_key' => 'nullable|string|max:500',
            // complaint officers validation
            'complaint_officer_1_name' => 'nullable|string|max:255',
            'complaint_officer_1_phone' => 'nullable|string|max:100',
            'complaint_officer_2_name' => 'nullable|string|max:255',
            'complaint_officer_2_phone' => 'nullable|string|max:100',
            'complaint_officer_3_name' => 'nullable|string|max:255',
            'complaint_officer_3_phone' => 'nullable|string|max:100',
        ];

        $data = $request->validate($rules);

        // handle file uploads
        if ($request->hasFile('logo_light')) {
            $file = $request->file('logo_light');
            // delete previous
            $old = Setting::get('logo_light');
            if ($old && Storage::disk('public')->exists('uploads/settings/' . $old)) {
                Storage::disk('public')->delete('uploads/settings/' . $old);
            }
            $name = 'logo_light_' . time() . '.' . strtolower($file->extension() ?: 'png');
            $file->storeAs('uploads/settings', $name, 'public');
            Setting::set('logo_light', $name);
        }

        if ($request->hasFile('logo_dark')) {
            $file = $request->file('logo_dark');
            $old = Setting::get('logo_dark');
            if ($old && Storage::disk('public')->exists('uploads/settings/' . $old)) {
                Storage::disk('public')->delete('uploads/settings/' . $old);
            }
            $name = 'logo_dark_' . time() . '.' . strtolower($file->extension() ?: 'png');
            $file->storeAs('uploads/settings', $name, 'public');
            Setting::set('logo_dark', $name);
        }

        if ($request->hasFile('default_video')) {
            $file = $request->file('default_video');
            $old = Setting::get('default_video');
            if ($old && Storage::disk('public')->exists('uploads/settings/' . $old)) {
                Storage::disk('public')->delete('uploads/settings/' . $old);
            }
            $name = 'default_video_' . time() . '.' . strtolower($file->extension() ?: 'mp4');
            $file->storeAs('uploads/settings', $name, 'public');
            Setting::set('default_video', $name);
        }

        if ($request->hasFile('welcome_image')) {
            $file = $request->file('welcome_image');
            $old = Setting::get('welcome_image');
            if ($old && Storage::disk('public')->exists('uploads/settings/' . $old)) {
                Storage::disk('public')->delete('uploads/settings/' . $old);
            }
            $name = 'welcome_image_' . time() . '.' . strtolower($file->extension() ?: 'jpg');
            $file->storeAs('uploads/settings', $name, 'public');
            Setting::set('welcome_image', $name);
        }

        // save other settings
        $saveKeys = [
            'app_name','app_name_en','app_name_bn',
            'site_tagline','site_tagline_en','site_tagline_bn',
            'timezone','seo_title','meta_title_en','meta_title_bn','seo_content','seo_content_en','seo_content_bn','seo_keyword','seo_keyword_en','seo_keyword_bn',
            'school_eiin','school_mail','school_address','school_phone','school_founded','school_maps_iframe','school_opening_hours',
            'facebook','instagram','youtube','linkedin',
            // colors
            'base_color','primary_color','secondary_color','success_color','accent_color','info_color','warning_color','danger_color','light_color','dark_color','body_color','body_bg','muted_text','border_color','card_bg','header_bg','footer_bg','hover_color',
            'footer_copyright','footer_copyright_en','footer_copyright_bn','home_page_section',
            // welcome section
            'welcome_title','welcome_title_en','welcome_title_bn','welcome_description','welcome_description_en','welcome_description_bn','welcome_button_text','welcome_button_text_en','welcome_button_text_bn','welcome_button_link',
            // complaint officers
            'complaint_officer_1_name','complaint_officer_1_phone',
            'complaint_officer_2_name','complaint_officer_2_phone',
            'complaint_officer_3_name','complaint_officer_3_phone',
            // Cloudflare Turnstile & legacy captcha settings
            'turnstile_enabled','turnstile_site_key','turnstile_secret_key',
            'captcha_enabled','captcha_site_key','captcha_secret_key'
        ];

        $secretKeys = ['turnstile_secret_key', 'captcha_secret_key'];
        foreach ($saveKeys as $k) {
            $val = $request->input($k, null);
            if (is_null($val)) continue; // keep existing if not provided
            // Keep existing secret if left empty on form submit
            if (in_array($k, $secretKeys, true) && trim((string) $val) === '') {
                continue;
            }
            Setting::set($k, is_string($val) ? trim($val) : $val);
        }

        // dynamic option lists: classes, sections, categories - accept newline separated values
        $options = [
            'options_classes' => $request->input('options_classes'),
            'options_sections' => $request->input('options_sections'),
            'options_categories' => $request->input('options_categories'),
        ];

        foreach ($options as $key => $text) {
            if (is_null($text)) continue;
            $lines = array_map('trim', preg_split('/\r?\n/', $text));
            $lines = array_values(array_filter($lines, function ($v) { return $v !== ''; }));
            Setting::set($key, json_encode($lines));
        }

        return redirect()->back()->with('success', 'Settings updated.');
    }
}
