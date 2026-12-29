@extends('frontend.app')

@section('title', isset($page) ? ($page->localized('meta_title') ?: $page->localized('title')) : 'ক্লাস রুটিন - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', isset($page) ? $page->localized('title') : 'ক্লাস রুটিন')
@section('page_header_subtitle', isset($page) ? $page->localized('excerpt') : '')
@section('page_header_icon', 'fas fa-calendar-alt')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">{{ $page->localized('title') }}</h1>
                    @if($page->localized('excerpt'))
                        <p class="page-header-subtitle">{{ $page->localized('excerpt') }}</p>
                    @endif
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="#3D2316" fill-opacity="1" d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z"></path>
        </svg>
    </div>

    <section class="section bg-light my-5 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4 p-md-5">
                            @if(isset($page) && $page->localized('content'))
                                <div class="post-content mb-4">{!! sanitizeRichHtml($page->localized('content')) !!}</div>
                            @endif

                            @php $locale = app()->getLocale(); @endphp
                            <h2 class="mb-4 border-bottom pb-2">{{ $locale === 'bn' ? 'ক্লাস রুটিন' : 'Class Routines' }}</h2>

                            <div class="row g-4">
                                @forelse($routines as $routine)
                                    <div class="col-md-6 col-sm-6">
                                        <div class="department-item text-center p-4 h-100 cursor-pointer" onclick="location.href='{{ route('class-routine-details', $routine->id) }}'">
                                            <div class="club-logo mb-1">
                                                <img src="{{ asset('/storage/uploads/settings/'.$settings['logo_light']) }}" alt="">
                                            </div>
                                            <div class="department-title text-muted small mb-1">{{ $locale === 'bn' ? 'রুটিন' : 'Routine' }}</div>
                                            <h3 class="department-name h5 mb-0">{{ $routine->localized('title') ?? $routine->title ?? $routine->title_en }}</h3>
                                            @if($routine->localized('excerpt'))
                                                <p class="small text-muted mt-2">{{ Illuminate\Support\Str::limit(strip_tags($routine->localized('excerpt')), 100) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-info">{{ $locale === 'bn' ? 'কোন ক্লাস রুটিন পাওয়া যায় নি। পরে আবার চেক করুন।' : 'No class routines are available yet. Please check back later.' }}</div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
