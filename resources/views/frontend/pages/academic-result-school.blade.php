@extends('frontend.app')

@section('title', 'একাডেমিক ফলাফল (স্কুল) - ড্রিম ভ্যালী স্কুল')

@section('page_header_title', 'একাডেমিক ফলাফল (স্কুল)')
@section('page_header_subtitle', 'সাম্প্রতিক পরীক্ষার ফলাফল এখানে প্রকাশ করা হবে')
@section('page_header_icon', 'fas fa-newspaper')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">একাডেমিক ফলাফল (স্কুল)</h1>
                    <p class="page-header-subtitle">সাম্প্রতিক পরীক্ষার ফলাফল এখানে প্রকাশ করা হবে</p>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-newspaper"></i>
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
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="alert alert-info mb-0">স্কুল শাখার পরীক্ষার ফলাফল এখানে পাওয়া যাবে।</div>
                </div>
            </div>
        </div>
    </section>
@endsection
