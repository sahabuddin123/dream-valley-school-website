@extends('frontend.app')

@section('title', isset($teacher) ? $teacher->name . ' - ড্রিম ভ্যালি স্কুল' : 'স্টাফ বিস্তারিত - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', isset($teacher) ? $teacher->name : 'স্টাফ বিস্তারিত')
@section('page_header_subtitle', isset($teacher) ? ($teacher->designation . ', ' . $teacher->title) : '')
@section('page_header_icon', 'fas fa-users')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">{{ isset($teacher) ? $teacher->name : 'স্টাফ বিস্তারিত' }}</h1>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-users"></i>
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
                        <div class="card-header bg-white py-3">
                            <div class="d-md-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-md-0 mb-2">{{ $teacher->name ?? 'নাম পাওয়া যায়নি' }}</h3>
                                    <p class="text-muted mb-0">{{ $teacher->designation ?? '' }}{{ isset($teacher) && $teacher->designation && $teacher->title ? ', ' : '' }}{{ $teacher->title ?? '' }}</p>
                                </div>
                                <div>
                                    <span class="badge bg-primary p-2 me-2">
                                        <i class="fas fa-user-graduate me-1"></i>
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ now()->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            <div class="row align-items-center">
                                <div class="col-md-5 text-center mb-4 mb-md-0">
                                    @php $staffImgUrl = isset($teacher) ? publicStorageImageUrl($teacher->image) : null; @endphp
                                    @if($staffImgUrl)
                                        <img src="{{ $staffImgUrl }}" alt="{{ $teacher->name }}" class="img-fluid rounded shadow" style="max-width: 250px;">
                                    @else
                                        <div class="bg-light rounded shadow d-flex align-items-center justify-content-center" style="width: 250px; height: 250px; margin: auto;">
                                            <i class="fas fa-user fa-3x text-secondary"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-7">
                                    <div class="mb-4">
                                        <h4 style="color: var(--primary-color);">{{ $teacher->name ?? 'নাম নেই' }}</h4>
                                        <p class="text-muted mb-2">{{ $teacher->designation ?? '' }}</p>
                                        @if(isset($teacher) && $teacher->subject)
                                            <p class="mb-2"><strong>বিষয়:</strong> {{ $teacher->subject }}</p>
                                        @endif
                                        @if(isset($teacher) && $teacher->email)
                                            <div class="faculty-contact d-flex align-items-center mb-2">
                                                <i class="fas fa-envelope me-2" style="color: var(--primary-color);"></i>
                                                <span>{{ $teacher->email }}</span>
                                            </div>
                                        @endif
                                        @if(isset($teacher) && $teacher->phone)
                                            <div class="faculty-contact d-flex align-items-center mb-2">
                                                <i class="fas fa-phone me-2" style="color: var(--primary-color);"></i>
                                                <span>{{ $teacher->phone }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white p-4">
                            <div class="p-4" style="background-color: #f8f9fa;">
                                <h4 style="color: var(--primary-color);">বার্তা</h4>
                                <p class="mt-3" style="text-align: justify;">
                                    {!! sanitizeRichHtml($teacher->msg ?? 'মেসেজ নেই') !!}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-start">
                        <button onclick="history.go(-1)" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i> Back
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
