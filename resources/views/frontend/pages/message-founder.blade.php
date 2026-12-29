@extends('frontend.app')

@section('title', isset($founder) ? $founder->localized('name') . ' - ড্রিম ভ্যালি স্কুল' : 'বার্তা - ড্রিম ভ্যালি স্কুল')
@if(isset($founder))
@section('meta_description', \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($founder->msg_bn ?: $founder->msg ?? $founder->localized('name')))), 160, ''))
@section('og_type', 'profile')
@php
    $founderOgImg = publicStorageImageUrl($founder->image);
    $founderSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $founder->name,
        'alternateName' => $founder->name_bn ?: null,
        'jobTitle' => trim(strip_tags((string) ($founder->designation ?? 'Founder'))),
        'worksFor' => [
            '@type' => 'EducationalOrganization',
            'name' => 'Dream Valley School',
            'url' => url('/'),
        ],
    ];
    if ($founderOgImg) {
        $founderSchema['image'] = $founderOgImg;
    }
    $founderSchema = array_filter($founderSchema, fn($v) => $v !== null && $v !== '');
@endphp
@if($founderOgImg)
@section('og_image', $founderOgImg)
@endif
@section('json_ld')
<script type="application/ld+json">{!! json_encode($founderSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection
@endif

@section('page_header_title', isset($founder) ? $founder->localized('name') : 'প্রতিষ্ঠাতার বার্তা')
@section('page_header_subtitle', isset($founder) ? $founder->localized('designation') : '')
@section('page_header_icon', 'fas fa-message')

@section('content')
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">{{ $founder->localized('name') }}</h1>

                    <p class="page-header-subtitle aos-init aos-animate" data-aos="fade-right" data-aos-delay="100">

                        {{ strip_tags($founder->localized('designation')) }}
                    </p>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-message"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave Shape -->
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="#3D2316" fill-opacity="1"
                d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z">
            </path>
        </svg>
    </div>
    <!-- Main Content -->
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm mb-5">
                    <div class="card-body p-5">
                        <div class="row">
                            <div class="col-md-4 mb-4 mb-md-0 text-center">
                                <div class="text-center shadow">
                                    <img src="{{ publicStorageImageUrl($founder->image, asset('frontend/assets/img/placeholders/profile-avatar.svg')) }}" alt="{{ $founder->localized('name') }}"
                                        class="img-fluid rounded profile-image mb-3"
                                        style="max-width: 200px;object-fit:cover;height:auto;">
                                    <h4>{{ $founder->localized('name') }}</h4>
                                    @if($founder->localized('title'))
                                        {{-- <p class="text-muted">{{ $founder->localized('title') }}</p> --}}
                                    @endif
                                    <p class="text-muted mt-1" style="padding-bottom: 2rem">{{ strip_tags($founder->localized('designation')) }} <br>
                                        {{ app()->getLocale() === 'bn' ? 'ড্রিম ভ্যালি স্কুল' : 'Dream Valley School' }}
                                        <br>

                                        {{ app()->getLocale() === 'bn' ? 'চারবাটা, সুবর্ণচর, নোয়াখালী.' : 'Charbata, Subarnachar, Noakhali.' }}

                                    </p>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="message-content">
                                    @php $locale = app()->getLocale(); @endphp
                                    <div class="mb-4 text-md-start text-center">
                                        <h2>{{ $locale === 'bn' ? 'বাণী' : 'Message' }}</h2>
                                    </div>

                                    @if ($locale === 'bn')
                                        @if (!empty($founder->msg_bn))
                                            <p class="text-justify">{!! sanitizeRichHtml($founder->msg_bn) !!}</p>
                                        @elseif(!empty($founder->msg))
                                            <p class="text-justify">{!! sanitizeRichHtml($founder->msg) !!}</p>
                                        @endif
                                    @else
                                        @if (!empty($founder->msg_en))
                                            <p class="text-justify">{!! sanitizeRichHtml($founder->msg_en) !!}</p>
                                        @elseif(!empty($founder->msg))
                                            <p class="text-justify">{!! sanitizeRichHtml($founder->msg) !!}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
