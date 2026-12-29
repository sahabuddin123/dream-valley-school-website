<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteSettings = getSiteSettings();
    @endphp
    <title>@yield('title', $siteSettings['meta_title'] ?? 'ড্রিম ভ্যালি স্কুল')</title>
    <meta name="description" content="{{ $siteSettings['meta_description'] ?? 'Quality education with character building' }}">
    <meta name="keywords" content="{{ $siteSettings['meta_keywords'] ?? 'school,college,education' }}">
    @if($siteSettings['favicon'])
        <link rel="icon" href="{{ asset('/storage/uploads/settings/'.$siteSettings['logo_light']) }}" type="image/x-icon">
    @else
     <link rel="icon" href="{{ asset('/storage/uploads/settings/'.$siteSettings['logo_light']) }}" type="image/x-icon">
    @endif

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts - Poppins & Hind Siliguri -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('frontend/assets/css/style.css')}}">
    <!-- Plyr CSS for custom video player -->
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
    <style>
        :root {
            --secondary-color: {{ $siteSettings['secondary_color'] ?? '#007F3D' }};
            --success-color: {{ $siteSettings['success_color'] ?? '#5a9a78' }};
            --accent-color: {{ $siteSettings['accent_color'] ?? '#e09f5f' }};
            --info-color: {{ $siteSettings['info_color'] ?? '#5cacbc' }};
            --warning-color: {{ $siteSettings['warning_color'] ?? '#e6c068' }};
            --danger-color: {{ $siteSettings['danger_color'] ?? '#d16b6b' }};
            --primary-color: {{ $siteSettings['primary_color'] ?? '#92278F' }};
            --light-color: {{ $siteSettings['light_color'] ?? '#f4f6f9' }};
            --dark-color: {{ $siteSettings['dark_color'] ?? '#3D2316' }};
            --body-color: {{ $siteSettings['body_color'] ?? '#4a4e57' }};
            --body-bg: {{ $siteSettings['body_bg'] ?? '#ffffff' }};
            --muted-text: {{ $siteSettings['muted_text'] ?? '#76808f' }};
            --border-color: {{ $siteSettings['border_color'] ?? '#e4e7ec' }};
            --card-bg: {{ $siteSettings['card_bg'] ?? '#ffffff' }};
            --header-bg: {{ $siteSettings['header_bg'] ?? '#f1f5fb' }};
            --footer-bg: {{ $siteSettings['footer_bg'] ?? '#273142' }};
            --hover-color: {{ $siteSettings['hover_color'] ?? '#3b5a85' }};
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
            --font-base-old: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            --font-base: 'Poppins', sans-serif;
            --font-bn: "Hind Siliguri", sans-serif;
            --font-size-base: 16px;
            --line-height-base: 1.6;
            /* --secondary-color: {{ $siteSettings['secondary_color'] ?? '#f59e0b' }}; */
        }
        
        /* English - Poppins Font */
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Bengali - Hind Siliguri Font */
        html[lang="bn"],
        html[lang="bn"] body {
            font-family: "Hind Siliguri", sans-serif;
        }
        
        /* Ensure SVG header waves follow theme color */
        .page-header-wave path { fill: var(--primary-color) !important; }
    </style>
</head>

<body>
    <!-- Top Bar -->
    @include('frontend.partials.topbar', ['settings' => $siteSettings])

    <!-- Main Header -->
    @include('frontend.partials.header', ['settings' => $siteSettings])

    <!-- Notice Bar -->
    @include('frontend.partials.notice', ['settings' => $siteSettings])
    <!-- Navigation Bar -->
    @include('frontend.partials.nav', ['settings' => $siteSettings])

    <!-- Page Header (per-page) -->
    {{-- @if(View::hasSection('page_header_title'))
        @include('frontend.partials.pageheader', [
            'title' => trim($__env->yieldContent('page_header_title')),
            'subtitle' => trim($__env->yieldContent('page_header_subtitle')),
            'icon' => trim($__env->yieldContent('page_header_icon'))
        ])
    @endif --}}

    <!-- Main Content -->
    @yield('content')
    <!-- Footer -->
    @include('frontend.partials.footer', ['settings' => $siteSettings])

    <!-- Jquery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
    <!-- Slick Carousel CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <!-- Magnific Popup JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <!-- Slick Carousel JS -->
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
     <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <!-- Custom JS -->
    <script src="{{asset('frontend/assets/js/main.js')}}"></script>
    <!-- Plyr JS -->
    <script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>

    <!-- Visitor Tracking -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Track visitor on page load (once per session/page)
            if (!sessionStorage.getItem('visitor_tracked_' + window.location.pathname)) {
                fetch('{{ route("visitor.track") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        page_path: window.location.pathname
                    })
                }).then(function(response) {
                    if (response.ok) {
                        sessionStorage.setItem('visitor_tracked_' + window.location.pathname, '1');
                    }
                }).catch(function(error) {
                    console.error('Visitor tracking error:', error);
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>