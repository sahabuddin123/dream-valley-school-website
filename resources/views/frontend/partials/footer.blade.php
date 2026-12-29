  <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    @php
                        $settings = $settings ?? getSiteSettings();
                        $footerLogoUrl = !empty($settings['logo_dark'])
                            ? publicStorageImageUrl('uploads/settings/' . $settings['logo_dark'])
                            : null;
                        if (!$footerLogoUrl && !empty($settings['logo_light'])) {
                            $footerLogoUrl = publicStorageImageUrl('uploads/settings/' . $settings['logo_light']);
                        }
                    @endphp
                    @if($footerLogoUrl)
                        <img src="{{ $footerLogoUrl }}" alt="{{ $settings['app_name'] ?? 'ড্রিম ভ্যালি স্কুল' }} Logo" class="footer-logo">
                    @endif
                     <h1>{{ $settings['app_name'] ?? '' }}</h1>
                    <p style="color: #9ca3af; font-size: 0.9rem; font-style: italic;">{{ $settings['tagline'] ?? '' }}</p>
                    <div class="social-icons">
                        <a href="{{ $settings['facebook'] ?? '#' }}" target="_blank"><i class="fab fa-facebook"></i></a>
                        <a href="{{ $settings['linkedin'] ?? '#' }}" target="_blank"><i class="fab fa-linkedin"></i></a>
                        <a href="{{ $settings['youtube'] ?? '#' }}" target="_blank"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <h4><i class="fas fa-link"></i> Quick Links</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="{{ route('home') }}"><i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'হোম' : 'Home' }}</a></li>
                        <li><a href="{{ route('about') }}"><i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'আমাদের সম্পর্কে' : 'About Us' }}</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'যোগাযোগ' : 'Contact Us' }}</a></li>
                        <li><a href="{{ route('admission') }}"><i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'ভর্তি' : 'Admission' }}</a></li>
                        <li><a href="{{ route('notice') }}"><i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'নোটিশ' : 'Notices' }}</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h4><i class="fas fa-envelope"></i> Contact Us</h4>
                    <p style="color: #d1d5db; margin: 10px 0;"><i class="fas fa-map-marker-alt"></i>  {{ app()->getLocale() === 'bn' ? 'চরবাটা, সুবর্ণচর, নোয়াখালী' : 'Charbata, Subarnachar, Noakhali' }}</p>
                    <p style="color: #d1d5db; margin: 10px 0;"><i class="fas fa-phone"></i>  {{ $settings['school_phone'] ?? '' }}</p>
                    <p style="color: #d1d5db; margin: 10px 0;"><i class="fas fa-envelope"></i> {{ $settings['school_mail'] ?? '' }}</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h4><i class="fas fa-eye"></i> Visitors</h4>
                    <div
                        style="background-color: rgba(255,255,255,0.1); border-radius: 8px; padding: 20px; text-align: center;">
                        <small style="color: #d1d5db;"> {{ app()->getLocale() === 'bn' ? 'মোট পরিদর্শনকারী' : 'Total Visitors' }}</small>
                        <h5 style="color: #60a5fa; font-weight: 700; margin: 10px 0;">{{ $settings['visitors_total'] ?? 0 }}</h5>
                    </div>
                </div>
            </div>

            <div class="copyright">
                <p>{{ $settings['footer_copyright'] ?? '' }} | {{ app()->getLocale() === 'bn' ? 'কারিগরি সহায়তায়' : 'Developed by' }} <a href="https://innographixbd.com/" target="_blank" style="color: #60a5fa;">{{ app()->getLocale() === 'bn' ? 'ইনোগ্রাফিক্স বিডি' : 'Innographix BD' }}</a></p>
            </div>
        </div>
    </footer>