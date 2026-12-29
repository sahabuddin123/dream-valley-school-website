<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $defaultFaqs = [
            [
                'q' => 'Where is Dream Valley School located?',
                'a' => 'Dream Valley School is located at Charbata, Subarnachar, Noakhali, Bangladesh.',
            ],
            [
                'q' => 'What academic programs does Dream Valley School offer?',
                'a' => 'Dream Valley School offers modern general education combined with Islamic values, Quran learning, and a dedicated Hifzul Quran program.',
            ],
            [
                'q' => 'How can parents apply for admission at Dream Valley School?',
                'a' => 'Parents can submit an online admission application at https://dreamvalleyschool.com/admission and track their application status using the 6-digit reference number.',
            ],
            [
                'q' => 'ড্রিম ভ্যালি স্কুল কোথায় অবস্থিত এবং কীভাবে যোগাযোগ করা যাবে?',
                'a' => 'ড্রিম ভ্যালি স্কুল নোয়াখালীর সুবর্ণচরের চরবাটায় অবস্থিত। যোগাযোগের জন্য ফোন +880 1845 746454 অথবা info@dreamvalleyschool.com এ ইমেইল করা যাবে।',
            ],
        ];

        $defaults = [
            // Technical SEO & Social
            'seo_og_image' => '',
            'seo_robots' => 'index, follow',
            'seo_canonical_base' => 'https://dreamvalleyschool.com',
            'seo_twitter_handle' => '',

            // AEO & GEO (AI Search & Local Geo)
            'aeo_geo_enabled' => '1',
            'geo_region' => 'BD-B',
            'geo_placename' => 'Charbata, Subarnachar, Noakhali, Bangladesh',
            'geo_latitude' => '22.635709',
            'geo_longitude' => '91.122182',
            'llms_txt_enabled' => '1',
            'llms_txt_summary' => 'Dream Valley School (ড্রিম ভ্যালি স্কুল) is a modern Islamic educational institution in Charbata, Subarnachar, Noakhali, Bangladesh, combining academic excellence, character development, and Hifzul Quran education.',
            'aeo_faqs' => json_encode($defaultFaqs, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),

            // Google Search Console & Webmaster Verification
            'gsc_verification_code' => '',
            'bing_verification_code' => '',

            // Google Analytics 4 (GA4)
            'ga4_enabled' => '0',
            'ga4_measurement_id' => '',

            // Google Tag Manager (GTM)
            'gtm_enabled' => '0',
            'gtm_container_id' => '',

            // Meta Pixel & Meta Conversions API (CAPI)
            'meta_pixel_enabled' => '0',
            'meta_pixel_id' => '',
            'meta_capi_enabled' => '0',
            'meta_capi_access_token' => '',
            'meta_capi_test_event_code' => '',
            'meta_capi_api_version' => 'v21.0',
        ];

        foreach ($defaults as $key => $value) {
            if (! DB::table('settings')->where('key', $key)->exists()) {
                DB::table('settings')->insert([
                    'key' => $key,
                    'value' => $value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Clean up stale legacy template defaults in DB (only if still matching old Green Future values)
        DB::table('settings')
            ->where('key', 'meta_title')
            ->where('value', 'LIKE', '%Green Future%')
            ->update([
                'value' => 'Dream Valley School | Islamic School & Hifzul Quran Academy in Noakhali',
                'updated_at' => $now,
            ]);

        DB::table('settings')
            ->where('key', 'meta_keywords')
            ->where('value', 'LIKE', '%green future%')
            ->update([
                'value' => 'Dream Valley School, ড্রিম ভ্যালি স্কুল, Islamic School Noakhali, Hifzul Quran Academy, Subarnachar, Charbata',
                'updated_at' => $now,
            ]);

        DB::table('settings')
            ->where('key', 'meta_description')
            ->where('value', 'Quality education with character building. Excellence in academics and holistic development.')
            ->update([
                'value' => 'Dream Valley School (ড্রিম ভ্যালি স্কুল) is a modern Islamic educational institution in Charbata, Subarnachar, Noakhali, Bangladesh offering general academics and Hifzul Quran education.',
                'updated_at' => $now,
            ]);

        DB::table('settings')
            ->where('key', 'school_email')
            ->where('value', 'gfsc.edu@gmail.com')
            ->update([
                'value' => 'info@dreamvalleyschool.com',
                'updated_at' => $now,
            ]);
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', [
            'seo_og_image', 'seo_robots', 'seo_canonical_base', 'seo_twitter_handle',
            'aeo_geo_enabled', 'geo_region', 'geo_placename', 'geo_latitude', 'geo_longitude',
            'llms_txt_enabled', 'llms_txt_summary', 'aeo_faqs',
            'gsc_verification_code', 'bing_verification_code',
            'ga4_enabled', 'ga4_measurement_id',
            'gtm_enabled', 'gtm_container_id',
            'meta_pixel_enabled', 'meta_pixel_id',
            'meta_capi_enabled', 'meta_capi_access_token', 'meta_capi_test_event_code', 'meta_capi_api_version',
        ])->delete();
    }
};
