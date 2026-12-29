    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 d-none d-md-block">
                    <div class="contact-info">
                        <span><i class="fas fa-phone"></i> {{ $settings['school_phone'] ?? '' }}</span>
                        <span class="ms-4"><i class="fas fa-envelope"></i> {{ $settings['school_mail'] ?? '' }}</span>
                    </div>
                </div>
                <div class="col-md-6 d-none d-md-flex justify-content-end align-items-center">
                    <div class="school-info d-inline-flex align-items-center">
                        <span class="ms-4"><i class="fas fa-calendar"></i> Founded:
                            {{ $settings['school_founded'] ?? '2025' }}</span>
                    </div>
                    <div class="topbar-lang-dropdown d-inline-block ms-4">
                        @php $currentLocale = app()->getLocale(); @endphp

                        <button class="btn btn-sm dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            @if ($currentLocale === 'bn')
                                বাংলা
                            @else
                                English
                            @endif
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item {{ $currentLocale === 'bn' ? 'active' : '' }}"
                                    href="{{ route('locale.switch', 'bn') }}" >
                                    বাংলা
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ $currentLocale === 'en' ? 'active' : '' }}"
                                    href="{{ route('locale.switch', 'en') }}">
                                    English
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 d-flex d-md-none justify-content-between align-items-center topbar-mobile-row">
                    <div class="contact-info mobile-topbar-contact">
                        <span><i class="fas fa-phone"></i> {{ $settings['school_phone'] ?? '' }}</span>
                    </div>
                    @php $currentLocale = app()->getLocale(); @endphp
                    <div class="mobile-lang-switcher btn-group" role="group" aria-label="Language switcher">
                        <a href="{{ route('locale.switch', 'bn') }}" class="btn btn-sm lang-btn {{ $currentLocale === 'bn' ? 'active' : '' }}">বাংলা</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="btn btn-sm lang-btn {{ $currentLocale === 'en' ? 'active' : '' }}">EN</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
