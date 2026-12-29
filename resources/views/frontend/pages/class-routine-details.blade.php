@extends('frontend.app')

@section('title', isset($routine) ? ($routine->localized('title') ?: $routine->title ?? 'ক্লাস রুটিন বিস্তারিত') : 'ক্লাস রুটিন বিস্তারিত - ড্রিম ভ্যালি স্কুল')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">{{ $routine->localized('title') ?? $routine->title }}</h1>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-file-alt text-muted"></i>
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
    <!-- History Section -->
    <section class="section bg-light pt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <div class="d-md-flex justify-content-between align-items-center">
                                <h3 class="mb-md-0 mb-2">{{ $routine->localized('title') ?? $routine->title }}</h3>
                                <div>
                                    <span class="badge bg-primary p-2 me-2">
                                        <i class="fas fa-newspaper me-1"></i>
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $routine->created_at?->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            @if($routine->hasFile())
                                <div class="post-pdf mt-4 pt-3 border-top">
                                    <div class="pdf-embed mt-3">
                                        @php
                                            $fileUrl = $routine->getFileUrl();
                                            $extension = strtolower(pathinfo($fileUrl, PATHINFO_EXTENSION));
                                        @endphp

                                        @if(in_array($extension, ['pdf']))
                                            <div class="ratio" style="--bs-aspect-ratio: 141.42%;">
                                                <iframe src="{{ $fileUrl }}" class="rounded border" style="min-height: 600px;"></iframe>
                                            </div>
                                        @elseif(in_array($extension, ['jpg','jpeg','png']))
                                            <img src="{{ $fileUrl }}" class="img-fluid rounded" alt="{{ $routine->localized('title') ?? $routine->title }}">
                                        @else
                                            <div class="alert alert-info">Routine file is available: <a href="{{ $fileUrl }}" target="_blank">Download</a></div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if($routine->localized('content'))
                                <div class="post-content mt-4">{!! sanitizeRichHtml($routine->localized('content')) !!}</div>
                            @endif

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
