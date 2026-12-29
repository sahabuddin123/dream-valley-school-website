<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Services\MetaConversionsApiService;
use Illuminate\Support\Facades\Cache;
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
            'timezone','seo_title','meta_title','meta_title_en','meta_title_bn',
            'seo_content','seo_content_en','seo_content_bn',
            'seo_keyword','seo_keyword_en','seo_keyword_bn',
            'seo_og_image','seo_robots','seo_canonical_base','seo_twitter_handle',
            // AEO & GEO
            'aeo_geo_enabled','geo_region','geo_placename','geo_latitude','geo_longitude',
            'llms_txt_enabled','llms_txt_summary','aeo_faqs',
            // Google Search Console, GA4, GTM, Meta Pixel & Meta CAPI
            'gsc_verification_code','bing_verification_code',
            'ga4_enabled','ga4_measurement_id',
            'gtm_enabled','gtm_container_id',
            'meta_pixel_enabled','meta_pixel_id',
            'meta_capi_enabled','meta_capi_access_token','meta_capi_test_event_code','meta_capi_api_version',
            // School & Contact
            'school_eiin','school_mail','school_address','school_phone','school_maps_iframe','school_opening_hours','school_founded',
            'default_video','facebook','instagram','youtube','linkedin',
            // color keys
            'base_color','primary_color','secondary_color','success_color','accent_color','info_color','warning_color','danger_color','light_color','dark_color','body_color','body_bg','muted_text','border_color','card_bg','header_bg','footer_bg','hover_color',
            'footer_copyright','footer_copyright_en','footer_copyright_bn','home_page_section',
            'logo_light','logo_dark',
            // welcome section settings
            'welcome_title','welcome_title_en','welcome_title_bn',
            'welcome_description','welcome_description_en','welcome_description_bn',
            'welcome_button_text','welcome_button_text_en','welcome_button_text_bn',
            'welcome_button_link','welcome_image',
            // Cloudflare Turnstile & legacy captcha settings
            'turnstile_enabled','turnstile_site_key','turnstile_secret_key',
            'captcha_enabled','captcha_site_key','captcha_secret_key',
            // complaint officers
            'complaint_officer_1_name','complaint_officer_1_phone',
            'complaint_officer_2_name','complaint_officer_2_phone',
            'complaint_officer_3_name','complaint_officer_3_phone',
            // dynamic options
            'options_classes','options_sections','options_categories'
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
            // SEO, AEO & GEO validation
            'seo_og_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'seo_robots' => ['nullable', \Illuminate\Validation\Rule::in(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'seo_canonical_base' => 'nullable|url|max:255',
            'seo_twitter_handle' => 'nullable|string|max:100',
            'aeo_geo_enabled' => 'nullable|in:0,1',
            'geo_region' => 'nullable|string|max:30',
            'geo_placename' => 'nullable|string|max:255',
            'geo_latitude' => 'nullable|numeric|between:-90,90',
            'geo_longitude' => 'nullable|numeric|between:-180,180',
            'llms_txt_enabled' => 'nullable|in:0,1',
            'llms_txt_summary' => 'nullable|string|max:2000',
            'aeo_faq_q' => 'nullable|array',
            'aeo_faq_q.*' => 'nullable|string|max:500',
            'aeo_faq_a' => 'nullable|array',
            'aeo_faq_a.*' => 'nullable|string|max:2000',
            // Analytics, Search Console & Meta Pixel/CAPI validation
            'gsc_verification_code' => 'nullable|string|max:500',
            'bing_verification_code' => 'nullable|string|max:500',
            'ga4_enabled' => 'nullable|in:0,1',
            'ga4_measurement_id' => ['nullable', 'string', 'max:30', 'regex:/^G-[A-Za-z0-9]{4,20}$/'],
            'gtm_enabled' => 'nullable|in:0,1',
            'gtm_container_id' => ['nullable', 'string', 'max:30', 'regex:/^GTM-[A-Za-z0-9]{4,20}$/'],
            'meta_pixel_enabled' => 'nullable|in:0,1',
            'meta_pixel_id' => ['nullable', 'string', 'max:30', 'regex:/^\d{5,25}$/'],
            'meta_capi_enabled' => 'nullable|in:0,1',
            'meta_capi_access_token' => 'nullable|string|max:1000',
            'meta_capi_test_event_code' => 'nullable|string|max:100',
            'meta_capi_api_version' => ['nullable', 'string', 'max:12', 'regex:/^v\d+\.\d+$/'],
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

        if ($request->hasFile('seo_og_image')) {
            $file = $request->file('seo_og_image');
            $old = Setting::get('seo_og_image');
            if ($old && Storage::disk('public')->exists('uploads/settings/' . $old)) {
                Storage::disk('public')->delete('uploads/settings/' . $old);
            }
            $name = 'og_image_' . time() . '.' . strtolower($file->extension() ?: 'jpg');
            $file->storeAs('uploads/settings', $name, 'public');
            Setting::set('seo_og_image', $name);
        }

        // save other settings
        $saveKeys = [
            'app_name','app_name_en','app_name_bn',
            'site_tagline','site_tagline_en','site_tagline_bn',
            'timezone','seo_title','meta_title_en','meta_title_bn','seo_content','seo_content_en','seo_content_bn','seo_keyword','seo_keyword_en','seo_keyword_bn',
            'seo_robots','seo_canonical_base','seo_twitter_handle',
            'aeo_geo_enabled','geo_region','geo_placename','geo_latitude','geo_longitude',
            'llms_txt_enabled','llms_txt_summary',
            'gsc_verification_code','bing_verification_code',
            'ga4_enabled','ga4_measurement_id',
            'gtm_enabled','gtm_container_id',
            'meta_pixel_enabled','meta_pixel_id',
            'meta_capi_enabled','meta_capi_access_token','meta_capi_test_event_code','meta_capi_api_version',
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

        $secretKeys = ['turnstile_secret_key', 'captcha_secret_key', 'meta_capi_access_token'];
        $verificationKeys = ['gsc_verification_code', 'bing_verification_code'];
        foreach ($saveKeys as $k) {
            if (! $request->exists($k)) {
                continue; // keep existing if field was not part of this submission
            }
            $val = $request->input($k);
            // Keep existing secret if left empty on form submit
            if (in_array($k, $secretKeys, true) && trim((string) $val) === '') {
                continue;
            }
            if (is_null($val)) {
                $val = '';
            }
            if (in_array($k, $verificationKeys, true)) {
                $val = extractVerificationToken((string) $val);
            } elseif (in_array($k, ['ga4_measurement_id', 'gtm_container_id'], true)) {
                $val = strtoupper(trim((string) $val));
            } elseif ($k === 'seo_canonical_base') {
                $val = rtrim(trim((string) $val), '/');
            } elseif (is_string($val)) {
                $val = trim($val);
            }
            Setting::set($k, $val);
        }

        // Save AEO FAQs structured rows
        if ($request->has('aeo_faq_submitted')) {
            $qs = $request->input('aeo_faq_q', []);
            $as = $request->input('aeo_faq_a', []);
            $faqs = [];
            foreach ($qs as $idx => $qText) {
                $q = trim((string) $qText);
                $a = trim((string) ($as[$idx] ?? ''));
                if ($q !== '' && $a !== '') {
                    $faqs[] = ['q' => $q, 'a' => $a];
                }
            }
            Setting::set('aeo_faqs', json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        }

        // Clear cached sitemap & llms.txt when settings change
        Cache::forget('seo.sitemap.xml');
        Cache::forget('seo.llms.txt');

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

    /**
     * Send a test server-side event to Meta Conversions API from Admin Settings.
     */
    public function testMetaCapi(Request $request, MetaConversionsApiService $capi)
    {
        $res = $capi->sendEvent(
            'PageView',
            $request,
            ['email' => auth()->user()?->email],
            ['content_name' => 'Admin CAPI Connection Test'],
            'admin_test_' . time(),
            url('/')
        );

        return response()->json($res, ($res['sent'] ?? false) ? 200 : 422);
    }
}
