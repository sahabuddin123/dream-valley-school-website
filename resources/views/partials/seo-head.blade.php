@php
    $siteSettings = $siteSettings ?? getSiteSettings();
    $tracking = getTrackingConfig();
    $locale = app()->getLocale();
    $canonicalBase = rtrim($siteSettings['seo_canonical_base'] ?? config('app.url', 'https://dreamvalleyschool.com'), '/');
    $reqPath = '/' . ltrim(request()->path(), '/');
    $defaultCanonical = $reqPath === '/' ? $canonicalBase . '/' : $canonicalBase . $reqPath;
    $canonicalUrl = trim($__env->yieldContent('canonical', $defaultCanonical)) ?: $defaultCanonical;

    $pageTitle = trim($__env->yieldContent('title', $siteSettings['meta_title'] ?? 'ড্রিম ভ্যালি স্কুল'));
    $rawDescription = trim($__env->yieldContent('meta_description', $siteSettings['meta_description'] ?? ''));
    $pageDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags($rawDescription)), 160, '');
    $pageKeywords = trim($__env->yieldContent('meta_keywords', $siteSettings['meta_keywords'] ?? ''));
    $pageRobots = trim($__env->yieldContent('meta_robots', $siteSettings['seo_robots'] ?? 'index, follow'));
    $ogType = trim($__env->yieldContent('og_type', 'website'));

    // Resolve default social share image (absolute URL)
    $defaultOgImage = null;
    if (!empty($siteSettings['seo_og_image'])) {
        $defaultOgImage = publicStorageImageUrl('uploads/settings/' . $siteSettings['seo_og_image']);
    }
    if (!$defaultOgImage && !empty($siteSettings['welcome_image'])) {
        $defaultOgImage = publicStorageImageUrl('uploads/settings/' . $siteSettings['welcome_image']);
    }
    if (!$defaultOgImage && !empty($siteSettings['logo_light'])) {
        $defaultOgImage = publicStorageImageUrl('uploads/settings/' . $siteSettings['logo_light']);
    }
    $ogImage = trim($__env->yieldContent('og_image', $defaultOgImage ?? ''));

    $logoUrl = !empty($siteSettings['logo_light'])
        ? publicStorageImageUrl('uploads/settings/' . $siteSettings['logo_light'])
        : null;
    $faviconUrl = !empty($siteSettings['favicon'])
        ? publicStorageImageUrl('uploads/settings/' . $siteSettings['favicon'], $logoUrl)
        : $logoUrl;

    // Build unified JSON-LD @graph for SEO, AEO, and GEO
    $sameAs = array_values(array_filter([
        $siteSettings['facebook'] ?? null,
        $siteSettings['instagram'] ?? null,
        $siteSettings['youtube'] ?? null,
        $siteSettings['linkedin'] ?? null,
    ], fn($u) => is_string($u) && preg_match('#^https?://#i', $u) && !in_array(rtrim($u, '/'), ['https://www.facebook.com', 'https://www.youtube.com'], true)));

    $schoolSchema = [
        '@type' => ['School', 'EducationalOrganization'],
        '@id' => $canonicalBase . '/#organization',
        'name' => $siteSettings['app_name_en'] ?: 'Dream Valley School',
        'alternateName' => $siteSettings['app_name_bn'] ?: 'ড্রিম ভ্যালি স্কুল',
        'url' => $canonicalBase . '/',
        'description' => $pageDescription,
        'inLanguage' => ['bn-BD', 'en'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Charbata',
            'addressLocality' => 'Subarnachar',
            'addressRegion' => 'Noakhali',
            'addressCountry' => 'BD',
        ],
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Subarnachar, Noakhali, Bangladesh',
        ],
    ];
    if ($logoUrl) {
        $schoolSchema['logo'] = $logoUrl;
    }
    if ($ogImage) {
        $schoolSchema['image'] = $ogImage;
    }
    if (!empty($siteSettings['school_phone'])) {
        $schoolSchema['telephone'] = $siteSettings['school_phone'];
    }
    if (!empty($siteSettings['school_mail'])) {
        $schoolSchema['email'] = $siteSettings['school_mail'];
    }
    if (!empty($siteSettings['school_founded'])) {
        $schoolSchema['foundingDate'] = (string) $siteSettings['school_founded'];
    }
    if (!empty($siteSettings['geo_latitude']) && !empty($siteSettings['geo_longitude'])) {
        $schoolSchema['geo'] = [
            '@type' => 'GeoCoordinates',
            'latitude' => (float) $siteSettings['geo_latitude'],
            'longitude' => (float) $siteSettings['geo_longitude'],
        ];
    }
    if (!empty($sameAs)) {
        $schoolSchema['sameAs'] = $sameAs;
    }

    $websiteSchema = [
        '@type' => 'WebSite',
        '@id' => $canonicalBase . '/#website',
        'url' => $canonicalBase . '/',
        'name' => $siteSettings['app_name_en'] ?: 'Dream Valley School',
        'alternateName' => $siteSettings['app_name_bn'] ?: 'ড্রিম ভ্যালি স্কুল',
        'inLanguage' => ['bn-BD', 'en'],
        'publisher' => ['@id' => $canonicalBase . '/#organization'],
    ];

    $graph = [$schoolSchema, $websiteSchema];

    // Add FAQPage JSON-LD (AEO) on homepage when enabled and FAQs exist
    if (!empty($siteSettings['aeo_geo_enabled']) && request()->routeIs('home')) {
        $faqs = getAeoFaqs();
        if (!empty($faqs)) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $canonicalBase . '/#faq',
                'mainEntity' => array_map(fn($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $f['a'],
                    ],
                ], $faqs),
            ];
        }
    }

    $jsonLdPayload = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
@if($pageKeywords !== '')
<meta name="keywords" content="{{ $pageKeywords }}">
@endif
<meta name="robots" content="{{ $pageRobots }}">
<meta name="theme-color" content="{{ $siteSettings['primary_color'] ?? '#007f3d' }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Google Search Console & Bing Webmaster Verification --}}
@if($tracking['gsc_verification_code'] !== '')
<meta name="google-site-verification" content="{{ $tracking['gsc_verification_code'] }}">
@endif
@if($tracking['bing_verification_code'] !== '')
<meta name="msvalidate.01" content="{{ $tracking['bing_verification_code'] }}">
@endif

{{-- GEO / Local Search Meta Tags --}}
@if(!empty($siteSettings['aeo_geo_enabled']))
@if(!empty($siteSettings['geo_region']))
<meta name="geo.region" content="{{ $siteSettings['geo_region'] }}">
@endif
@if(!empty($siteSettings['geo_placename']))
<meta name="geo.placename" content="{{ $siteSettings['geo_placename'] }}">
@endif
@if(!empty($siteSettings['geo_latitude']) && !empty($siteSettings['geo_longitude']))
<meta name="geo.position" content="{{ $siteSettings['geo_latitude'] }};{{ $siteSettings['geo_longitude'] }}">
<meta name="ICBM" content="{{ $siteSettings['geo_latitude'] }}, {{ $siteSettings['geo_longitude'] }}">
@endif
@endif

{{-- Open Graph / Social Cards --}}
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ $siteSettings['app_name'] ?? 'ড্রিম ভ্যালি স্কুল' }}">
<meta property="og:locale" content="{{ $locale === 'bn' ? 'bn_BD' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ $locale === 'bn' ? 'en_US' : 'bn_BD' }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
@if($ogImage !== '')
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:alt" content="{{ $pageTitle }}">
@endif

{{-- Twitter / X Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
@if($ogImage !== '')
<meta name="twitter:image" content="{{ $ogImage }}">
@endif
@if(!empty($siteSettings['seo_twitter_handle']))
<meta name="twitter:site" content="{{ '@' . ltrim($siteSettings['seo_twitter_handle'], '@') }}">
@endif

{{-- Favicon & Apple Touch Icon --}}
@if($faviconUrl)
<link rel="icon" href="{{ $faviconUrl }}" type="image/png">
<link rel="apple-touch-icon" href="{{ $faviconUrl }}">
@endif

{{-- Structured Data (JSON-LD: School, WebSite, FAQPage) --}}
@if(!empty($siteSettings['aeo_geo_enabled']))
<script type="application/ld+json">{!! json_encode($jsonLdPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@yield('json_ld')
@endif

{{-- Google Tag Manager (GTM) --}}
@if($tracking['gtm_active'])
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer',@json($tracking['gtm_container_id']));</script>
@endif

{{-- Google Analytics 4 (GA4) --}}
@if($tracking['ga4_active'])
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $tracking['ga4_measurement_id'] }}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', @json($tracking['ga4_measurement_id']));
</script>
@endif

{{-- Meta Pixel & Server-Side CAPI PageView (with shared event_id deduplication) --}}
@if($tracking['meta_pixel_active'] || $tracking['meta_capi_active'])
@php $pageViewEventId = 'pv_' . \Illuminate\Support\Str::uuid()->toString(); @endphp
@if($tracking['meta_pixel_active'])
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', @json($tracking['meta_pixel_id']));
fbq('track', 'PageView', {}, {eventID: @json($pageViewEventId)});
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $tracking['meta_pixel_id'] }}&ev=PageView&noscript=1" alt=""></noscript>
@endif
@if($tracking['meta_capi_active'])
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch(@json(route('meta.capi.pageview')), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token())
        },
        keepalive: true,
        body: JSON.stringify({
            event_id: @json($pageViewEventId),
            event_source_url: window.location.href
        })
    }).catch(function() {});
});
</script>
@endif
@endif
