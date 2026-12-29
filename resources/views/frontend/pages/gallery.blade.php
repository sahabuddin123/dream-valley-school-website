@extends('frontend.app')

@section('title', 'গ্যালারি - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', 'গ্যালারি')
@section('page_header_subtitle', 'Explore our memorable moments through photos.')
@section('page_header_icon', 'fas fa-images')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">গ্যালারি</h1>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
            </div>
        </div>
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="var(--dark-color)" fill-opacity="1" d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z"></path>
        </svg>
    </div>

    <section class="section bg-light my-5 py-5">
        <div class="container">
            <div class="row g-4">
                @foreach ($gallery as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="card gallery-category-card h-100 shadow-sm">
                            <img src="{{ asset('storage/'.$item->featured_image) }}" class="card-img-top" alt="{{ $item->title }}"
                                style="height: 220px; object-fit: cover;">
                            <div class="card-body">
                                <h4 class="card-title">{{ $item->title }}</h4>
                                <p class="card-text text-muted mb-3"><i class="fas fa-images me-2"></i> {{ $item->albums->count() }} Photo{{ $item->albums->count() !== 1 ? 's' : '' }}</p>
                                <a href="{{ route('gallery-details', $item->id) }}" class="btn btn-outline-primary">View Album</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
