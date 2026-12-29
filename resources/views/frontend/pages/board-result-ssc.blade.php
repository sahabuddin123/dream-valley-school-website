@extends('frontend.app')

@section('title', isset($page) ? ($page->localized('meta_title') ?: $page->localized('title')) : 'বোর্ড পরীক্ষার ফলাফল (SSC) - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', isset($page) ? $page->localized('title') : 'বোর্ড পরীক্ষার ফলাফল (SSC)')
@section('page_header_subtitle', isset($page) ? $page->localized('excerpt') : '')
@section('page_header_icon', 'fas fa-chart-bar')

@section('content')
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">বোর্ড পরীক্ষার ফলাফল (SSC)</h1>

                    <p class="page-header-subtitle aos-init aos-animate" data-aos="fade-right" data-aos-delay="100">
                        Published on July 28, 2025
                    </p>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave Shape -->
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70"
            preserveAspectRatio="none">
            <path fill="var(--dark-color)" fill-opacity="1"
                d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z">
            </path>
        </svg>
    </div>
    <section class="py-5">
        <div class="container">
            @if(isset($page) && $page->localized('content'))
                <div class="post-content">{!! sanitizeRichHtml($page->localized('content')) !!}</div>
            @else
                <div class="alert alert-info">এসএসসি পরীক্ষার ফলাফল এখানে পাওয়া যাবে।</div>
            @endif
        </div>
    </section>
@endsection
