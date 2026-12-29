@extends('frontend.app')

@section('title', isset($department) ? $department['title'] . ' - শিক্ষার্থীর তালিকা' : 'শিক্ষার্থীর তথ্য - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', isset($department) ? $department['title'] : 'শিক্ষার্থীর তথ্য')
@section('page_header_subtitle', isset($department) ? 'এই বিভাগে ভর্তি শিক্ষার্থীর তালিকা' : '')
@section('page_header_icon', 'fas fa-graduation-cap')

@section('content')
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">{{ $department['title'] ?? 'শিক্ষার্থীর তথ্য' }}</h1>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
            </div>
        </div>
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="var(--dark-color)" fill-opacity="1" d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z"></path>
        </svg>
    </div>
    <section class="section my-5 py-5">
        <div class="container">
            <div class="mb-4">
                <a href="{{ route('students') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> ফিরে যান
                </a>
            </div>

            @if(isset($students) && $students->count())
                <div class="row g-4">
                    @foreach($students as $student)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="flex-shrink-0 me-3">
                                            @php $studentImgUrl = $student->student_photo ? publicStorageImageUrl('uploads/admissions/' . $student->student_photo) : null; @endphp
                                            @if($studentImgUrl)
                                                <img src="{{ $studentImgUrl }}" alt="{{ $student->full_name_bn ?? $student->first_name }}" class="rounded-circle" style="width: 70px; height: 70px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                                    <i class="fas fa-user-graduate text-secondary"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h5 class="mb-1">{{ $student->full_name_bn ?? trim($student->first_name . ' ' . $student->last_name) }}</h5>
                                            <small class="text-muted">রোল: {{ $student->id }}</small>
                                        </div>
                                    </div>

                                    <p class="mb-2"><strong>শ্রেণী:</strong> {{ $student->class ?? 'অজানা' }}</p>
                                    <p class="mb-2"><strong>বিভাগ:</strong> {{ $department['title'] ?? 'অজানা' }}</p>
                                    <p class="mb-2"><strong>অভিভাবক:</strong> {{ $student->guardian_name ?? '-' }}</p>
                                    @php
                                        $rawPhone = (string) ($student->student_mobile ?? $student->guardian_mobile ?? '');
                                        $maskedPhone = strlen($rawPhone) >= 6
                                            ? substr($rawPhone, 0, 3) . str_repeat('*', max(3, strlen($rawPhone) - 6)) . substr($rawPhone, -3)
                                            : ($rawPhone !== '' ? '***' : '-');
                                    @endphp
                                    <p class="mb-0"><strong>ফোন:</strong> {{ $maskedPhone }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <h5 class="alert-heading">কোনও শিক্ষার্থী পাওয়া যায়নি</h5>
                    <p>এই বিভাগে এখনও কোনও রেকর্ড যোগ করা হয়নি অথবা ডেটা পাওয়া যায়নি।</p>
                </div>
            @endif
        </div>
    </section>
@endsection
