    @php
        $settings = $settings ?? getSiteSettings();
    @endphp

    <div class="school-header d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="logo-section">
                       <a href="{{ route('home') }}"> 
                        @php
                            $headerLogoUrl = !empty($settings['logo_light'])
                                ? publicStorageImageUrl('uploads/settings/' . $settings['logo_light'])
                                : null;
                        @endphp
                        @if($headerLogoUrl)
                            <img src="{{ $headerLogoUrl }}" alt="{{ $settings['app_name'] ?? 'ড্রিম ভ্যালি স্কুল' }} Logo">
                        @endif
                        </a>
                        <div class="school-info">
                            <h1>{{ $settings['app_name'] ?? '' }}</h1>
                            {{-- <p>সুবর্ণচর, নোয়াখালী</p> --}}
                            <p class="motto">{{ strip_tags($settings['site_tagline'] ?? 'যেখানে স্বপ্ন ডানা মেলে।') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="quick-buttons">
                        <button class="btn-quick" onclick="location.href = '{{ route('message-chairman') }}'"><i class="fas fa-user-tie"></i> {{ app()->getLocale() === 'bn' ? "পরিচালকের বার্তা" : "Chairman's Message" }}</button>
                        {{-- <button class="btn-quick" onclick="location.href = '{{ route('message-principle') }}'"><i class="fas fa-user"></i> পরিচালকের বার্তা</button> --}}
                        <button class="btn-quick" onclick="location.href = '{{ route('career') }}'"><i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'bn' ? "ক্যারিয়ার" : "Career" }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>