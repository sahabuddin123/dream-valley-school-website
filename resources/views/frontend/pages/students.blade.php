@extends('frontend.app')

@section('title', isset($page) ? ($page->localized('meta_title') ?: $page->localized('title')) : 'শিক্ষার্থীর তথ্য - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', isset($page) ? $page->localized('title') : 'শিক্ষার্থীর তথ্য')
@section('page_header_subtitle', isset($page) ? $page->localized('excerpt') : '')
@section('page_header_icon', 'fas fa-graduation-cap')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">{{ isset($page) ? $page->localized('title') : 'শিক্ষার্থীর তথ্য' }}</h1>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
            </div>
        </div>
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="var(--dark-color)" fill-opacity="1" d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z"></path>
        </svg>
    </div>
    <section class="section my-5 py-5">
        <div class="container">
            @if(isset($page) && $page->localized('content'))
                <div class="card shadow-sm mb-5">
                    <div class="card-body p-4 p-md-5">
                        <div class="post-content" id="description">
                            {!! sanitizeRichHtml($page->localized('content')) !!}
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                @foreach($departments ?? [] as $department)
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('student-details', ['id' => $department['slug']]) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm border-0 hover-border-primary">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $department['title'] }}</h5>
                                    <p class="card-text text-muted">{{ $department['description'] }}</p>
                                </div>
                                <div class="card-footer bg-white border-0">
                                    <span class="btn btn-sm btn-primary">বিভাগ দেখুন</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
