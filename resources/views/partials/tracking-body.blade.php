@php
    $tracking = getTrackingConfig();
    $conversionEvent = session('tracking_conversion_event');
@endphp

{{-- Google Tag Manager (noscript) --}}
@if($tracking['gtm_active'])
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $tracking['gtm_container_id'] }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif

{{-- Browser-side Conversion Event Deduplication (Meta Pixel + GA4 + GTM dataLayer) --}}
@if(is_array($conversionEvent) && !empty($conversionEvent['event_name']))
<script>
document.addEventListener('DOMContentLoaded', function() {
    var evName = @json($conversionEvent['event_name']);
    var evId = @json($conversionEvent['event_id'] ?? null);
    var evData = @json($conversionEvent['custom_data'] ?? []);
    if (typeof window.fbq === 'function') {
        window.fbq('track', evName, evData, evId ? { eventID: evId } : {});
    }
    if (typeof window.gtag === 'function') {
        window.gtag('event', evName.toLowerCase(), evData);
    }
    if (Array.isArray(window.dataLayer)) {
        window.dataLayer.push(Object.assign({ event: evName, event_id: evId }, evData));
    }
});
</script>
@endif
