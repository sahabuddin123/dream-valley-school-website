@extends('frontend.app')

@section('title', 'গ্যালারি বিস্তারিত -  ড্রিম ভ্যালী স্কুল')

@section('content')
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">গ্যালারি বিস্তারিত</h1>

                    <p class="page-header-subtitle aos-init aos-animate" data-aos="fade-right" data-aos-delay="100">

                        Explore our memorable moments through photos.

                    </p>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-images"></i>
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
    <!-- Gallery Section -->
     <section class="gallery-section py-5">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-images"></i> গ্যালারি বিস্তারিত</h2>
                <p>Explore moments captured at our school</p>
            </div>
            <!-- Gallery Filter -->

            <!-- Gallery Grid -->
            <div class="row g-4 gallery-container">
                <!-- Campus Images -->
                {{-- @dd($albums) --}}
                @foreach ($albums as $album)
                    <div class="col-sm-6 col-md-4 col-lg-3 gallery-item campus">
                        <a href="{{ asset('storage/'.$album->image) }}" class="gallery-popup" title="{{ $album->title }}">
                            <div class="gallery-card">
                                <img src="{{ asset('storage/'.$album->image) }}" alt="{{ $album->title }}" class="img-fluid">
                                <div class="gallery-overlay">
                                    <div class="gallery-info">
                                        <h5>{{ $album->title }}</h5>
                                        <p>{{ $album->gallery->title }}</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
                <!-- Add more images as needed -->
            </div>

        </div>
    </section>

@endsection
