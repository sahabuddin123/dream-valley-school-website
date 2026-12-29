<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use App\Models\Slider;
use App\Models\Founder;
use App\Models\Teacher;
use App\Models\Event;
use App\Models\Album;
use App\Models\Gallery;
use App\Models\Visitor;
use App\Models\CareerJob;
use App\Models\Page;
use App\Models\ClassRoutine;
use App\Models\HistoryPage;
use App\Models\GoverningBodyPage;
use App\Models\ClassRoutinePage;
use App\Models\BoardResultSscPage;
use App\Models\AcademicCalendarSchoolPage;
use App\Models\AcademicHoliday;

class FontendController extends Controller
{
    /**
     * Get active notices for sidebar/header
     */
    private function getNewses()
    {
        return Notice::whereNotNull('published_at')->orderBy('published_at', 'desc')->take(10)->get();
    }

    /**
     * Get site settings (shared across all frontend pages)
     */
    private function getSiteSettings()
    {
        return getSiteSettings();
    }

    /**
     * Return view with settings automatically included
     */
    private function renderView($view, $data = [])
    {
        $data['settings'] = $data['settings'] ?? $this->getSiteSettings();
        return view($view, $data);
    }

    /**
     * Return a managed page by slug if it exists and is active.
     */
    private function getManagedPage(string $slug)
    {
        // First check generic Page by slug
        $page = Page::where('slug', $slug)->where('is_active', 1)->first();
        if ($page) return $page;

        // Map specific slugs to their dedicated single-row models
        $mapping = [
            'history' => HistoryPage::class,
            'governing-body' => GoverningBodyPage::class,
            'class-routine' => ClassRoutinePage::class,
            'board-result-ssc' => BoardResultSscPage::class,
            'academic-calendar-school' => AcademicCalendarSchoolPage::class,
        ];

        if (isset($mapping[$slug])) {
            $model = $mapping[$slug];
            try {
                $record = $model::where('is_active', 1)->first();
                if ($record) return $record;
            } catch (\Throwable $e) {
                // ignore and fall through to null
            }
        }

        return null;
    }

    /**
     * Render a managed CMS page or fall back to a regular view.
     */
    private function renderManagedPage(string $slug, string $fallbackView, array $data = [])
    {
        if ($page = $this->getManagedPage($slug)) {
            $data['page'] = $page;
        }
        return $this->renderView($fallbackView, $data);
    }

    public function index()
    {
        $notices = Notice::whereNotNull('published_at')->orderBy('published_at', 'desc')->take(5)->get();
        $newses = $this->getNewses();
        $sliders = Slider::where('isActive', '=', '1')->get();
        $founders = Founder::where('isActive', '=', '1')->orderBy('position')->get();
        $teachers = Teacher::where('isActive', '=', '1')->where('isHomepage', '=', '1')->orderBy('position')->get();
        $events = Event::where('isActive', '=', '1')->orderBy('eventDate', 'desc')->get();
        $albums = Album::where('is_active', 1)->orderBy('created_at', 'desc')->take(12)->get();
        $videos = \App\Models\Video::where('is_published', 1)->orderBy('order')->take(8)->get();
        try {
            $stats = \App\Models\Visitor::getStats();
        } catch (\Throwable $e) {
            $stats = ['total_visitors' => 0, 'this_month' => 0, 'today' => 0];
        }
        return $this->renderView('frontend.pages.home', ['notices' => $notices, 'newses' => $newses, 'sliders' => $sliders, 'founders' => $founders, 'teachers' => $teachers, 'events' => $events, 'albums' => $albums, 'videos' => $videos, 'stats' => $stats]);
    }
    public function notice()
    {
        $newses = $this->getNewses();
        $notices = Notice::whereNotNull('published_at')
            ->orderBy('published_at', 'DESC')
            ->paginate(10);
        return $this->renderView('frontend.pages.notice', compact('notices', 'newses'));
    }
    public function notice_search(Request $request)
    {
        $newses = $this->getNewses();
        $searchTerm = mb_substr(trim((string) $request->input('search', '')), 0, 200);

        $notices = Notice::whereNotNull('published_at')
            ->where('title', 'LIKE', '%' . $searchTerm . '%')
            ->orderBy('published_at', 'DESC')
            ->paginate(10);
        return $this->renderView('frontend.pages.notice', compact('notices', 'newses'));
    }

    public function notice_details($id)
    {
        $newses = $this->getNewses();
        $notice = Notice::findOrFail($id);
        return $this->renderView('frontend.pages.notice-details', ['notice' => $notice, 'newses' => $newses]);
    }
    public function message_founder($id)
    {
        $founder = Founder::findOrFail($id);
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.message-founder', ['founder' => $founder, 'newses' => $newses]);
    }
    public function events()
    {
        $newses = $this->getNewses();
        $events = Event::with('category')
            ->where('isActive', 1)
            ->orderBy('eventDate', 'DESC')
            ->paginate(24);
        return $this->renderView('frontend.pages.events', compact('events', 'newses'));
    }

    public function event_details($id)
    {
        $newses = $this->getNewses();
        $event = Event::findOrFail($id);
        return $this->renderView('frontend.pages.event-details', ['event' => $event, 'newses' => $newses]);
    }
    public function gallery()
    {
        $newses = $this->getNewses();
        $gallery = Gallery::where('is_active', 1)
            ->with(['albums' => function($q) { $q->where('is_active', 1)->orderBy('created_at', 'asc'); }])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return $this->renderView('frontend.pages.gallery', ['gallery' => $gallery, 'newses' => $newses]);
    }
    public function gallery_details($id)
    {
        $newses = $this->getNewses();
        $album = Album::where('is_active', 1)->where('gallery_id', $id)->get();
        return $this->renderView('frontend.pages.gallery-details', ['albums' => $album, 'newses' => $newses]);
    }

    // About / History
    public function about()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('about', 'frontend.pages.history', compact('newses'));
    }

    // Teachers listing
    public function teachers()
    {
        $teachers = Teacher::where('isActive', 1)->orderBy('position')->get();
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.teachers', compact('newses', 'teachers'));
    }

    // Single teacher
    public function teacher_single($id = null)
    {
        $teacher = Teacher::findOrFail($id);
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.teacher-single', compact('newses', 'teacher'));
    }

    // Students listing
    public function students()
    {
        $newses = $this->getNewses();
        $departments = [
            ['slug' => 'sokal-bangla', 'title' => 'সকাল বাংলা', 'description' => 'সকাল বাংলা বিভাগে ভর্তি শিক্ষার্থীরা।'],
            ['slug' => 'din-bangla', 'title' => 'দিন বাংলা', 'description' => 'দিন বাংলা বিভাগে ভর্তি শিক্ষার্থীরা।'],
            ['slug' => 'sokal-english', 'title' => 'সকাল ইংরেজি', 'description' => 'সকাল ইংরেজি বিভাগে ভর্তি শিক্ষার্থীরা।'],
            ['slug' => 'din-english', 'title' => 'দিন ইংরেজি', 'description' => 'দিন ইংরেজি বিভাগে ভর্তি শিক্ষার্থীরা।'],
        ];

        return $this->renderManagedPage('students', 'frontend.pages.students', compact('newses', 'departments'));
    }

    // Student details
    public function student_details($id = null)
    {
        $newses = $this->getNewses();

        $departmentMap = [
            'sokal-bangla' => ['title' => 'সকাল বাংলা', 'section' => 'A'],
            'din-bangla' => ['title' => 'দিন বাংলা', 'section' => 'B'],
            'sokal-english' => ['title' => 'সকাল ইংরেজি', 'section' => 'C'],
            'din-english' => ['title' => 'দিন ইংরেজি', 'section' => 'D'],
        ];

        if (!$id || !isset($departmentMap[$id])) {
            return redirect()->route('students');
        }

        $department = $departmentMap[$id];
        $students = \App\Models\Admission::where('section', $department['section'])->get();

        return $this->renderView('frontend.pages.student-details', compact('newses', 'students', 'department'));
    }

    // Contact
    public function contact()
    {
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.contact', compact('newses'));
    }

    // Class routine
    public function class_routine()
    {
        $newses = $this->getNewses();
        $routines = ClassRoutine::where('is_active', 1)->orderByDesc('created_at')->get();
        return $this->renderManagedPage('class-routine', 'frontend.pages.class-routine', compact('newses', 'routines'));
    }

    // Class routine details
    public function class_routine_details($id = null)
    {
        $newses = $this->getNewses();
        $routine = ClassRoutine::where('is_active', 1)->findOrFail($id);
        return $this->renderView('frontend.pages.class-routine-details', compact('newses', 'routine'));
    }

    // Academic result school
    public function academic_result_school()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('academic-result-school', 'frontend.pages.academic-result-school', compact('newses'));
    }

    // Academic result college
    public function academic_result_college()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('academic-result-college', 'frontend.pages.academic-result-collage', compact('newses'));
    }

    // Board result SSC
    public function board_result_ssc()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('board-result-ssc', 'frontend.pages.board-result-ssc', compact('newses'));
    }

    // Board result HSC
    public function board_result_hsc()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('board-result-hsc', 'frontend.pages.board-result-hsc', compact('newses'));
    }

    // History
    public function history()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('history', 'frontend.pages.history', compact('newses'));
    }

    // Staff listing
    public function staff()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('staff', 'frontend.pages.stuff', compact('newses'));
    }

    // Staff details
    public function staff_details($id = null)
    {
        $newses = $this->getNewses();
        $teacher = Teacher::where('isActive', 1)->findOrFail($id);
        return $this->renderView('frontend.pages.stuff-details', compact('newses', 'teacher'));
    }

    // Governing body
    public function governing_body()
    {
        $newses = $this->getNewses();
        $founders = Founder::where('isActive', 1)->orderBy('position')->get();
        return $this->renderManagedPage('governing-body', 'frontend.pages.gvrning', compact('newses', 'founders'));
    }

    // Message chairman
    public function message_chairman()
    {   
        // Use first() to avoid throwing a ModelNotFoundException when no record exists.
        // The view should handle a null $founder gracefully.
        $founder = Founder::first();
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.message-chairman', compact('founder','newses'));
    }

    // Message principle
    public function message_principle()
    {   $id = 1;
        // Use first() to avoid throwing a ModelNotFoundException when no record exists.
        // Keep the variable name $founder because the view expects it, but source is Teacher.
        $founder = Teacher::first();
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.message-principle', compact('newses', 'founder'));
    }

    // Academic calendar school (100% DB-driven from academic_holidays + events + settings)
    public function academic_calendar_school()
    {
        $newses = $this->getNewses();
        $calendarYear = (int) (setting('academic_calendar_year', 2027) ?: 2027);

        $holidays = AcademicHoliday::where('is_active', true)
            ->where('year', $calendarYear)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $totalHolidayDays = (int) $holidays->where('is_reserved', false)->sum('days');

        $academicEvents = Event::where('isActive', 1)
            ->where('show_in_calendar', true)
            ->where(function ($q) use ($calendarYear) {
                $q->where('calendar_year', $calendarYear)->orWhereNull('calendar_year');
            })
            ->orderBy('sort_order')
            ->orderBy('eventDate')
            ->get();

        $calendarNoteBn = (string) setting('academic_calendar_note_bn', '');
        $calendarNoteEn = (string) setting('academic_calendar_note_en', '');

        return $this->renderManagedPage(
            'academic-calendar-school',
            'frontend.pages.academic-calender-school',
            compact('newses', 'calendarYear', 'holidays', 'totalHolidayDays', 'academicEvents', 'calendarNoteBn', 'calendarNoteEn')
        );
    }

    // Academic calendar college
    public function academic_calendar_college()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('academic-calendar-college', 'frontend.pages.academic-calender-collage', compact('newses'));
    }

    // Online admission
    public function online_admission()
    {
        $newses = $this->getNewses();
        return $this->renderManagedPage('online-admissin', 'frontend.pages.online-admissin', compact('newses'));
    }

    // Career
    public function career()
    {
        $newses = $this->getNewses();
        $jobs = CareerJob::where('is_active', 1)->orderByDesc('created_at')->get();
        return $this->renderView('frontend.pages.career', compact('jobs', 'newses'));
    }

    // Career Job Details
    public function career_details($id)
    {
        $newses = $this->getNewses();
        $job = CareerJob::where('is_active', 1)->findOrFail($id);
        return $this->renderView('frontend.pages.career-details', compact('job', 'newses'));
    }

    // Dynamic CMS page
    public function page($slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', 1)->firstOrFail();
        $newses = $this->getNewses();
        return $this->renderView('frontend.pages.page', compact('page', 'newses'));
    }

    // Contact form submission
    public function contact_submit(Request $request)
    {
        // Build validation rules based on captcha settings
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ];

        $messages = [];

        // Add captcha validation only if enabled
        if (isTurnstileEnabled()) {
            $rules['cf-turnstile-response'] = 'required|string';
            $messages['cf-turnstile-response.required'] = 'Please complete the Cloudflare security check.';
        } elseif (isCaptchaEnabled()) {
            $rules['g-recaptcha-response'] = 'required|captcha';
            $messages['g-recaptcha-response.required'] = 'Please verify the reCAPTCHA.';
            $messages['g-recaptcha-response.captcha'] = 'reCAPTCHA verification failed. Please try again.';
        }

        $validated = $request->validate($rules, $messages);

        if (isTurnstileEnabled() && ! verifyTurnstileToken($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withErrors([
                'cf-turnstile-response' => 'Cloudflare Turnstile verification failed. Please try again.',
            ])->withInput();
        }

        // Server-side Meta Conversions API + deduplicated browser conversion flash
        $eventId = 'contact_' . \Illuminate\Support\Str::uuid()->toString();
        $customData = ['content_name' => 'Contact Form', 'content_category' => $validated['subject'] ?? 'Inquiry'];
        app(\App\Services\MetaConversionsApiService::class)->sendEvent(
            'Contact',
            $request,
            [
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'first_name' => $validated['name'] ?? null,
            ],
            $customData,
            $eventId
        );

        return back()->with([
            'success' => 'Thank you! Your message has been sent successfully. We will get back to you soon.',
            'tracking_conversion_event' => [
                'event_name' => 'Contact',
                'event_id' => $eventId,
                'custom_data' => $customData,
            ],
        ]);
    }
}

