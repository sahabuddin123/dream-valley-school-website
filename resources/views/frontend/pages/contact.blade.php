@extends('frontend.app')

@section('title', 'যোগাযোগ - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', 'যোগাযোগ')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-phone')

@section('content')
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">যোগাযোগ</h1>


                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-phone-alt"></i>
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
    <section class="section">
        <div class="container">
            <div class="row">
                <!-- Map and Contact Info -->
                <div class="col-lg-12">
                    <div class="container">
                        <div class="section-title">
                            <h2>Our Location</h2>
                            <p>Visit us at our campus</p>
                        </div>
                        <div class="card shadow border-0 overflow-hidden">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3682.4872069924436!2d91.12308137590406!3d22.635616530656602!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3754ad4b93e01151%3A0x21b65fdbe8071a26!2sINNOVA%20Computers%20BD!5e0!3m2!1sen!2sbd!4v1762719168046!5m2!1sen!2sbd"
                                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow border-0 p-4">
                        <h3 class="mb-4">Send us a Message</h3>

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.submit') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                    id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                    id="subject" name="subject" value="{{ old('subject') }}" required>
                                @error('subject')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5"
                                    required>{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Cloudflare Turnstile / Legacy reCAPTCHA -->
                            @if (isTurnstileEnabled())
                                @include('partials.turnstile')
                            @elseif (isCaptchaEnabled())
                                <div class="mb-3">
                                    {!! NoCaptcha::renderJs() !!}
                                    {!! NoCaptcha::display() !!}
                                    @error('g-recaptcha-response')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

                            <div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Contact Information -->
                <div class="col-lg-6">
                    <div class="contact-info-box">
                        <h3 class="contact-info-title">Contact Information</h3>

                        <ul class="contact-info-list">
                            <li class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-info-text">
                                    <h5>Address</h5>
                                    <p>{{ $settings['school_address'] ?? 'সুবর্ণচর, নোয়াখালী' }}</p>
                                </div>
                            </li>

                            <li class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="contact-info-text">
                                    <h5>{{ $settings['complaint_officer_1_name'] ?? ($settings['complaint_officer_name'] ?? 'নিস্পত্তি কারী ১') }}</h5>
                                        <p>
                                            {{ $settings['complaint_officer_1_phone'] ?? ($settings['complaint_phone_1'] ?? '02-18310177') }}<br>
                                            {{ $settings['complaint_officer_2_name'] ?? 'নিস্পত্তি কারী ২' }}: {{ $settings['complaint_officer_2_phone'] ?? ($settings['complaint_phone_2'] ?? '02-22440527') }}<br>
                                            {{ $settings['complaint_officer_3_name'] ?? 'নিস্পত্তি কারী ৩' }}: {{ $settings['complaint_officer_3_phone'] ?? ($settings['complaint_phone_3'] ?? '02-72762200') }}
                                        </p>
                                </div>
                            </li>

                            <li class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="contact-info-text">
                                    <h5>Phone</h5>
                                    <p>{{ $settings['school_phone'] ?? '01711271111' }}</p>
                                </div>
                            </li>

                            <li class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-info-text">
                                    <h5>Email</h5>
                                    <p>{{ $settings['school_mail'] ?? 'demo@gmail.com' }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="card shadow-sm border-0 text-center p-4">
                        <h5 class="mb-3">Follow Us</h5>
                        <div class="profile-social">
                            @if($settings['facebook'] ?? false)
                                <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if($settings['instagram'] ?? false)
                                <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if($settings['youtube'] ?? false)
                                <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
                            @endif
                            @if($settings['linkedin'] ?? false)
                                <a href="{{ $settings['linkedin'] }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
