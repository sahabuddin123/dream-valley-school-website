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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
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
                        @php $logoLightUrl = !empty($settings['logo_light']) ? publicStorageImageUrl('uploads/settings/' . $settings['logo_light']) : null; @endphp
                        @if($logoLightUrl)
                            <div class="mb-2"><img src="{{ $logoLightUrl }}" style="max-height:80px;"></div>
                        @endif
                        <input type="file" name="logo_light" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dark Logo (footer)</label>
                        @php $logoDarkUrl = !empty($settings['logo_dark']) ? publicStorageImageUrl('uploads/settings/' . $settings['logo_dark']) : null; @endphp
                        @if($logoDarkUrl)
                            <div class="mb-2"><img src="{{ $logoDarkUrl }}" style="max-height:80px;"></div>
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

                <hr class="my-3">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-sitemap me-1"></i> View sitemap.xml</a>
                    <a href="{{ url('/robots.txt') }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-robot me-1"></i> View robots.txt</a>
                    <a href="{{ url('/llms.txt') }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fas fa-brain me-1"></i> View llms.txt (AEO/GEO)</a>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Canonical Base URL</label>
                        <input name="seo_canonical_base" class="form-control" placeholder="https://dreamvalleyschool.com" value="{{ old('seo_canonical_base', $settings['seo_canonical_base'] ?? 'https://dreamvalleyschool.com') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Meta Robots Directive</label>
                        @php $robotsVal = old('seo_robots', $settings['seo_robots'] ?? 'index, follow'); @endphp
                        <select name="seo_robots" class="form-select">
                            <option value="index, follow" {{ $robotsVal === 'index, follow' ? 'selected' : '' }}>index, follow (Recommended)</option>
                            <option value="index, nofollow" {{ $robotsVal === 'index, nofollow' ? 'selected' : '' }}>index, nofollow</option>
                            <option value="noindex, follow" {{ $robotsVal === 'noindex, follow' ? 'selected' : '' }}>noindex, follow</option>
                            <option value="noindex, nofollow" {{ $robotsVal === 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Twitter / X Handle (Optional)</label>
                        <input name="seo_twitter_handle" class="form-control" placeholder="@dreamvalleyschool" value="{{ old('seo_twitter_handle', $settings['seo_twitter_handle'] ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Default Open Graph / Social Share Image (1200×630)</label>
                        @if(!empty($settings['seo_og_image']))
                            <div class="mb-2"><img src="{{ publicStorageImageUrl('uploads/settings/' . $settings['seo_og_image']) }}" style="max-height:110px; border-radius:6px;"></div>
                        @endif
                        <input type="file" name="seo_og_image" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                        <small class="form-text text-muted">Shown when links are shared on Facebook, WhatsApp, LinkedIn &amp; X. Falls back to Welcome Image / Logo if empty.</small>
                    </div>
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
                    <input name="welcome_title" class="form-control" value="{{ old('welcome_title', $settings['welcome_title'] ?? 'Welcome to Dream Valley School') }}" placeholder="e.g., Welcome to Dream Valley School">
                </div>
                <div class="mb-3">
                    <label class="form-label">Welcome Title (English)</label>
                    <input name="welcome_title_en" class="form-control" value="{{ old('welcome_title_en', $settings['welcome_title_en'] ?? '') }}" placeholder="e.g., Welcome to Dream Valley School">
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
                        @php $welcomeImgUrl = !empty($settings['welcome_image']) ? publicStorageImageUrl('uploads/settings/' . $settings['welcome_image']) : null; @endphp
                        @if($welcomeImgUrl)
                            <div class="mb-2"><img src="{{ $welcomeImgUrl }}" style="max-height:150px; border-radius: 8px;"></div>
                        @endif
                        <input type="file" name="welcome_image" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Recommended: 600x400px or larger</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3 border-success">
            <div class="card-header d-flex justify-content-between align-items-center bg-success text-white">
                <span><i class="fas fa-brain me-1"></i> AEO &amp; GEO (AI Search, Local Geo &amp; Structured Data)</span>
                <span class="badge bg-light text-dark">JSON-LD + /llms.txt</span>
            </div>
            <div class="card-body">
                @php
                    $aeoEnabled = old('aeo_geo_enabled', $settings['aeo_geo_enabled'] ?? '1') == '1';
                    $llmsEnabled = old('llms_txt_enabled', $settings['llms_txt_enabled'] ?? '1') == '1';
                    $aeoFaqsList = getAeoFaqs();
                @endphp
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input type="hidden" name="aeo_geo_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="aeo_geo_enabled" id="aeo_geo_enabled" value="1" {{ $aeoEnabled ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="aeo_geo_enabled">Enable JSON-LD Schema (School, WebSite, FAQPage, Events, Notices) &amp; Local GEO Tags</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input type="hidden" name="llms_txt_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="llms_txt_enabled" id="llms_txt_enabled" value="1" {{ $llmsEnabled ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="llms_txt_enabled">Enable <code>/llms.txt</code> for ChatGPT, Perplexity, Gemini &amp; Claude</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">GEO Region Code (ISO 3166-2)</label>
                        <input name="geo_region" class="form-control" placeholder="BD-B" value="{{ old('geo_region', $settings['geo_region'] ?? 'BD-B') }}">
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label">GEO Place Name</label>
                        <input name="geo_placename" class="form-control" placeholder="Charbata, Subarnachar, Noakhali, Bangladesh" value="{{ old('geo_placename', $settings['geo_placename'] ?? '') }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Latitude</label>
                        <input name="geo_latitude" class="form-control" placeholder="22.635709" value="{{ old('geo_latitude', $settings['geo_latitude'] ?? '') }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Longitude</label>
                        <input name="geo_longitude" class="form-control" placeholder="91.122182" value="{{ old('geo_longitude', $settings['geo_longitude'] ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Authoritative AI / GEO Summary (used in <code>/llms.txt</code>)</label>
                    <textarea name="llms_txt_summary" class="form-control" rows="2">{{ old('llms_txt_summary', $settings['llms_txt_summary'] ?? '') }}</textarea>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">AEO Frequently Asked Questions (Published as FAQPage JSON-LD &amp; in <code>/llms.txt</code>)</label>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="addAeoFaqRow()"><i class="fas fa-plus me-1"></i> Add FAQ</button>
                    </div>
                    <input type="hidden" name="aeo_faq_submitted" value="1">
                    <div id="aeoFaqRows">
                        @forelse($aeoFaqsList as $faq)
                            <div class="border rounded p-2 mb-2 bg-light aeo-faq-row">
                                <div class="row g-2 align-items-start">
                                    <div class="col-md-5">
                                        <input type="text" name="aeo_faq_q[]" class="form-control form-control-sm" placeholder="Question" value="{{ $faq['q'] }}">
                                    </div>
                                    <div class="col-md-6">
                                        <textarea name="aeo_faq_a[]" class="form-control form-control-sm" rows="2" placeholder="Concise factual answer">{{ $faq['a'] }}</textarea>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.aeo-faq-row').remove()" title="Remove"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="border rounded p-2 mb-2 bg-light aeo-faq-row">
                                <div class="row g-2 align-items-start">
                                    <div class="col-md-5">
                                        <input type="text" name="aeo_faq_q[]" class="form-control form-control-sm" placeholder="Question">
                                    </div>
                                    <div class="col-md-6">
                                        <textarea name="aeo_faq_a[]" class="form-control form-control-sm" rows="2" placeholder="Concise factual answer"></textarea>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.aeo-faq-row').remove()" title="Remove"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3 border-info">
            <div class="card-header d-flex justify-content-between align-items-center bg-info text-dark">
                <span><i class="fas fa-chart-line me-1"></i> Google Search Console, GA4 &amp; Google Tag Manager (GTM)</span>
                @php
                    $trCfg = getTrackingConfig();
                @endphp
                <div class="d-flex gap-1">
                    <span class="badge {{ $trCfg['gsc_verification_code'] ? 'bg-success' : 'bg-secondary' }}">GSC: {{ $trCfg['gsc_verification_code'] ? 'Set' : 'Off' }}</span>
                    <span class="badge {{ $trCfg['ga4_active'] ? 'bg-success' : 'bg-secondary' }}">GA4: {{ $trCfg['ga4_active'] ? 'Active' : 'Off' }}</span>
                    <span class="badge {{ $trCfg['gtm_active'] ? 'bg-success' : 'bg-secondary' }}">GTM: {{ $trCfg['gtm_active'] ? 'Active' : 'Off' }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Google Search Console Verification Code</label>
                        <input type="text" name="gsc_verification_code" class="form-control" placeholder="Paste code or full <meta name='google-site-verification' ...> tag" value="{{ old('gsc_verification_code', $settings['gsc_verification_code'] ?? '') }}">
                        <small class="form-text text-muted">HTML tag verification from Google Search Console. You can paste either the content value or the entire meta tag.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Bing Webmaster Verification Code (Optional)</label>
                        <input type="text" name="bing_verification_code" class="form-control" placeholder="msvalidate.01 content token" value="{{ old('bing_verification_code', $settings['bing_verification_code'] ?? '') }}">
                        <small class="form-text text-muted">Helps Bing &amp; ChatGPT Search index and verify your site.</small>
                    </div>
                </div>

                <hr class="my-2">
                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="ga4_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="ga4_enabled" id="ga4_enabled" value="1" {{ old('ga4_enabled', $settings['ga4_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="ga4_enabled">Enable Google Analytics 4 (GA4)</label>
                        </div>
                        <label class="form-label">GA4 Measurement ID</label>
                        <input type="text" name="ga4_measurement_id" class="form-control" placeholder="G-XXXXXXXXXX" value="{{ old('ga4_measurement_id', $settings['ga4_measurement_id'] ?? '') }}">
                        <small class="form-text text-muted">Format: <code>G-XXXXXXXXXX</code> (from GA4 Admin → Data Streams)</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="gtm_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="gtm_enabled" id="gtm_enabled" value="1" {{ old('gtm_enabled', $settings['gtm_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="gtm_enabled">Enable Google Tag Manager (GTM)</label>
                        </div>
                        <label class="form-label">GTM Container ID</label>
                        <input type="text" name="gtm_container_id" class="form-control" placeholder="GTM-XXXXXXX" value="{{ old('gtm_container_id', $settings['gtm_container_id'] ?? '') }}">
                        <small class="form-text text-muted">Format: <code>GTM-XXXXXXX</code> (automatically outputs both <code>&lt;head&gt;</code> script &amp; <code>&lt;body&gt;</code> noscript)</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3 border-dark">
            <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                <span><i class="fab fa-meta me-1"></i> Meta Pixel &amp; Meta Conversions API (CAPI)</span>
                <div class="d-flex gap-1">
                    <span class="badge {{ $trCfg['meta_pixel_active'] ? 'bg-success' : 'bg-secondary' }}">Pixel: {{ $trCfg['meta_pixel_active'] ? 'Active' : 'Off' }}</span>
                    <span class="badge {{ $trCfg['meta_capi_active'] ? 'bg-success' : 'bg-secondary' }}">CAPI: {{ $trCfg['meta_capi_active'] ? 'Active' : 'Off' }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="alert alert-light border py-2 small mb-3">
                    <strong>Tracked Events (with Automatic Browser + Server <code>event_id</code> Deduplication):</strong>
                    <code>PageView</code> (all public pages), <code>Lead</code> (Online Admission), <code>Contact</code> (Contact Form), and <code>SubmitApplication</code> (Career Application). User email, phone &amp; name are SHA-256 hashed before sending to Meta CAPI.
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="meta_pixel_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="meta_pixel_enabled" id="meta_pixel_enabled" value="1" {{ old('meta_pixel_enabled', $settings['meta_pixel_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="meta_pixel_enabled">Enable Meta Pixel (Browser Tracking)</label>
                        </div>
                        <label class="form-label">Meta Pixel / Dataset ID</label>
                        <input type="text" name="meta_pixel_id" class="form-control" placeholder="123456789012345" value="{{ old('meta_pixel_id', $settings['meta_pixel_id'] ?? '') }}">
                        <small class="form-text text-muted">Numeric Dataset / Pixel ID from Meta Events Manager (shared by Pixel &amp; CAPI)</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="meta_capi_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="meta_capi_enabled" id="meta_capi_enabled" value="1" {{ old('meta_capi_enabled', $settings['meta_capi_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="meta_capi_enabled">Enable Meta Conversions API (Server-Side CAPI)</label>
                        </div>
                        <label class="form-label">Meta CAPI Access Token</label>
                        <div class="input-group">
                            <input type="password" name="meta_capi_access_token" id="meta_capi_access_token" class="form-control" placeholder="{{ !empty($settings['meta_capi_access_token']) ? '•••••••• (Saved — leave blank to keep current)' : 'EAA...' }}" value="" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleSecretVisibility('meta_capi_access_token', this)" title="Show/Hide">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="form-text text-muted">
                            @if(!empty($settings['meta_capi_access_token']))
                                <span class="text-success">Access Token is saved. Leave blank to keep it, or paste a new token to replace it.</span>
                            @else
                                Generate in Meta Events Manager → Settings → Conversions API → Generate Access Token
                            @endif
                        </small>
                    </div>
                </div>

                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Meta Test Event Code (Optional)</label>
                        <input type="text" name="meta_capi_test_event_code" class="form-control" placeholder="TEST12345 (clear when live)" value="{{ old('meta_capi_test_event_code', $settings['meta_capi_test_event_code'] ?? '') }}">
                        <small class="form-text text-muted">Use while testing in Meta Test Events; leave empty in production.</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Graph API Version</label>
                        <input type="text" name="meta_capi_api_version" class="form-control" placeholder="v21.0" value="{{ old('meta_capi_api_version', $settings['meta_capi_api_version'] ?? 'v21.0') }}">
                    </div>
                    <div class="col-md-5 mb-3">
                        <button type="button" class="btn btn-outline-dark" id="testMetaCapiBtn" onclick="testMetaCapiConnection()">
                            <i class="fas fa-vial me-1"></i> Send Test CAPI Event
                        </button>
                        <span id="testMetaCapiResult" class="ms-2 small"></span>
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
function addAeoFaqRow() {
    const container = document.getElementById('aeoFaqRows');
    const div = document.createElement('div');
    div.className = 'border rounded p-2 mb-2 bg-light aeo-faq-row';
    div.innerHTML = '<div class="row g-2 align-items-start">'
        + '<div class="col-md-5"><input type="text" name="aeo_faq_q[]" class="form-control form-control-sm" placeholder="Question"></div>'
        + '<div class="col-md-6"><textarea name="aeo_faq_a[]" class="form-control form-control-sm" rows="2" placeholder="Concise factual answer"></textarea></div>'
        + '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.aeo-faq-row\').remove()" title="Remove"><i class="fas fa-trash"></i></button></div>'
        + '</div>';
    container.appendChild(div);
}
function testMetaCapiConnection() {
    const btn = document.getElementById('testMetaCapiBtn');
    const out = document.getElementById('testMetaCapiResult');
    btn.disabled = true;
    out.className = 'ms-2 small text-muted';
    out.textContent = 'Testing... (Save Settings first if you just changed keys)';
    fetch(@json(route('admin.settings.test-meta-capi')), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token())
        },
        body: JSON.stringify({})
    })
    .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
    .then(({ ok, data }) => {
        if (ok && data.sent) {
            out.className = 'ms-2 small text-success fw-semibold';
            out.textContent = 'Success! events_received=' + (data.events_received ?? 1) + (data.fbtrace_id ? ' (' + data.fbtrace_id + ')' : '');
        } else {
            out.className = 'ms-2 small text-danger fw-semibold';
            out.textContent = data.error || data.reason || 'Test failed.';
        }
    })
    .catch(err => {
        out.className = 'ms-2 small text-danger fw-semibold';
        out.textContent = 'Network error: ' + err.message;
    })
    .finally(() => { btn.disabled = false; });
}
</script>
