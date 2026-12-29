@extends('admin.layouts.vali')

@section('title', 'Application Settings')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Application Settings</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card mb-3">
            <div class="card-header">General</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">App Name</label>
                        <input name="app_name" class="form-control" value="{{ old('app_name', $settings['app_name'] ?? config('app.name')) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">App Name (English)</label>
                        <input name="app_name_en" class="form-control" value="{{ old('app_name_en', $settings['app_name_en'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">App Name (Bangla)</label>
                        <input name="app_name_bn" class="form-control" value="{{ old('app_name_bn', $settings['app_name_bn'] ?? '') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Site Tagline</label>
                        <input name="site_tagline" class="form-control" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Site Tagline (English)</label>
                        <input name="site_tagline_en" class="form-control" value="{{ old('site_tagline_en', $settings['site_tagline_en'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Site Tagline (Bangla)</label>
                        <input name="site_tagline_bn" class="form-control" value="{{ old('site_tagline_bn', $settings['site_tagline_bn'] ?? '') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Timezone</label>
                        <select name="timezone" class="form-control">
                            @php $tz = old('timezone', $settings['timezone'] ?? config('app.timezone'));
                            $zones = DateTimeZone::listIdentifiers(); @endphp
                            @foreach($zones as $zone)
                                <option value="{{ $zone }}" {{ $tz === $zone ? 'selected' : '' }}>{{ $zone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Base Color</label>
                        <input type="color" name="base_color" class="form-control form-control-color" value="{{ old('base_color', $settings['base_color'] ?? '#1a5490') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Primary Color</label>
                        <input type="color" name="primary_color" class="form-control form-control-color" value="{{ old('primary_color', $settings['primary_color'] ?? '#007bff') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Branding</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Light Logo (header)</label>
                        @if(!empty($settings['logo_light']))
                            <div class="mb-2"><img src="{{ Storage::url('uploads/settings/' . $settings['logo_light']) }}" style="max-height:80px;"></div>
                        @endif
                        <input type="file" name="logo_light" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dark Logo (footer)</label>
                        @if(!empty($settings['logo_dark']))
                            <div class="mb-2"><img src="{{ Storage::url('uploads/settings/' . $settings['logo_dark']) }}" style="max-height:80px;"></div>
                        @endif
                        <input type="file" name="logo_dark" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Default Video (upload)</label>
                        @if(!empty($settings['default_video']))
                            <div class="mb-2"><small>Current file: {{ $settings['default_video'] }}</small></div>
                        @endif
                        <input type="file" name="default_video" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Home Page Section (JSON / HTML)</label>
                        <textarea name="home_page_section" class="form-control" rows="4">{{ old('home_page_section', $settings['home_page_section'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Colors</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Primary Color</label>
                        <input type="color" name="primary_color" class="form-control form-control-color" value="{{ old('primary_color', $settings['primary_color'] ?? '#92278F') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Base Color</label>
                        <input type="color" name="base_color" class="form-control form-control-color" value="{{ old('base_color', $settings['base_color'] ?? '#3b82f6') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Secondary Color</label>
                        <input type="color" name="secondary_color" class="form-control form-control-color" value="{{ old('secondary_color', $settings['secondary_color'] ?? '#6c7989') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Success Color</label>
                        <input type="color" name="success_color" class="form-control form-control-color" value="{{ old('success_color', $settings['success_color'] ?? '#5a9a78') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Accent Color</label>
                        <input type="color" name="accent_color" class="form-control form-control-color" value="{{ old('accent_color', $settings['accent_color'] ?? '#e09f5f') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Info Color</label>
                        <input type="color" name="info_color" class="form-control form-control-color" value="{{ old('info_color', $settings['info_color'] ?? '#5cacbc') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Warning Color</label>
                        <input type="color" name="warning_color" class="form-control form-control-color" value="{{ old('warning_color', $settings['warning_color'] ?? '#e6c068') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Danger Color</label>
                        <input type="color" name="danger_color" class="form-control form-control-color" value="{{ old('danger_color', $settings['danger_color'] ?? '#d16b6b') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Light Color</label>
                        <input type="color" name="light_color" class="form-control form-control-color" value="{{ old('light_color', $settings['light_color'] ?? '#f4f6f9') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Dark Color</label>
                        <input type="color" name="dark_color" class="form-control form-control-color" value="{{ old('dark_color', $settings['dark_color'] ?? '#3D2316') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Body Color</label>
                        <input type="color" name="body_color" class="form-control form-control-color" value="{{ old('body_color', $settings['body_color'] ?? '#4a4e57') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Body Background</label>
                        <input type="color" name="body_bg" class="form-control form-control-color" value="{{ old('body_bg', $settings['body_bg'] ?? '#ffffff') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Muted Text</label>
                        <input type="color" name="muted_text" class="form-control form-control-color" value="{{ old('muted_text', $settings['muted_text'] ?? '#76808f') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Border Color</label>
                        <input type="color" name="border_color" class="form-control form-control-color" value="{{ old('border_color', $settings['border_color'] ?? '#e4e7ec') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Card Background</label>
                        <input type="color" name="card_bg" class="form-control form-control-color" value="{{ old('card_bg', $settings['card_bg'] ?? '#ffffff') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Header Background</label>
                        <input type="color" name="header_bg" class="form-control form-control-color" value="{{ old('header_bg', $settings['header_bg'] ?? '#f1f5fb') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Footer Background</label>
                        <input type="color" name="footer_bg" class="form-control form-control-color" value="{{ old('footer_bg', $settings['footer_bg'] ?? '#273142') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Hover Color</label>
                        <input type="color" name="hover_color" class="form-control form-control-color" value="{{ old('hover_color', $settings['hover_color'] ?? '#3b5a85') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Dynamic Option Lists</div>
            <div class="card-body">
                <p class="text-muted">Provide one value per line. Values will be saved as JSON and used for class/section/category selects.</p>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Classes (one per line)</label>
                        <textarea name="options_classes" class="form-control" rows="6">@php
                            $cls = isset($settings['options_classes']) && $settings['options_classes'] ? json_decode($settings['options_classes'], true) : null;
                            echo old('options_classes', $cls ? implode("\n", $cls) : implode("\n", config('settings.classes')));
                        @endphp</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Sections (one per line)</label>
                        <textarea name="options_sections" class="form-control" rows="6">@php
                            $secs = isset($settings['options_sections']) && $settings['options_sections'] ? json_decode($settings['options_sections'], true) : null;
                            echo old('options_sections', $secs ? implode("\n", $secs) : implode("\n", config('settings.sections')));
                        @endphp</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Categories (one per line)</label>
                        <textarea name="options_categories" class="form-control" rows="6">@php
                            $cats = isset($settings['options_categories']) && $settings['options_categories'] ? json_decode($settings['options_categories'], true) : null;
                            echo old('options_categories', $cats ? implode("\n", $cats) : implode("\n", config('settings.categories')));
                        @endphp</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">SEO & Contact</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">SEO Title</label>
                        <input name="seo_title" class="form-control" value="{{ old('seo_title', $settings['seo_title'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">SEO Title (English)</label>
                        <input name="meta_title_en" class="form-control" value="{{ old('meta_title_en', $settings['meta_title_en'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">SEO Title (Bangla)</label>
                        <input name="meta_title_bn" class="form-control" value="{{ old('meta_title_bn', $settings['meta_title_bn'] ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">SEO Keywords</label>
                        <input name="seo_keyword" class="form-control" value="{{ old('seo_keyword', $settings['seo_keyword'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">SEO Keywords (English)</label>
                        <input name="seo_keyword_en" class="form-control" value="{{ old('seo_keyword_en', $settings['seo_keyword_en'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">SEO Keywords (Bangla)</label>
                        <input name="seo_keyword_bn" class="form-control" value="{{ old('seo_keyword_bn', $settings['seo_keyword_bn'] ?? '') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">SEO Content / Description</label>
                    <textarea name="seo_content" class="form-control" rows="3">{{ old('seo_content', $settings['seo_content'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">SEO Content / Description (English)</label>
                    <textarea name="seo_content_en" class="form-control" rows="3">{{ old('seo_content_en', $settings['seo_content_en'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">SEO Content / Description (Bangla)</label>
                    <textarea name="seo_content_bn" class="form-control" rows="3">{{ old('seo_content_bn', $settings['seo_content_bn'] ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">School EIIN</label>
                        <input name="school_eiin" class="form-control" value="{{ old('school_eiin', $settings['school_eiin'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">School Email</label>
                        <input name="school_mail" class="form-control" value="{{ old('school_mail', $settings['school_mail'] ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">School Phone</label>
                        <input name="school_phone" class="form-control" value="{{ old('school_phone', $settings['school_phone'] ?? '') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">School Founded Year</label>
                        <input name="school_founded" class="form-control" type="number" value="{{ old('school_founded', $settings['school_founded'] ?? '2025') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">School Address</label>
                    <textarea name="school_address" class="form-control" rows="2">{{ old('school_address', $settings['school_address'] ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Google Maps Iframe</label>
                    <textarea name="school_maps_iframe" class="form-control" rows="2">{{ old('school_maps_iframe', $settings['school_maps_iframe'] ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opening Hours</label>
                    <input name="school_opening_hours" class="form-control" value="{{ old('school_opening_hours', $settings['school_opening_hours'] ?? '') }}">
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Complaint Redressal</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Complaint Officer 1 Name</label>
                        <input name="complaint_officer_1_name" class="form-control" value="{{ old('complaint_officer_1_name', $settings['complaint_officer_1_name'] ?? 'নিস্পত্তি কারী ১') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Phone Number 1</label>
                        <input name="complaint_officer_1_phone" class="form-control" value="{{ old('complaint_officer_1_phone', $settings['complaint_officer_1_phone'] ?? '02-18310177') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Complaint Officer 2 Name</label>
                        <input name="complaint_officer_2_name" class="form-control" value="{{ old('complaint_officer_2_name', $settings['complaint_officer_2_name'] ?? 'নিস্পত্তি কারী ২') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Phone Number 2</label>
                        <input name="complaint_officer_2_phone" class="form-control" value="{{ old('complaint_officer_2_phone', $settings['complaint_officer_2_phone'] ?? '02-22440527') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Complaint Officer 3 Name</label>
                        <input name="complaint_officer_3_name" class="form-control" value="{{ old('complaint_officer_3_name', $settings['complaint_officer_3_name'] ?? 'নিস্পত্তি কারী ৩') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number 3</label>
                        <input name="complaint_officer_3_phone" class="form-control" value="{{ old('complaint_officer_3_phone', $settings['complaint_officer_3_phone'] ?? '02-72762200') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Social & Footer</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Facebook</label>
                        <input name="facebook" class="form-control" value="{{ old('facebook', $settings['facebook'] ?? '') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Instagram</label>
                        <input name="instagram" class="form-control" value="{{ old('instagram', $settings['instagram'] ?? '') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">YouTube</label>
                        <input name="youtube" class="form-control" value="{{ old('youtube', $settings['youtube'] ?? '') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">LinkedIn</label>
                        <input name="linkedin" class="form-control" value="{{ old('linkedin', $settings['linkedin'] ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Footer Copyright Content (Default)</label>
                    <textarea name="footer_copyright" class="form-control" rows="3">{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Footer Copyright (English)</label>
                    <textarea name="footer_copyright_en" class="form-control" rows="3">{{ old('footer_copyright_en', $settings['footer_copyright_en'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Footer Copyright (Bangla)</label>
                    <textarea name="footer_copyright_bn" class="form-control" rows="3">{{ old('footer_copyright_bn', $settings['footer_copyright_bn'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Welcome Section (Home Page)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Welcome Title</label>
                    <input name="welcome_title" class="form-control" value="{{ old('welcome_title', $settings['welcome_title'] ?? 'Welcome to GFSC') }}" placeholder="e.g., Welcome to GFSC">
                </div>
                <div class="mb-3">
                    <label class="form-label">Welcome Title (English)</label>
                    <input name="welcome_title_en" class="form-control" value="{{ old('welcome_title_en', $settings['welcome_title_en'] ?? '') }}" placeholder="e.g., Welcome to GFSC">
                </div>
                <div class="mb-3">
                    <label class="form-label">Welcome Title (Bangla)</label>
                    <input name="welcome_title_bn" class="form-control" value="{{ old('welcome_title_bn', $settings['welcome_title_bn'] ?? '') }}" placeholder="e.g., স্বাগতম ড্রিম ভ্যালি স্কুলে">
                </div>

                <div class="mb-3">
                    <label class="form-label">Welcome Description</label>
                    <textarea name="welcome_description" class="form-control" rows="5">{{ old('welcome_description', $settings['welcome_description'] ?? '') }}</textarea>
                    <small class="form-text text-muted">Main welcome message displayed on home page</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Welcome Description (English)</label>
                    <textarea name="welcome_description_en" class="form-control" rows="5">{{ old('welcome_description_en', $settings['welcome_description_en'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Welcome Description (Bangla)</label>
                    <textarea name="welcome_description_bn" class="form-control" rows="5">{{ old('welcome_description_bn', $settings['welcome_description_bn'] ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Text</label>
                        <input name="welcome_button_text" class="form-control" value="{{ old('welcome_button_text', $settings['welcome_button_text'] ?? 'আমাদের সম্পর্কে আরও জানুন') }}" placeholder="e.g., Learn More">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Text (English)</label>
                        <input name="welcome_button_text_en" class="form-control" value="{{ old('welcome_button_text_en', $settings['welcome_button_text_en'] ?? '') }}" placeholder="e.g., Learn More">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Text (Bangla)</label>
                        <input name="welcome_button_text_bn" class="form-control" value="{{ old('welcome_button_text_bn', $settings['welcome_button_text_bn'] ?? '') }}" placeholder="e.g., আরও জানুন">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Link (Route Name)</label>
                        <input name="welcome_button_link" class="form-control" value="{{ old('welcome_button_link', $settings['welcome_button_link'] ?? 'about') }}" placeholder="e.g., about">
                        <small class="form-text text-muted">Enter route name (e.g., 'about', 'contact', 'history')</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Welcome Image</label>
                        @if(!empty($settings['welcome_image']))
                            <div class="mb-2"><img src="{{ Storage::url('uploads/settings/' . $settings['welcome_image']) }}" style="max-height:150px; border-radius: 8px;"></div>
                        @endif
                        <input type="file" name="welcome_image" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Recommended: 600x400px or larger</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3 border-primary">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <span><i class="fas fa-shield-alt me-1"></i> Cloudflare Turnstile CAPTCHA</span>
                @php
                    $tsEnabled = (old('turnstile_enabled', $settings['turnstile_enabled'] ?? 0) == 1 || old('turnstile_enabled', $settings['turnstile_enabled'] ?? 0) === '1');
                    $tsHasKeys = !empty($settings['turnstile_site_key']) && !empty($settings['turnstile_secret_key']);
                @endphp
                @if($tsEnabled && $tsHasKeys)
                    <span class="badge bg-success">Active</span>
                @elseif($tsEnabled)
                    <span class="badge bg-warning text-dark">Enabled (Add Site &amp; Secret Keys)</span>
                @else
                    <span class="badge bg-secondary">Disabled</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="form-check form-switch">
                            <input type="hidden" name="turnstile_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="turnstile_enabled" id="turnstile_enabled" value="1" {{ $tsEnabled ? 'checked' : '' }} onchange="toggleTurnstileFields()">
                            <label class="form-check-label fw-semibold" for="turnstile_enabled">
                                Enable Cloudflare Turnstile on Admin Login, Contact, Admission &amp; Career Forms
                            </label>
                            <small class="form-text text-muted d-block mt-1">
                                Turnstile only activates once both Site Key and Secret Key are saved (so you will not be locked out before adding keys).
                            </small>
                        </div>
                    </div>
                </div>

                <div id="turnstileFields" style="display: {{ ($tsEnabled || $tsHasKeys) ? 'block' : 'none' }};">
                    <div class="alert alert-info py-2" role="alert">
                        <strong>How to get Cloudflare Turnstile Keys:</strong>
                        <ol class="mb-0 mt-1 small">
                            <li>Open <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank" rel="noopener">Cloudflare Dashboard → Turnstile</a></li>
                            <li>Click <strong>Add widget</strong>, add <code>dreamvalleyschool.com</code> and <code>www.dreamvalleyschool.com</code>, and choose <strong>Managed</strong></li>
                            <li>Copy the <strong>Site Key</strong> and <strong>Secret Key</strong> below and click <strong>Save Settings</strong></li>
                        </ol>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cloudflare Turnstile Site Key</label>
                            <input type="text" name="turnstile_site_key" class="form-control" placeholder="0x4AAAAAAA..." value="{{ old('turnstile_site_key', $settings['turnstile_site_key'] ?? '') }}">
                            <small class="form-text text-muted">Public Site Key shown in HTML widget</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cloudflare Turnstile Secret Key</label>
                            <div class="input-group">
                                <input type="password" name="turnstile_secret_key" id="turnstile_secret_key" class="form-control" placeholder="{{ !empty($settings['turnstile_secret_key']) ? '•••••••• (Saved — leave blank to keep current)' : '0x4AAAAAAA...' }}" value="" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleSecretVisibility('turnstile_secret_key', this)" title="Show/Hide">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="form-text text-muted">
                                @if(!empty($settings['turnstile_secret_key']))
                                    <span class="text-success">A Secret Key is currently saved. Leave blank to keep it, or paste a new key to replace it.</span>
                                @else
                                    Private Secret Key verified server-side with Cloudflare
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Legacy Google reCAPTCHA Security (Optional)</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="form-check form-switch">
                            <!-- Hidden input to ensure 0 value when unchecked -->
                            <input type="hidden" name="captcha_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="captcha_enabled" id="captcha_enabled" value="1" {{ (old('captcha_enabled', $settings['captcha_enabled'] ?? 0) == 1 || old('captcha_enabled', $settings['captcha_enabled'] ?? 0) === '1') ? 'checked' : '' }} onchange="toggleCaptchaFields()">
                            <label class="form-check-label" for="captcha_enabled">
                                Enable Legacy Google reCAPTCHA (ignored when Cloudflare Turnstile is active)
                            </label>
                        </div>
                    </div>
                </div>

                <div id="captchaFields" style="display: {{ (old('captcha_enabled', $settings['captcha_enabled'] ?? 0) == 1 || old('captcha_enabled', $settings['captcha_enabled'] ?? 0) === '1') ? 'block' : 'none' }};">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Site Key (Public)</label>
                            <input type="text" name="captcha_site_key" class="form-control" placeholder="6Lc..." value="{{ old('captcha_site_key', $settings['captcha_site_key'] ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Secret Key (Private)</label>
                            <input type="password" name="captcha_secret_key" class="form-control" placeholder="{{ !empty($settings['captcha_secret_key']) ? '•••••••• (Saved — leave blank to keep)' : '6Lc...' }}" value="" autocomplete="new-password">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <button class="btn btn-primary">Save Settings</button>
        </div>
    </form>
</div>

@endsection

<script>
function toggleTurnstileFields() {
    const checkbox = document.getElementById('turnstile_enabled');
    const fields = document.getElementById('turnstileFields');
    fields.style.display = checkbox.checked ? 'block' : 'none';
}
function toggleCaptchaFields() {
    const checkbox = document.getElementById('captcha_enabled');
    const fields = document.getElementById('captchaFields');
    fields.style.display = checkbox.checked ? 'block' : 'none';
}
function toggleSecretVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
