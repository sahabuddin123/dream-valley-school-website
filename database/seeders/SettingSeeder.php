<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // General Settings
        Setting::updateOrCreate(
            ['key' => 'app_name'],
            ['value' => 'Green Future School & College', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'tagline'],
            ['value' => 'যেখানে শিক্ষার উৎকর্ষতা এবং চারিত্রিক বিকাশের মেলবন্ধন ঘটে', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'site_tagline'],
            ['value' => 'Quality Education with Character Building', 'type' => 'string']
        );

        // Meta Tags & SEO
        Setting::updateOrCreate(
            ['key' => 'meta_title'],
            ['value' => 'Green Future School & College - Education Excellence', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'meta_description'],
            ['value' => 'Quality education with character building. Excellence in academics and holistic development.', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'meta_keywords'],
            ['value' => 'school,college,education,green future', 'type' => 'string']
        );

        // Branding - Logos & Favicon
        Setting::updateOrCreate(
            ['key' => 'logo_light'],
            ['value' => null, 'type' => 'file']
        );

        Setting::updateOrCreate(
            ['key' => 'logo_dark'],
            ['value' => null, 'type' => 'file']
        );

        Setting::updateOrCreate(
            ['key' => 'favicon'],
            ['value' => null, 'type' => 'file']
        );

        // Contact Information
        Setting::updateOrCreate(
            ['key' => 'school_address'],
            ['value' => 'চর জুবলি, সুবর্ণচর, নোয়াখালী', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'school_phone'],
            ['value' => '01711222111', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'school_mail'],
            ['value' => 'gfsc.edu@gmail.com', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'school_email'],
            ['value' => 'gfsc.edu@gmail.com', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'school_eiin'],
            ['value' => '111111', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'school_founded'],
            ['value' => '2025', 'type' => 'string']
        );

        // Social Media Links
        Setting::updateOrCreate(
            ['key' => 'facebook_link'],
            ['value' => '#', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'linkedin_link'],
            ['value' => '#', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'youtube_link'],
            ['value' => '#', 'type' => 'string']
        );

        // Footer
        Setting::updateOrCreate(
            ['key' => 'footer_copyright'],
            ['value' => '© 2025 Green Future School & College. All rights reserved.', 'type' => 'string']
        );

        // ===== COLOR SETTINGS =====
        // Primary Colors
        Setting::updateOrCreate(
            ['key' => 'primary_color'],
            ['value' => '#92278F', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'base_color'],
            ['value' => '#3b82f6', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'secondary_color'],
            ['value' => '#6c7989', 'type' => 'color']
        );

        // Semantic Colors
        Setting::updateOrCreate(
            ['key' => 'success_color'],
            ['value' => '#5a9a78', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'info_color'],
            ['value' => '#5cacbc', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'warning_color'],
            ['value' => '#e6c068', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'danger_color'],
            ['value' => '#d16b6b', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'accent_color'],
            ['value' => '#e09f5f', 'type' => 'color']
        );

        // Light & Dark
        Setting::updateOrCreate(
            ['key' => 'light_color'],
            ['value' => '#f4f6f9', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'dark_color'],
            ['value' => '#3D2316', 'type' => 'color']
        );

        // Text & Background
        Setting::updateOrCreate(
            ['key' => 'body_color'],
            ['value' => '#4a4e57', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'body_bg'],
            ['value' => '#ffffff', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'muted_text'],
            ['value' => '#76808f', 'type' => 'color']
        );

        // UI Elements
        Setting::updateOrCreate(
            ['key' => 'border_color'],
            ['value' => '#e4e7ec', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'card_bg'],
            ['value' => '#ffffff', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'header_bg'],
            ['value' => '#f1f5fb', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'footer_bg'],
            ['value' => '#273142', 'type' => 'color']
        );

        Setting::updateOrCreate(
            ['key' => 'hover_color'],
            ['value' => '#3b5a85', 'type' => 'color']
        );

        // Welcome Section
        Setting::updateOrCreate(
            ['key' => 'welcome_title'],
            ['value' => 'Welcome to GFSC', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'welcome_description'],
            ['value' => 'Green Future School and College was established in 2025 at Char Jubli, Subarnachar, Noakhali, with a vision to create a new generation of environmentally conscious and future-ready learners. Our institution is dedicated to providing quality education that blends modern technology with moral and environmental awareness. We focus on nurturing creativity, innovation, and leadership among students through interactive learning, practical experience, and community engagement. At Green Future School and College, we believe in empowering young minds to build a sustainable and prosperous tomorrow for themselves, their community, and the planet. 🌿📚', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'welcome_button_text'],
            ['value' => 'আমাদের সম্পর্কে আরও জানুন', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'welcome_button_link'],
            ['value' => 'about', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'welcome_image'],
            ['value' => null, 'type' => 'file']
        );

        // Complaint Redressal Settings (three officers)
        Setting::updateOrCreate(
            ['key' => 'complaint_officer_1_name'],
            ['value' => 'নিস্পত্তি কারী ১', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'complaint_officer_1_phone'],
            ['value' => '02-18310177', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'complaint_officer_2_name'],
            ['value' => 'নিস্পত্তি কারী ২', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'complaint_officer_2_phone'],
            ['value' => '02-22440527', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'complaint_officer_3_name'],
            ['value' => 'নিস্পত্তি কারী ৩', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'complaint_officer_3_phone'],
            ['value' => '02-72762200', 'type' => 'string']
        );

        // reCAPTCHA Settings
        Setting::updateOrCreate(
            ['key' => 'captcha_enabled'],
            ['value' => '0', 'type' => 'boolean']
        );

        Setting::updateOrCreate(
            ['key' => 'captcha_site_key'],
            ['value' => '', 'type' => 'string']
        );

        Setting::updateOrCreate(
            ['key' => 'captcha_secret_key'],
            ['value' => '', 'type' => 'string']
        );
    }
}
