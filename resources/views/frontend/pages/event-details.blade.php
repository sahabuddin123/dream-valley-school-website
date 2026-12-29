@extends('frontend.app')

@section('title', $event->localized('title') . ' - ড্রিম ভ্যালি স্কুল')
@section('meta_description', \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($event->localized('msg') ?? $event->localized('title')))), 160, ''))
@section('og_type', 'article')
@php
    $eventOgImg = publicStorageImageUrl($event->eventImage);
    $eventSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $event->title,
        'description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($event->msg_bn ?: $event->msg ?? $event->title))), 250, ''),
        'startDate' => $event->eventDate ? \Carbon\Carbon::parse($event->eventDate)->toAtomString() : optional($event->created_at)->toAtomString(),
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'location' => [
            '@type' => 'Place',
            'name' => 'Dream Valley School',
            'address' => 'Charbata, Subarnachar, Noakhali, Bangladesh',
        ],
        'organizer' => [
            '@type' => 'EducationalOrganization',
            'name' => 'Dream Valley School',
            'url' => url('/'),
        ],
    ];
    if ($eventOgImg) {
        $eventSchema['image'] = [$eventOgImg];
    }
@endphp
@if($eventOgImg)
@section('og_image', $eventOgImg)
@endif
@section('json_ld')
<script type="application/ld+json">{!! json_encode($eventSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('content')
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">ইভেন্ট</h1>

                    <p class="page-header-subtitle aos-init aos-animate" data-aos="fade-right" data-aos-delay="100">
                        Published on
                        {{ date('F d, Y', strtotime($event->created_at)) }}
                    </p>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="{{$event->iconName}}"></i>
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
    <section class="section bg-light mt-5 pt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <div class="d-md-flex justify-content-between align-items-center">
                                <h3 class="mb-md-0 mb-2">{{ $event->localized('title') }}</h3>
                                <div>
                                    <span class="badge p-2 me-2" style="background-color: var(--dark-color);">
                                        <i class="{{ optional($event->category)->iconName ?: 'fas fa-newspaper' }} me-1"></i>
                                        {{ optional($event->category)->localized('categoryName') }}
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ date('F d, Y', strtotime($event->eventDate)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            <div class="post-content mb-4" id="description">
                                @php $eventImgUrl = publicStorageImageUrl($event->eventImage); @endphp
                                @if ($eventImgUrl)
                                    <p class="text-center"><img src="{{ $eventImgUrl }}"
                                             alt="{{ $event->localized('title') }}" class="img-fluid rounded"><br></p>
                                @endif
                                <div>
                                    {!! sanitizeRichHtml($event->localized('msg')) !!}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 d-flex align-items-center">
                                    <button onclick="history.go(-1)" class="btn text-light"
                                        style="background-color: var(--dark-color);">
                                        <i class="fas fa-arrow-left me-2"></i> Back
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
