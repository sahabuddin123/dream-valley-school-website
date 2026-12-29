@extends('frontend.app')

@section('title', 'শিক্ষকদের তথ্য - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', 'শিক্ষকদের তথ্য')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-users')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">শিক্ষকদের তথ্য</h1>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left" data-aos-delay="300">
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
                                <h3 class="mb-md-0 mb-2">শিক্ষকদের তথ্য</h3>
                                <div>
                                    <span class="badge bg-primary p-2 me-2">
                                        <i class="fas fa-users me-1"></i>
                                    </span>
                                    <span class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ now()->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            @if($teachers->count())
                                <div class="row g-4 mt-4">
                                    @foreach($teachers as $teacher)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card h-100 shadow-sm border-0">
                                                <div class="card-body text-center p-4">
                                                    <div class="mb-3">
                                                        @php $teacherImgUrl = publicStorageImageUrl($teacher->image); @endphp
                                                        @if($teacherImgUrl)
                                                            <img src="{{ $teacherImgUrl }}" alt="{{ $teacher->name }}" class="img-fluid rounded-3 shadow-sm" style="width: 160px; height: 180px; object-fit: cover; object-position: top;">
                                                        @else
                                                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 160px; height: 180px;">
                                                                <i class="fas fa-user fa-2x text-secondary"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <h5 class="mb-1">{{ $teacher->name }}</h5>
                                                    <p class="text-muted small mb-1">{{ $teacher->designation }}</p>
                                                    @if($teacher->subject)
                                                        <p class="text-primary small mb-3">{{ $teacher->subject }}</p>
                                                    @endif
                                                    <a href="{{ route('teacher-single', $teacher->id) }}" class="btn btn-sm btn-outline-primary mt-3">
                                                        <i class="fas fa-eye me-1"></i> View Profile
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">No teachers found.</div>
                            @endif

                            <div class="row">
                                <div class="col-md-6 d-flex align-items-center">
                                    <button onclick="history.go(-1)" class="btn btn-outline-primary">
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
