<?php

if (! function_exists('setting')) {
    function setting($key, $default = null)
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (! function_exists('toBanglaNumber')) {
    function toBanglaNumber($value): string
    {
        return strtr((string) $value, [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ]);
    }
}

if (! function_exists('sanitizeRichHtml')) {
    /**
     * Defense-in-depth sanitizer for admin-authored rich HTML rendered via {!! !!}.
     * Strips active script/form/object/meta tags, inline JS event handlers, and javascript:/data: URIs.
     */
    function sanitizeRichHtml(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        // Remove dangerous container tags and their contents
        $html = preg_replace(
            '#<\s*(script|style|object|embed|applet|form|svg|math|template|noscript)\b[^>]*>.*?<\s*/\s*\1\s*>#is',
            '',
            $html
        );
        // Remove standalone dangerous tags
        $html = preg_replace(
            '#<\s*/?\s*(script|style|object|embed|applet|form|input|button|select|textarea|meta|base|link|svg|math|frame|frameset)\b[^>]*>#is',
            '',
            $html
        );

        // Restrict <iframe> to trusted embed hosts only (YouTube / Google Maps / Vimeo)
        $html = preg_replace_callback('#<iframe\b([^>]*)>(.*?)</iframe>#is', function ($m) {
            if (preg_match('#\bsrc\s*=\s*(["\'])(https://(?:www\.)?(?:youtube\.com/embed/|youtube-nocookie\.com/embed/|player\.vimeo\.com/video/|google\.com/maps/embed)[^"\']*)\1#i', $m[1], $srcM)) {
                $safeSrc = htmlspecialchars($srcM[2], ENT_QUOTES, 'UTF-8');
                return '<iframe src="' . $safeSrc . '" width="100%" height="400" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>';
            }
            return '';
        }, $html);

        // Strip inline on* event handler attributes (onclick=, onerror=, onload=, etc.)
        $html = preg_replace('#\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html);

        // Neutralize javascript:, vbscript:, and data: URIs in href/src/xlink:href/action/formaction
        $html = preg_replace_callback(
            '#\b(href|src|xlink:href|action|formaction)\s*=\s*(["\'])(.*?)\2#is',
            function ($m) {
                $attr = strtolower($m[1]);
                $val = html_entity_decode(trim($m[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $compact = preg_replace('/[\x00-\x20]+/', '', strtolower($val));
                if (preg_match('#^(javascript|vbscript|data):#i', $compact)) {
                    return $attr . '="#"';
                }
                return $m[0];
            },
            $html
        );

        // Neutralize CSS expression() or url(javascript:...) inside style attributes
        $html = preg_replace('#expression\s*\(#i', '', $html);
        $html = preg_replace('#url\s*\(\s*["\']?\s*javascript:#i', 'url(#', $html);

        return $html;
    }
}

if (! function_exists('currentLocale')) {
    function currentLocale()
    {
        $locale = app()->getLocale() ?: config('app.locale', 'en');
        return in_array($locale, ['en', 'bn']) ? $locale : 'en';
    }
}

if (! function_exists('localizedSetting')) {
    function localizedSetting(array $all, string $baseKey, $default = null)
    {
        $locale = currentLocale();
        $localeKey = $baseKey . '_' . $locale;
        if (isset($all[$localeKey]) && $all[$localeKey] !== null && $all[$localeKey] !== '') {
            return $all[$localeKey];
        }
        if (isset($all[$baseKey]) && $all[$baseKey] !== null && $all[$baseKey] !== '') {
            return $all[$baseKey];
        }
        return $default;
    }
}

if (! function_exists('getSiteSettings')) {
    function getSiteSettings()
    {
        $all = \App\Models\Setting::allCached();
        // get visitor stats (if Visitor model exists)
        try {
            $visitorStats = \App\Models\Visitor::getStats();
        } catch (\Throwable $e) {
            $visitorStats = ['total_visitors' => 0, 'this_month' => 0, 'today' => 0];
        }
        return [
            'app_name' => localizedSetting($all, 'app_name', 'ড্রিম ভ্যালি স্কুল'),
            'app_name_en' => $all['app_name_en'] ?? 'Dream Valley School',
            'app_name_bn' => $all['app_name_bn'] ?? 'ড্রিম ভ্যালি স্কুল',
            'site_tagline' => localizedSetting($all, 'site_tagline', 'স্বপ্ন ডানা মেলুক জ্ঞানের আলোয়, হৃদয় বিকশিত হয় কুরআনের আলোতে।'),
            'logo_light' => $all['logo_light'] ?? null,
            'logo_dark' => $all['logo_dark'] ?? null,
            'favicon' => $all['favicon'] ?? null,
            'meta_title' => localizedSetting($all, 'meta_title', $all['seo_title'] ?? 'ড্রিম ভ্যালি স্কুল'),
            'meta_description' => localizedSetting($all, 'seo_content', localizedSetting($all, 'meta_description', 'ড্রিম ভ্যালি স্কুল নোয়াখালীর সুবর্ণচরের চরবাটায় অবস্থিত একটি আধুনিক ইসলামিক শিক্ষা প্রতিষ্ঠান।')),
            'meta_keywords' => localizedSetting($all, 'seo_keyword', localizedSetting($all, 'meta_keywords', 'ড্রিম ভ্যালি স্কুল, Dream Valley School, Islamic School Noakhali, Hifzul Quran Academy')),
            'seo_og_image' => $all['seo_og_image'] ?? null,
            'seo_robots' => $all['seo_robots'] ?? 'index, follow',
            'seo_canonical_base' => rtrim((string) ($all['seo_canonical_base'] ?? config('app.url', 'https://dreamvalleyschool.com')), '/'),
            'seo_twitter_handle' => $all['seo_twitter_handle'] ?? '',
            'aeo_geo_enabled' => ($all['aeo_geo_enabled'] ?? '1') != '0',
            'geo_region' => $all['geo_region'] ?? 'BD-B',
            'geo_placename' => $all['geo_placename'] ?? 'Charbata, Subarnachar, Noakhali, Bangladesh',
            'geo_latitude' => $all['geo_latitude'] ?? '22.635709',
            'geo_longitude' => $all['geo_longitude'] ?? '91.122182',
            'llms_txt_enabled' => ($all['llms_txt_enabled'] ?? '1') != '0',
            'llms_txt_summary' => $all['llms_txt_summary'] ?? '',
            'aeo_faqs' => $all['aeo_faqs'] ?? '',
            'default_video' => $all['default_video'] ?? null,
            'school_address' => $all['school_address'] ?? 'চরবাটা, সুবর্ণচর, নোয়াখালী',
            'school_phone' => $all['school_phone'] ?? '01711222111',
            'school_mail' => $all['school_mail'] ?? 'info@dreamvalleyschool.com',
            'school_email' => $all['school_email'] ?? ($all['school_mail'] ?? 'info@dreamvalleyschool.com'),
            'school_eiin' => $all['school_eiin'] ?? '111111',
            'school_founded' => $all['school_founded'] ?? '2025',
            'school_opening_hours' => $all['school_opening_hours'] ?? '',
            'footer_copyright' => localizedSetting($all, 'footer_copyright', '© 2025 Dream Valley School. All rights reserved.'),
            // Complaint Redressal (three officers)
            'complaint_officer_1_name' => $all['complaint_officer_1_name'] ?? ($all['complaint_officer_name'] ?? 'নিস্পত্তি কারী ১'),
            'complaint_officer_1_phone' => $all['complaint_officer_1_phone'] ?? ($all['complaint_phone_1'] ?? '02-18310177'),
            'complaint_officer_2_name' => $all['complaint_officer_2_name'] ?? 'নিস্পত্তি কারী ২',
            'complaint_officer_2_phone' => $all['complaint_officer_2_phone'] ?? ($all['complaint_phone_2'] ?? '02-22440527'),
            'complaint_officer_3_name' => $all['complaint_officer_3_name'] ?? 'নিস্পত্তি কারী ৩',
            'complaint_officer_3_phone' => $all['complaint_officer_3_phone'] ?? ($all['complaint_phone_3'] ?? '02-72762200'),
            'facebook' => $all['facebook'] ?? $all['facebook_link'] ?? '#',
            'instagram' => $all['instagram'] ?? '#',
            'youtube' => $all['youtube'] ?? $all['youtube_link'] ?? '#',
            'linkedin' => $all['linkedin'] ?? $all['linkedin_link'] ?? '#',
            'facebook_link' => $all['facebook_link'] ?? '#',
            'linkedin_link' => $all['linkedin_link'] ?? '#',
            'youtube_link' => $all['youtube_link'] ?? '#',
            // Welcome Section
            'welcome_title' => localizedSetting($all, 'welcome_title', 'Welcome to DVS'),
            'welcome_description' => localizedSetting($all, 'welcome_description', 'Welcome message'),
            'welcome_button_text' => localizedSetting($all, 'welcome_button_text', 'Learn More'),
            'welcome_button_link' => $all['welcome_button_link'] ?? 'about',
            'welcome_image' => $all['welcome_image'] ?? null,
            // Colors
            'secondary_color' => $all['secondary_color'] ?? '#6c7989',
            'success_color' => $all['success_color'] ?? '#5a9a78',
            'accent_color' => $all['accent_color'] ?? '#e09f5f',
            'info_color' => $all['info_color'] ?? '#5cacbc',
            'warning_color' => $all['warning_color'] ?? '#e6c068',
            'danger_color' => $all['danger_color'] ?? '#d16b6b',
            'primary_color' => $all['primary_color'] ?? '#92278F',
            'light_color' => $all['light_color'] ?? '#f4f6f9',
            'dark_color' => $all['dark_color'] ?? '#3D2316',
            'body_color' => $all['body_color'] ?? '#4a4e57',
            'body_bg' => $all['body_bg'] ?? '#ffffff',
            'muted_text' => $all['muted_text'] ?? '#76808f',
            'border_color' => $all['border_color'] ?? '#e4e7ec',
            'card_bg' => $all['card_bg'] ?? '#ffffff',
            'header_bg' => $all['header_bg'] ?? '#f1f5fb',
            'footer_bg' => $all['footer_bg'] ?? '#273142',
            'hover_color' => $all['hover_color'] ?? '#3b5a85',
            'base_color' => $all['base_color'] ?? '#3b82f6',
            // visitor stats available for footer/partials
            'visitors_total' => $visitorStats['total_visitors'] ?? 0,
            'visitors_this_month' => $visitorStats['this_month'] ?? 0,
            'visitors_today' => $visitorStats['today'] ?? 0,
        ];
    }
}

if (! function_exists('isCaptchaEnabled')) {
    /**
     * Check if reCAPTCHA is enabled in settings
     */
    function isCaptchaEnabled()
    {
        $all = \App\Models\Setting::allCached();
        return (bool) ($all['captcha_enabled'] ?? false);
    }
}

if (! function_exists('publicStorageImageUrl')) {
    /**
     * Return a cache-busted public storage asset URL only when the file actually exists on disk,
     * otherwise return the optional fallback URL.
     */
    function publicStorageImageUrl(?string $path, ?string $fallback = null): ?string
    {
        $clean = ltrim(trim((string) $path), '/');
        if ($clean !== '') {
            $disk = \Illuminate\Support\Facades\Storage::disk('public');
            if ($disk->exists($clean)) {
                $version = $disk->lastModified($clean);
                return asset('storage/' . $clean) . '?v=' . $version;
            }
        }

        return $fallback;
    }
}

if (! function_exists('getCaptchaConfig')) {
    /**
     * Get reCAPTCHA configuration from settings
     */
    function getCaptchaConfig()
    {
        $all = \App\Models\Setting::allCached();
        return [
            'enabled' => (bool) ($all['captcha_enabled'] ?? false),
            'site_key' => $all['captcha_site_key'] ?? '',
            'secret_key' => $all['captcha_secret_key'] ?? '',
        ];
    }
}

if (! function_exists('getTurnstileConfig')) {
    /**
     * Get Cloudflare Turnstile configuration from settings
     */
    function getTurnstileConfig(): array
    {
        $all = \App\Models\Setting::allCached();
        $flag = (bool) ($all['turnstile_enabled'] ?? false);
        $siteKey = trim((string) ($all['turnstile_site_key'] ?? ''));
        $secretKey = trim((string) ($all['turnstile_secret_key'] ?? ''));

        return [
            'flag' => $flag,
            'enabled' => $flag && $siteKey !== '' && $secretKey !== '',
            'site_key' => $siteKey,
            'secret_key' => $secretKey,
        ];
    }
}

if (! function_exists('isTurnstileEnabled')) {
    /**
     * True only when Turnstile is enabled AND both Site Key and Secret Key are configured.
     */
    function isTurnstileEnabled(): bool
    {
        return getTurnstileConfig()['enabled'];
    }
}

if (! function_exists('verifyTurnstileToken')) {
    /**
     * Verify a Cloudflare Turnstile response token server-side.
     */
    function verifyTurnstileToken(?string $token, ?string $remoteIp = null): bool
    {
        $cfg = getTurnstileConfig();
        if (! $cfg['enabled']) {
            return true;
        }
        $token = trim((string) $token);
        if ($token === '') {
            return false;
        }

        try {
            $payload = [
                'secret' => $cfg['secret_key'],
                'response' => $token,
            ];
            if (! empty($remoteIp)) {
                $payload['remoteip'] = $remoteIp;
            }
            $response = \Illuminate\Support\Facades\Http::asForm()
                ->timeout(8)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', $payload);

            return $response->successful() && ($response->json('success') === true);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Cloudflare Turnstile verification error: ' . $e->getMessage());
            return false;
        }
    }
}

if (! function_exists('extractVerificationToken')) {
    /**
     * Allow admins to paste either the raw verification token or the full <meta ... content="..."> tag.
     */
    function extractVerificationToken(?string $raw): string
    {
        $val = trim((string) $raw);
        if ($val === '') {
            return '';
        }
        if (preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $val, $m)) {
            return trim($m[1]);
        }
        return trim(strip_tags($val));
    }
}

if (! function_exists('getTrackingConfig')) {
    /**
     * Get validated GA4, GTM, Google Search Console, Bing, Meta Pixel, and Meta CAPI settings.
     */
    function getTrackingConfig(): array
    {
        $all = \App\Models\Setting::allCached();

        $ga4Flag = ($all['ga4_enabled'] ?? '0') == '1';
        $ga4Id = strtoupper(trim((string) ($all['ga4_measurement_id'] ?? '')));
        $ga4Valid = (bool) preg_match('/^G-[A-Z0-9]{4,20}$/', $ga4Id);

        $gtmFlag = ($all['gtm_enabled'] ?? '0') == '1';
        $gtmId = strtoupper(trim((string) ($all['gtm_container_id'] ?? '')));
        $gtmValid = (bool) preg_match('/^GTM-[A-Z0-9]{4,20}$/', $gtmId);

        $pixelFlag = ($all['meta_pixel_enabled'] ?? '0') == '1';
        $pixelId = preg_replace('/\D+/', '', (string) ($all['meta_pixel_id'] ?? ''));
        $pixelValid = strlen($pixelId) >= 5 && strlen($pixelId) <= 25;

        $capiFlag = ($all['meta_capi_enabled'] ?? '0') == '1';
        $capiToken = trim((string) ($all['meta_capi_access_token'] ?? ''));
        $capiTestCode = trim((string) ($all['meta_capi_test_event_code'] ?? ''));
        $capiVersion = trim((string) ($all['meta_capi_api_version'] ?? 'v21.0'));
        if (! preg_match('/^v\d+\.\d+$/', $capiVersion)) {
            $capiVersion = 'v21.0';
        }

        return [
            'gsc_verification_code' => extractVerificationToken($all['gsc_verification_code'] ?? ''),
            'bing_verification_code' => extractVerificationToken($all['bing_verification_code'] ?? ''),
            'ga4_enabled' => $ga4Flag,
            'ga4_measurement_id' => $ga4Id,
            'ga4_active' => $ga4Flag && $ga4Valid,
            'gtm_enabled' => $gtmFlag,
            'gtm_container_id' => $gtmId,
            'gtm_active' => $gtmFlag && $gtmValid,
            'meta_pixel_enabled' => $pixelFlag,
            'meta_pixel_id' => $pixelId,
            'meta_pixel_active' => $pixelFlag && $pixelValid,
            'meta_capi_enabled' => $capiFlag,
            'meta_capi_access_token' => $capiToken,
            'meta_capi_test_event_code' => $capiTestCode,
            'meta_capi_api_version' => $capiVersion,
            'meta_capi_active' => $capiFlag && $pixelValid && $capiToken !== '',
        ];
    }
}

if (! function_exists('getAeoFaqs')) {
    /**
     * Parse AEO FAQ pairs from settings JSON into a clean array of ['q' => ..., 'a' => ...].
     */
    function getAeoFaqs(): array
    {
        $raw = \App\Models\Setting::get('aeo_faqs', '');
        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return [];
        }
        $clean = [];
        foreach ($decoded as $item) {
            if (! is_array($item)) continue;
            $q = trim((string) ($item['q'] ?? $item['question'] ?? ''));
            $a = trim((string) ($item['a'] ?? $item['answer'] ?? ''));
            if ($q !== '' && $a !== '') {
                $clean[] = ['q' => $q, 'a' => $a];
            }
        }
        return $clean;
    }
}
