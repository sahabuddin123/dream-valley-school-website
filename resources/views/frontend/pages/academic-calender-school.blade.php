@extends('frontend.app')

@section('title', app()->getLocale() === 'bn'
    ? (isset($page) && $page->localized('title') ? $page->localized('title') . ' - ড্রিম ভ্যালি স্কুল' : 'একাডেমিক ক্যালেন্ডার ও ছুটির তালিকা ২০২৭ - ড্রিম ভ্যালি স্কুল')
    : (isset($page) && $page->localized('title') ? $page->localized('title') . ' - Dream Valley School' : 'Academic Calendar & Holiday List 2027 - Dream Valley School'))

@if(isset($page) && !empty($page->meta_description))
@section('meta_description', $page->meta_description)
@endif

@section('content')
    @php
        $isBn = app()->getLocale() === 'bn';
        $headingTitle = isset($page) && $page->localized('title')
            ? $page->localized('title')
            : ($isBn ? 'একাডেমিক ক্যালেন্ডার (স্কুল)' : 'Academic Calendar (School)');
        $headingSubtitle = $isBn
            ? 'ড্রিম ভ্যালি স্কুল — শিক্ষাবর্ষের ছুটির তালিকা ও একাডেমিক ক্যালেন্ডার'
            : 'Dream Valley School — Official Holiday List & Academic Calendar';
    @endphp
    <div class="page-header d-print-none">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title">{{ $headingTitle }}</h1>
                    <p class="page-header-subtitle">{{ $headingSubtitle }}</p>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-end">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
            </div>
        </div>
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="#3D2316" fill-opacity="1" d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z"></path>
        </svg>
    </div>

    <style>
        .calendar-holiday-table th {
            font-weight: 700;
            background-color: #f1f5f9 !important;
            color: #1e293b;
            padding: 0.8rem 0.9rem;
        }
        .calendar-holiday-table td {
            padding: 0.7rem 0.9rem;
            border-color: #cbd5e1;
        }
        .calendar-holiday-table tfoot td {
            background-color: #e2e8f0 !important;
            color: #0f172a;
        }
        @media print {
            nav, footer, .topbar, .d-print-none { display: none !important; }
            .card { box-shadow: none !important; border: none !important; }
            section { margin: 0 !important; padding: 0 !important; background: #fff !important; }
        }
    </style>

    <section class="section bg-light my-5 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="post-content mb-4" id="description">
                                @php
                                    $coverUrl = (isset($page) && $page->cover_image) ? publicStorageImageUrl($page->cover_image) : null;
                                    $customIntro = isset($page) ? trim((string) $page->localized('content')) : '';
                                    $displayYear = $isBn ? toBanglaNumber($calendarYear ?? 2027) : ($calendarYear ?? 2027);
                                    $calendarNote = $isBn ? ($calendarNoteBn ?? '') : ($calendarNoteEn ?? '');
                                @endphp
                                @if($coverUrl)
                                    <img src="{{ $coverUrl }}" class="img-fluid rounded mb-4" alt="{{ $headingTitle }}">
                                @endif
                                @if($customIntro !== '')
                                    <div class="mb-4">{!! $customIntro !!}</div>
                                @endif

                                {{-- 1. Holiday List from `academic_holidays` DB table --}}
                                @if(isset($holidays) && $holidays->isNotEmpty())
                                    <div class="academic-calendar-wrapper">
                                        <div class="text-center mb-4 pb-3 border-bottom border-2 border-dark">
                                            <h2 class="fw-bold mb-1" style="color: var(--primary-color, #007f3d);">
                                                {{ $isBn ? "ছুটির তালিকা - {$displayYear}" : "Holiday List - {$displayYear}" }}
                                            </h2>
                                            <p class="text-muted mb-0">
                                                {{ $isBn ? 'ড্রিম ভ্যালি স্কুল — চরবাটা, সুবর্ণচর, নোয়াখালী' : 'Dream Valley School — Charbata, Subarnachar, Noakhali' }}
                                            </p>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover align-middle calendar-holiday-table mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-center" style="width: 12%;">{{ $isBn ? 'ক্রমিক' : 'SL' }}</th>
                                                        <th style="width: 40%;">{{ $isBn ? 'দিবস / ছুটির বিষয়' : 'Occasion / Holiday' }}</th>
                                                        <th style="width: 48%;">{{ $isBn ? 'তারিখ ও বার' : 'Date & Day' }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($holidays as $holiday)
                                                        <tr>
                                                            <td class="text-center fw-semibold">{{ $isBn ? toBanglaNumber($loop->iteration) : $loop->iteration }}</td>
                                                            <td>{{ $isBn ? $holiday->title_bn : $holiday->title_en }}</td>
                                                            <td>{{ $isBn ? $holiday->date_text_bn : $holiday->date_text_en }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-secondary fw-bold">
                                                        <td class="text-center">{{ $isBn ? 'মোট' : 'Total' }}</td>
                                                        <td>{{ $isBn ? 'মোট ছুটি' : 'Total Holidays' }}</td>
                                                        <td>
                                                            @if($isBn)
                                                                {{ toBanglaNumber($totalHolidayDays ?? 0) }} দিন (সংরক্ষিত ছুটি ব্যতীত)
                                                            @else
                                                                {{ $totalHolidayDays ?? 0 }} Days (Excluding Reserved Holidays)
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                {{-- 2. Academic Events from `events` DB table --}}
                                @if(isset($academicEvents) && $academicEvents->isNotEmpty())
                                    <div class="academic-events-wrapper mt-5 pt-4 border-top border-2">
                                        <div class="text-center mb-4 pb-3 border-bottom border-2 border-dark">
                                            <h2 class="fw-bold mb-1" style="color: var(--primary-color, #007f3d);">
                                                {{ $isBn ? "একাডেমিক ইভেন্টস - {$displayYear} (Academic Events)" : "Academic Events - {$displayYear}" }}
                                            </h2>
                                            <p class="text-muted mb-0">
                                                {{ $isBn ? 'ড্রিম ভ্যালি স্কুল — বাৎসরিক একাডেমিক ও সহশিক্ষা কার্যক্রম' : 'Dream Valley School — Annual Academic & Co-Curricular Events' }}
                                            </p>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover align-middle calendar-holiday-table mb-3">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-center" style="width: 12%;">{{ $isBn ? 'ক্রমিক' : 'SL' }}</th>
                                                        <th style="width: 44%;">{{ $isBn ? 'ইভেন্ট / কার্যক্রমের নাম' : 'Event / Activity' }}</th>
                                                        <th style="width: 44%;">{{ $isBn ? 'তারিখ ও বার' : 'Date & Day' }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($academicEvents as $ev)
                                                        <tr>
                                                            <td class="text-center fw-semibold">{{ $isBn ? toBanglaNumber($loop->iteration) : $loop->iteration }}</td>
                                                            <td>
                                                                <a href="{{ route('event-details', $ev->id) }}" class="text-decoration-none text-dark fw-medium">
                                                                    {{ $ev->localized('title') }}
                                                                </a>
                                                            </td>
                                                            <td>
                                                                @if($isBn)
                                                                    {{ $ev->date_text_bn ?: ($ev->eventDate ? $ev->eventDate->format('d F Y') : '') }}
                                                                @else
                                                                    {{ $ev->date_text_en ?: ($ev->eventDate ? $ev->eventDate->format('d F Y') : '') }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        @if($calendarNote !== '')
                                            <div class="alert alert-success border-start border-4 border-success mb-0 d-flex align-items-center" role="alert">
                                                <i class="fas fa-handshake fa-lg me-3"></i>
                                                <div>
                                                    <strong>{{ $isBn ? 'বিশেষ কার্যক্রম:' : 'Monthly Program:' }}</strong> {{ $calendarNote }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if((!isset($holidays) || $holidays->isEmpty()) && (!isset($academicEvents) || $academicEvents->isEmpty()) && $customIntro === '')
                                    <div class="alert alert-secondary mb-0">{{ $isBn ? 'একাডেমিক ক্যালেন্ডার দ্রুত আপলোড করা হবে।' : 'Academic calendar will be uploaded soon.' }}</div>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 d-print-none">
                                <button onclick="history.go(-1)" class="btn text-light" style="background-color: var(--dark-color);">
                                    <i class="fas fa-arrow-left me-2"></i> {{ $isBn ? 'পেছনে যান' : 'Back' }}
                                </button>
                                <button onclick="window.print()" class="btn text-light" style="background-color: var(--primary-color);">
                                    <i class="fas fa-print me-2"></i> {{ $isBn ? 'প্রিন্ট করুন' : 'Print Calendar' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
