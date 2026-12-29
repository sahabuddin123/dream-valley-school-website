@extends('frontend.app')

@section('title', isset($page) ? ($page->localized('meta_title') ?: $page->localized('title')) : 'গভর্নিং বডি -  ড্রিম ভ্যালী স্কুল')

@section('page_header_title', isset($page) ? $page->localized('title') : 'গভর্নিং বডি')
@section('page_header_subtitle', isset($page) ? $page->localized('excerpt') : '')
@section('page_header_icon', 'fas fa-landmark')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">{{ $page->localized('title') }}</h1>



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
            <path fill="#3D2316" fill-opacity="1"
                d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z">
            </path>
        </svg>
    </div>
    <!-- History Section -->
    <section class="section bg-light my-5 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <div class="d-md-flex justify-content-between align-items-center">
                                <h3 class="mb-md-0 mb-2">{{ $page->localized('title') }}</h3>
                                <div>
                                    <span class="badge bg-primary p-2 me-2">
                                        <i class="fas fa-newspaper me-1"></i>
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        Jun 24, 2026
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">

                            <div class="post-content mb-4" id="description">
                                @if(isset($page) && $page->cover_image)
                                    <img src="{{ asset('storage/' . $page->cover_image) }}" class="img-fluid mb-4" alt="{{ $page->localized('title') }}">
                                @endif

                                @if(isset($page) && $page->localized('content'))
                                    {!! $page->localized('content') !!}
                                @else
                                    <p style="margin-right: 0px; margin-bottom: 0px; margin-left: 0px; background: transparent; padding: 0px; border: 0px; outline: 0px; vertical-align: top; text-align: justify; word-break: break-word; color: rgb(33, 37, 41);">
                                        <img src="" style="width: 835px;" data-filename="govorning body 2024-25.PNG"><br></p>
                                @endif
                            </div>

                            @if(isset($founders) && $founders->count())
                                <div class="row g-4 mt-4">
                                    @foreach($founders as $founder)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card h-100 shadow-sm border-0">
                                                <div class="card-body text-center p-4">
                                                    <div class="mb-3">
                                                        @if($founder->image)
                                                            <img src="{{ asset('storage/'.$founder->image) }}" alt="{{ $founder->localized('name') }}" class="img-fluid" style="height: 200px;">
                                                        @else
                                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 130px; height: 130px;">
                                                                <i class="fas fa-user fa-2x text-secondary"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <h5 class="mb-1">{{ $founder->localized('name') }}</h5>
                                                    <p class="text-muted small mb-1">{{ $founder->localized('designation') }}</p>
                                                    <p class="text-primary small mb-3">{{ $founder->localized('title') }}</p>
                                                    <a href="{{ route('message-founder', $founder->id) }}" class="btn btn-sm btn-outline-primary mt-3">
                                                        <i class="fas fa-envelope-open-text me-1"></i> Message
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6 d-flex align-items-center">
                                    <button onclick="history.go(-1)" class="btn btn-outline-primary">
                                        <i class="fas fa-arrow-left me-2"></i> Back
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white p-4">
                            <div class="row">
                                <div class="col-md-6 d-flex justify-content-md-end mt-3 mt-md-0">
                                    <div class="d-flex align-items-center">
                                        <span class="me-3">Share:</span>

                                        <a href="https://www.facebook.com/sharer/sharer.php?u=" target="_blank"
                                            class="btn btn-outline-primary btn-sm me-2" title="Share on Facebook">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>

                                        <a href="https://twitter.com/intent/tweet?url=&amp;text=" target="_blank"
                                            class="btn btn-outline-info btn-sm me-2" title="Share on Twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>

                                        <a href="https://api.whatsapp.com/send?text=" target="_blank"
                                            class="btn btn-outline-success btn-sm me-2" title="Share on WhatsApp">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
