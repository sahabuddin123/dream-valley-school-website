@extends('frontend.app')

@section('title', isset($page) ? ($page->localized('meta_title') ?: $page->localized('title')) : 'একাডেমিক ক্যালেন্ডার (স্কুল) -  ড্রিম ভ্যালী স্কুল')

@section('page_header_title', 'একাডেমিক ক্যালেন্ডার (স্কুল)')
@section('page_header_subtitle', 'সাবস্ক্রাইব করা শিক্ষাবর্ষের অ্যাকাডেমিক ক্যালেন্ডার')
@section('page_header_icon', 'fas fa-calendar-alt')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">একাডেমিক ক্যালেন্ডার (স্কুল)</h1>
                    <p class="page-header-subtitle">সাবস্ক্রাইব করা শিক্ষাবর্ষের অ্যাকাডেমিক ক্যালেন্ডার</p>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-calendar-alt"></i>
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
                            <div class="post-content mb-4" id="description">
                                @if(isset($page) && $page->cover_image)
                                    <img src="{{ asset('storage/' . $page->cover_image) }}" class="img-fluid mb-4" alt="{{ $page->localized('title') }}">
                                @endif
                                @if(isset($page) && $page->localized('content'))
                                    {!! $page->localized('content') !!}
                                @else
                                    <div class="alert alert-secondary mb-0">একাডেমিক ক্যালেন্ডার দ্রুত আপলোড করা হবে।</div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-md-6 d-flex align-items-center">
                                    <button onclick="history.go(-1)" class="btn text-light" style="background-color: var(--dark-color);">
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
