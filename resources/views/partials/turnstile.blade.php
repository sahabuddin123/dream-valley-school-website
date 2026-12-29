@php
    $turnstile = getTurnstileConfig();
@endphp
@if($turnstile['enabled'])
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
    <div class="mb-3">
        <div class="cf-turnstile" data-sitekey="{{ $turnstile['site_key'] }}" data-theme="{{ $theme ?? 'light' }}"></div>
        @error('cf-turnstile-response')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
@endif
