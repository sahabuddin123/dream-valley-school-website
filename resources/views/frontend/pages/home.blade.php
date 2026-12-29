@extends('frontend.app')

@section('title', 'হোম - ড্রিম ভ্যালি স্কুল')

@section('content')
    @php
        $settings = $settings ?? getSiteSettings();
    @endphp
    <!-- Hero Section -->
    <section class="hero-section">
        <video autoplay muted loop>
            @php $videoFile = $settings['default_video'] ?? null; @endphp
            <source src="{{ $videoFile ? Storage::url('uploads/settings/' . $videoFile) : asset('frontend/assets/videos/school.mp4') }}" type="video/mp4">
        </video>
        <div class="hero-overlay">
            <h1>{{ $settings['app_name'] ?? 'ড্রিম ভ্যালি স্কুল' }}</h1>
            <p class="subtitle"> {{ app()->getLocale() === 'bn' ? 'চরবাটা, সুবর্ণচর, নোয়াখালী' : 'Charbata, Subarnachar, Noakhali' }}</p>
            <p class="subtitle" style="font-size: 1rem; margin-bottom: 30px;">{{ strip_tags($settings['site_tagline'] ?? 'যেখানে স্বপ্ন ডানা মেলে।') }}</p>
            <div class="btn-group">
                <a href="{{ route('admission') }}" class="btn btn-primary-hero"><i class="fas fa-pen-fancy"></i> 
                    {{ app()->getLocale() === 'bn' ? 'ভর্তির জন্য আবেদন করুন' : 'Apply for Admission' }}
                    </a>
                <a href="{{ route('history') }}" class="btn btn-outline-light-custom"><i class="fas fa-book-open"></i>
                    {{ app()->getLocale() === 'bn' ? 'আমাদের ইতিহাস' : 'Our History' }}</a>
            </div>
        </div>
    </section>

    <!-- Highlighted Buttons -->
    <section class="highlighted-buttons">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('notice') }}" class="btn-highlight btn-blue"><i class="fas fa-bullhorn"></i> 
                        {{ app()->getLocale() === 'bn' ? 'সর্বশেষ নোটিশ' : 'Latest Notice' }}</a>
                </div>
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('academic-result-school') }}" class="btn-highlight btn-green"><i
                            class="fas fa-check-circle"></i> {{ app()->getLocale() === 'bn' ? 'পরীক্ষার ফলাফল' : 'Exam Results' }}</a>
                </div>
                                <div class="col-md-6 col-lg-3">
                                        <a href="{{ route('admission') }}" class="btn-highlight btn-orange"><i class="fas fa-edit"></i>
                                                {{ app()->getLocale() === 'bn' ? 'অনলাইনে আবেদন' : 'Online Application' }}</a>
                                </div>
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('career') }}" class="btn-highlight btn-red"><i class="fas fa-user-graduate"></i>
                        {{ app()->getLocale() === 'bn' ? 'ক্যারিয়ার পোর্টাল' : 'Career Portal' }}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Slider and Notice Board -->
    <section class="slider-notice-section">
        <div class="container">
            <div class="row g-4">
                <!-- Slider -->
                <div class="col-lg-8">
                    <div class="slider-container">
                        <div class="owl-carousel owl-theme" id="homeSlider">
                            @foreach ($sliders as $item)
                                <div class="item">
                                    <img src="{{ publicStorageImageUrl($item->image, asset('frontend/assets/img/placeholders/event-placeholder.svg')) }}" alt="{{ $item->title }}">
                                    <div class="slider-caption">
                                        <h5>{{ $item->title }}</h5>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Notice Board -->
                <div class="col-lg-4">
                    <div class="notice-board">
                        <h3><i class="fas fa-clipboard-list"></i> {{ app()->getLocale() === 'bn' ? 'নোটিশ বোর্ড' : 'Notice Board' }}</h3>
                        <marquee behavior="scroll" direction="up" scrollamount="3" scrolldelay="60"
                            onmouseover="this.stop();" onmouseout="this.start();">
                            @foreach ($notices as $notice)
                                <div class="notice-item">
                                    <div class="notice-date">
                                        @php
                                            $publish = date('M, d', strtotime($notice->published_at));

                                        @endphp
                                        {{ $publish }}
                                    </div>
                                    <a href="{{ route('notice-details', $notice->id) }}"
                                        class="notice-title">{{ $notice->title }}</a>
                                </div>
                            @endforeach
                        </marquee>
                        <button class="btn btn-primary w-100 mt-4"
                            style="background-color: var(--primary-color); border: none;"
                            onclick="location.href = '{{ route('notice') }}'">
                            <i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'সকল নোটিশ দেখুন' : 'View All Notices' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Messages -->
    <section class="leadership-section">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-comments"></i> {{ app()->getLocale() === 'bn' ? 'নেতৃত্বের বার্তা' : 'Messages from Leadership' }}</h2>
            </div>
            <!-- Main Leaders -->
            <div class="row g-4 justify-content-center">
                @foreach ($founders as $founder)
                    <div class="col-lg-6 aos-init aos-animate" data-aos="fade-left" data-aos-delay="200">
                        <div class="d-flex flex-column">
                            <div class="flex-grow-1 mb-3">
                                <div class="card border-0 shadow-sm h-100"
                                    style="border-left: 4px solid var(--primary-color) !important;">
                                    <div class="card-body py-3">
                                        <div class="row align-items-center g-0">
                                            <div class="col-md-5 mb-md-0 text-center text-md-start">
                                                <img src="{{ publicStorageImageUrl($founder->image, asset('frontend/assets/img/placeholders/profile-avatar.svg')) }}"
                                                    alt="{{ $founder->localized('name') }}" class="shadow rounded" width="90%"
                                                    height="auto" style="max-width:200px; max-height:240px; object-fit:cover;">
                                            </div>
                                            <div class="col-md-7">
                                                <div class="ps-md-3 founder-text">
                                                    <div class="justify-content-between align-items-center mb-1 ">
                                                        <h5 class="mb-0" style="color: var(--primary-color);">
                                                           {{ $founder->localized('name') }}
                                                        </h5>
                                                        <span class="badge rounded-pill fs-7 px-2 py-1"
                                                            style="background-color: var(--primary-color);">{{ strip_tags($founder->localized('designation')) }}</span>
                                                    </div>

                                                    {{-- <p class="message-text mb-2 small">{!! $founder->designation !!}</p> --}}
                                                    <a href="{{ route('message-founder', $founder->id) }}"
                                                        class="btn btn-sm"
                                                        style="background-color: #d88c09; color: white;">
                                                        {{ app()->getLocale() === 'bn' ? 'পুরো মেসেজটি পড়ুন' : 'Read Full Message' }}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            @if(isset($teachers) && $teachers->count())
            <!-- Our Teachers -->
            <div class="section-title mt-5">
                <h2><i class="fas fa-chalkboard-user"></i> {{ app()->getLocale() === 'bn' ? 'আমাদের শিক্ষকবৃন্দ' : 'Our Teachers' }}</h2>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($teachers as $teacher)
                <div class="col-lg-3 col-md-6 mb-4 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-3">
                            <div class="position-relative mb-3 mx-auto" style="width: 150px; height: 150px;">
                                <img src="{{ publicStorageImageUrl($teacher->image, asset('frontend/assets/img/placeholders/profile-avatar.svg')) }}" alt="{{ $teacher->name }}"
                                    class="img-fluid shadow rounded"
                                    style="width: 100%; height: 100%; object-fit: cover; object-position: top;">
                            </div>
                            <h5 style="color: var(--primary-color);">{{ $teacher->name }}</h5>
                            <p class="text-muted small mb-2">{{ $teacher->designation }}</p>
                            {{-- <p class="small mb-3">{{ $teacher->title }} </p> --}}
                            <a href="{{ route('teacher-single', $teacher->id) }}" class="btn btn-sm w-100"
                                style="background-color: var(--primary-color); color: white;">{{ app()->getLocale() === 'bn' ? 'পুরো মেসেজটি পড়ুন' : 'Read Full Message' }}</a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            @endif
        </div>
    </section>
   @php
        $settings = $settings ?? getSiteSettings();
    @endphp
    <!-- Welcome Section -->
    <section class="welcome-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <div class="section-title">
                        <h2><i class="fas fa-hands-praying"></i> {{ $settings['welcome_title'] ?? '' }}</h2>
                    </div>
                    <p class="text-justify pr-4">{{ $settings['welcome_description'] ?? '' }}</p>
                    <a href="{{ route($settings['welcome_button_link'] ?? 'about') }}" class="btn"
                        style="background-color: var(--primary-color); color: white; border: none;">
                        <i class="fas fa-arrow-right"></i> {{ $settings['welcome_button_text'] ?? '' }}
                    </a>
                </div>
                <div class="col-lg-6 mb-4">
                    @php $welcomeImgUrl = !empty($settings['welcome_image']) ? publicStorageImageUrl('uploads/settings/' . $settings['welcome_image']) : null; @endphp
                    @if($welcomeImgUrl)
                        <img src="{{ $welcomeImgUrl }}" alt="Welcome" class="img-fluid" style="border-radius: 8px;">
                    @else
                        {{-- <img src="{{ asset('frontend/assets/img/slider/02.png') }}" alt="Welcome" class="img-fluid" style="border-radius: 8px;"> --}}
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- News & Events -->
    <section class="news-section">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-newspaper"></i> {{ app()->getLocale() === 'bn' ? 'সর্বশেষ ইভেন্ট' : 'Latest Events' }}</h2>
                <p> {{ app()->getLocale() === 'bn' ? 'আমাদের স্কুলের সর্বশেষ ইভেন্ট সম্পর্কে অবহিত থাকুন।' : 'Stay informed about the latest events at our school.' }}</p>
            </div>
            <div class="category-filter">
                <button class="btn btn-primary filter-btn" data-category="all"
                    style="background-color: var(--primary-color); border: none;">{{ app()->getLocale() === 'bn' ? 'সব' : 'All' }}</button>
                @foreach ($events->pluck('category')->filter()->unique('id') as $cat)
                    <button class="btn btn-outline-secondary filter-btn"
                        data-category="eventdata{{ $cat->id }}">{{ $cat->localized('categoryName') }}</button>
                @endforeach

            </div>

            <div class="news-slider row" id="newsCardsContainer">
                @foreach ($events as $event)
                    <div class="col-md-6 col-lg-4 mb-4 news-item" data-category="eventdata{{ $event->category_id }}">
                        <div class="news-card">
                            <img src="{{ publicStorageImageUrl($event->eventImage, asset('frontend/assets/img/placeholders/event-placeholder.svg')) }}" alt="{{ $event->title }}">
                            <div class="news-card-body">
                                <span class="news-category"><i class="{{ $event->category->iconName }}"></i>
                                    {{ $event->category->localized('categoryName') }}</span>
                                <h4><i class="{{ $event->iconName }}"></i> {{ $event->title }}</h4>
                                <small class="text-muted"><i class="fas fa-calendar"></i>
                                    {{ date('F d, Y h:i A', strtotime($event->eventDate)) }}</small>
                                <br><br>
                                <a href="{{ route('event-details', $event->id) }}" class="read-more"><i
                                        class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'ইভেন্ট বিস্তারিত' : 'Event Details' }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('events') }}" class="btn"
                    style="background-color: var(--primary-color); color: white; border: none; padding: 12px 40px; font-weight: 600;">
                    <i class="fas fa-arrow-right"></i> {{ app()->getLocale() === 'bn' ? 'আরো ইভেন্ট দেখুন' : 'View More Events' }}
                </a>
            </div>
        </div>
    </section>
    <!-- Video Gallery -->
    <section class="video-gallery-section py-5">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-video"></i> {{ app()->getLocale() === 'bn' ? 'ভিডিও গ্যালারী' : 'Video Gallery' }}</h2>
                <p> {{ app()->getLocale() === 'bn' ? 'আমাদের ভিডিও গ্যালারী থেকে সাম্প্রতিক ভিডিওগুলো দেখুন।' : 'Browse our video gallery for recent videos.' }}</p>
            </div>
            <style>
                /* Fixed thumbnail height and cover behavior */
                .video-gallery-section .video-card .position-relative { overflow: hidden; height: 230px; }
                .video-gallery-section .video-card .card-img-top { height: 100%; width: 100%; object-fit: cover; display: block; }
                @media (max-width: 768px) {
                    .video-gallery-section .video-card .position-relative { height: 180px; }
                }

                /* Play button animation */
                .video-gallery-section .video-card .btn-play {
                    position: absolute;
                    left: 50%;
                    top: 50%;
                    transform: translate(-50%, -50%) scale(1) !important;
                    background-color: var(--primary-color) !important;
                    border: none;
                    color: #fff;
                    border-radius: 50%;
                    width: 56px;
                    height: 56px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 2;
                    box-shadow: 0 6px 18px rgba(0,0,0,0.18);
                    cursor: pointer;
                    animation: pulse 2000ms infinite;
                }

                .video-gallery-section .video-card .btn-play i{ position: relative; z-index: 3; }

                .video-gallery-section .video-card .btn-play::before{
                    content: '';
                    position: absolute;
                    left: 50%;
                    top: 50%;
                    transform: translate(-50%, -50%) scale(1);
                    width: 56px;
                    height: 56px;
                    border-radius: 50%;
                    z-index: 1;
                    background: var(--secondary-color);
                    opacity: 0.32;
                    transition: opacity .2s ease;
                    animation: ring 1800ms infinite;
                }

                .video-gallery-section .video-card .btn-play:hover{
                    transform: translate(-50%, -50%) scale(1.08) !important;
                    animation-play-state: paused;
                }

                @keyframes pulse{
                    0%{ transform: translate(-50%, -50%) scale(1); }
                    50%{ transform: translate(-50%, -50%) scale(1.06); }
                    100%{ transform: translate(-50%, -50%) scale(1); }
                }

                @keyframes ring{
                    0%{ transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
                    70%{ transform: translate(-50%, -50%) scale(2.2); opacity: 0; }
                    100%{ transform: translate(-50%, -50%) scale(2.2); opacity: 0; }
                }
            </style>
            <div class="row g-3">
                @foreach($videos ?? [] as $video)
                    @php
                        $thumb = $video->thumbnail ? publicStorageImageUrl($video->thumbnail) : null;
                        if (!$thumb) {
                            preg_match('/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]+)/', $video->youtube_url ?? '', $m);
                            $ytid = $m[1] ?? null;
                            $thumb = $ytid ? 'https://img.youtube.com/vi/'.$ytid.'/hqdefault.jpg' : asset('frontend/assets/img/placeholders/event-placeholder.svg');
                        }
                    @endphp
                    <div class="col-sm-6 col-md-4 col-lg-4">
                        <div class="card video-card shadow-sm">
                            <div class="position-relative">
                                <img src="{{ $thumb }}" class="card-img-top" alt="{{ $video->title }}">
                                <button class="btn btn-play" data-youtube-url="{{ $video->youtube_url }}" style="position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);background-color: rgba(0,0,0,0.6);border:none;color:white;border-radius:50%;width:56px;height:56px;"><i class="fas fa-play"></i></button>
                            </div>
                            <div class="card-body p-2">
                                <h6 class="mb-0" style="font-size:0.95rem">{{ $video->title }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    
        <!-- Video Modal (custom player popup using Plyr) -->
        <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
              <div class="modal-body p-0 position-relative">
                <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal" style="right:10px;top:10px;color:white;z-index:1051"></button>
                                <div id="playerContainer" class="p-0"></div>
              </div>
            </div>
          </div>
        </div>

        @push('scripts')
        <script>
            (function(){
                var playerInstance = null;
                var modalEl = document.getElementById('videoModal');
                var bsModal = null;

                function getYouTubeId(url){
                    if(!url) return null;
                    var m = url.match(/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]+)/);
                    return m && m[1] ? m[1] : null;
                }

                function buildSrc(id){
                    var origin = window.location.origin;
                    // Do not force autoplay in iframe src to avoid playback policy errors; let Plyr handle play.
                    return 'https://www.youtube.com/embed/' + id + '?rel=0&modestbranding=1&iv_load_policy=3&enablejsapi=1&origin=' + encodeURIComponent(origin);
                }

                document.addEventListener('DOMContentLoaded', function(){
                    document.querySelectorAll('.btn-play').forEach(function(btn){
                        btn.addEventListener('click', function(e){
                            var url = btn.getAttribute('data-youtube-url');
                            var id = getYouTubeId(url);
                            if(!id) return;

                            var container = document.getElementById('playerContainer');
                            // inject Plyr iframe wrapper
                            container.innerHTML = '<div class="plyr__video-embed" id="playerEmbed">'
                                + '<iframe src="' + buildSrc(id) + '" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>'
                                + '</div>';

                            function initPlyr(){
                                try {
                                    playerInstance = new Plyr('#playerEmbed', {
                                        controls: ['play', 'progress', 'current-time', 'mute', 'volume', 'settings', 'fullscreen'],
                                        autoplay: false,
                                        keyboard: { focused: true, global: true }
                                    });

                                    // Open-on-YouTube fallback removed per request

                                    // keyboard controls: volume up/down and space play/pause
                                    var keyHandler = function(e){
                                        if(!playerInstance) return;
                                        if(e.code === 'ArrowUp'){
                                            e.preventDefault();
                                            var v = Math.min(1, (playerInstance.volume || 0) + 0.1);
                                            playerInstance.volume = v;
                                        } else if(e.code === 'ArrowDown'){
                                            e.preventDefault();
                                            var v = Math.max(0, (playerInstance.volume || 0) - 0.1);
                                            playerInstance.volume = v;
                                        } else if(e.code === 'Space'){
                                            e.preventDefault();
                                            if(playerInstance.playing) playerInstance.pause(); else playerInstance.play();
                                        }
                                    };

                                    document.addEventListener('keydown', keyHandler);
                                    // remove listener when modal closed
                                    modalEl.addEventListener('hidden.bs.modal', function(){
                                        try { document.removeEventListener('keydown', keyHandler); } catch(e){}
                                    }, { once: true });

                                    // handle playback errors: fallback to opening on YouTube
                                    try {
                                        playerInstance.on('error', function(event){
                                            var youtubeUrl = 'https://youtu.be/' + id;
                                            try { bsModal.hide(); } catch(e) {}
                                            window.open(youtubeUrl, '_blank');
                                        });
                                    } catch(e) {}
                                } catch(err){
                                    // Plyr init failed; no fallback button shown
                                }
                            }

                            // If Plyr not loaded yet, load it dynamically then init
                            if(typeof Plyr === 'undefined'){
                                var s = document.createElement('script');
                                s.src = 'https://cdn.plyr.io/3.7.8/plyr.polyfilled.js';
                                s.onload = function(){ initPlyr(); };
                                s.onerror = function(){ initPlyr(); };
                                document.body.appendChild(s);
                            } else { initPlyr(); }

                            // show modal
                            bsModal = new bootstrap.Modal(modalEl);
                            bsModal.show();

                            // cleanup on hide
                            modalEl.addEventListener('hidden.bs.modal', function(){
                                try { if(playerInstance) { playerInstance.destroy(); playerInstance = null; } }
                                catch(e){}
                                container.innerHTML = '';
                            }, { once: true });
                        });
                    });
                });
            })();
        </script>
        @endpush

    <!-- Gallery -->
    <section class="gallery-section py-5">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-images"></i> {{ app()->getLocale() === 'bn' ? 'ফটো গ্যালেরী' : 'Photo Gallery' }}</h2>
                <p> {{ app()->getLocale() === 'bn' ? 'আমাদের স্কুলে ধারণ করা মুহূর্তগুলো দেখুন।' : 'See the moments captured at our school.' }}</p>
            </div>
            <!-- Gallery Filter -->

            <!-- Gallery Grid -->
            <div class="row g-4 gallery-container">
                <!-- Campus Images -->
                @foreach ($albums as $album)
                    @php $albumImgUrl = publicStorageImageUrl($album->image, asset('frontend/assets/img/placeholders/event-placeholder.svg')); @endphp
                    <div class="col-sm-6 col-md-4 col-lg-3 gallery-item campus">
                        <a href="{{ $albumImgUrl }}" class="gallery-popup" title="{{ $album->title }}">
                            <div class="gallery-card">
                                <img src="{{ $albumImgUrl }}" alt="{{ $album->title }}" class="img-fluid">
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

            <div class="text-center mt-5">
                <button class="btn btn-view-more"
                    style="background-color: var(--primary-color); color: white; border: none; padding: 12px 40px; font-weight: 600;" onclick="location.href = '{{ route('gallery') }}'">
                    <i class="fas fa-images"></i> {{ app()->getLocale() === 'bn' ? 'আরো গ্যালারি দেখুন' : 'View More Gallery' }}
                </button>
            </div>
        </div>
    </section>
    <!-- Achievements -->
    <section class="achievements-section">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-star"></i> {{ app()->getLocale() === 'bn' ? 'আমাদের অর্জন ও পরিসংখ্যান' : 'Our Achievements and Statistics' }}</h2>
            </div>
            <div class="row mb-5">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <div class="stat-number">0</div>
                        <div class="stat-label"> {{ app()->getLocale() === 'bn' ? 'মোট শিক্ষার্থী' : 'Total Students' }}</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="stat-card green">
                        <i class="fas fa-medal"></i>
                        <div class="stat-number">0</div>
                        <div class="stat-label"> {{ app()->getLocale() === 'bn' ? 'স্নাতক হয়েছেন' : 'Graduates' }}</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="stat-card purple">
                        <i class="fas fa-trophy"></i>
                        <div class="stat-number">0</div>
                        <div class="stat-label"> {{ app()->getLocale() === 'bn' ? 'পুরস্কারসমূহ' : 'Awards' }}</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="stat-card orange">
                        <i class="fas fa-book"></i>
                        <div class="stat-number">0</div>
                        <div class="stat-label"> {{ app()->getLocale() === 'bn' ? 'শিক্ষকমণ্ডলী' : 'Teaching Staff' }}</div>
                    </div>
                </div>
            </div>

            <div class="visitor-stats">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-4">
                        <h5><i class="fas fa-eye"></i> {{ app()->getLocale() === 'bn' ? 'পরিদর্শনকারীদের পরিসংখ্যান' : 'Visitor Statistics' }} </h5>
                        <div class="mt-3">
                            <p class="text-muted mb-1"> {{ app()->getLocale() === 'bn' ? 'মোট পরিদর্শনকারী' : 'Total Visitors' }}</p>
                            <h3 style="color: var(--primary-color); font-weight: 700;">{{ $stats['total_visitors'] ?? 0 }}</h3>
                        </div>
                        <div class="mt-3">
                            <p class="text-muted mb-1"> {{ app()->getLocale() === 'bn' ? 'এই মাসে' : 'This Month' }}</p>
                            <h4 style="color: #10b981; font-weight: 700;">{{ $stats['this_month'] ?? 0 }}</h4>
                        </div>
                        <div class="mt-3">
                            <p class="text-muted mb-1"> {{ app()->getLocale() === 'bn' ? 'আজ' : 'Today' }}</p>
                            <h4 style="color: #f59e0b; font-weight: 700;">{{ $stats['today'] ?? 0 }}</h4>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h5><i class="fas fa-chart-bar"></i> {{ app()->getLocale() === 'bn' ? 'একাডেমিক পারফরম্যান্স 2025' : 'Academic Performance 2025' }}</h5>
                        <div class="row mt-4">
                            <div class="col-md-4 text-center">
                                <div style="background-color: #dbeafe; border-radius: 8px; padding: 20px;">
                                    <small class="text-muted"> {{ app()->getLocale() === 'bn' ? 'মোট শিক্ষার্থী' : 'Total Students' }}</small>
                                    <h4 style="color: var(--primary-color); font-weight: 700;">0</h4>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div style="background-color: #dcfce7; border-radius: 8px; padding: 20px;">
                                    <small class="text-muted"> {{ app()->getLocale() === 'bn' ? 'পাস করেছেন' : 'Passed' }}</small>
                                    <h4 style="color: #10b981; font-weight: 700;">0</h4>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div style="background-color: #ede9fe; border-radius: 8px; padding: 20px;">
                                    <small class="text-muted"> {{ app()->getLocale() === 'bn' ? 'GPA-5' : 'GPA-5' }}</small>
                                    <h4 style="color: #8b5cf6; font-weight: 700;">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
