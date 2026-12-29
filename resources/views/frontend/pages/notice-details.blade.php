@extends('frontend.app')

@section('title', $notice->title . ' - নোটিশ - ড্রিম ভ্যালি স্কুল')
@section('meta_description', \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($notice->content ?? $notice->title))), 160, ''))
@section('og_type', 'article')
@php
    $noticeSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $notice->title,
        'description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($notice->content ?? $notice->title))), 250, ''),
        'datePublished' => ($notice->published_at ? \Carbon\Carbon::parse($notice->published_at) : $notice->created_at)?->toAtomString(),
        'dateModified' => optional($notice->updated_at ?? $notice->created_at)->toAtomString(),
        'mainEntityOfPage' => url()->current(),
        'publisher' => [
            '@type' => 'EducationalOrganization',
            'name' => 'Dream Valley School',
            'url' => url('/'),
        ],
    ];
@endphp
@section('json_ld')
<script type="application/ld+json">{!! json_encode($noticeSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('page_header_title', 'নোটিশ বিস্তারিত')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-file-alt')

@section('content')
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">{{ app()->getLocale() === 'bn' ? 'নোটিশ' : 'Notice' }}</h1>

                    <p class="page-header-subtitle aos-init aos-animate" data-aos="fade-right" data-aos-delay="100">
                        Published on
                        {{ date('F d, Y', strtotime($notice->created_at)) }}
                    </p>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave Shape -->
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="var(--dark-color)" fill-opacity="1"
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
                                <h3 class="mb-md-0 mb-2">{{ $notice->title }}</h3>
                                <div>
                                    <span class="badge p-2 me-2" style="background-color: var(--dark-color);">
                                        <i class="fas fa-newspaper me-1"></i>
                                        {{ app()->getLocale() === 'bn' ? 'নোটিশ' : 'Notice' }}
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        Published on
                                        {{ date('F d, Y', strtotime($notice->created_at)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            <div class="post-content mb-4" id="description">
                                @php $noticeImgUrl = publicStorageImageUrl($notice->attachment_path); @endphp
                                @if ($noticeImgUrl)
                                    <p class="text-center"><img src="{{ $noticeImgUrl }}"
                                             alt="{{ $notice->title }}" class="img-fluid"><br></p>
                                @endif
                                <div>
                                    {!! sanitizeRichHtml($notice->content) !!}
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
