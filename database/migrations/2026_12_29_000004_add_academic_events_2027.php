<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Append Academic Events - 2027 section to Academic Calendar page (BN & EN)
        $academicEventsSectionBn = <<<'HTML'

<div class="academic-events-wrapper mt-5 pt-4 border-top border-2">
    <div class="text-center mb-4 pb-3 border-bottom border-2 border-dark">
        <h2 class="fw-bold mb-1" style="color: var(--primary-color, #007f3d);">একাডেমিক ইভেন্টস - ২০২৭ (Academic Events)</h2>
        <p class="text-muted mb-0">ড্রিম ভ্যালি স্কুল — বাৎসরিক একাডেমিক ও সহশিক্ষা কার্যক্রম</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle calendar-holiday-table mb-3">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 12%;">ক্রমিক</th>
                    <th style="width: 44%;">ইভেন্ট / কার্যক্রমের নাম</th>
                    <th style="width: 44%;">তারিখ ও বার</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-semibold">১</td>
                    <td>পাঠদান অনুষ্ঠান</td>
                    <td>৫ জানুয়ারি (মঙ্গলবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">২</td>
                    <td>স্পোর্টস সপ্তাহ</td>
                    <td>(৭–১৬) জানুয়ারি</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৩</td>
                    <td>পিঠা উৎসব</td>
                    <td>৩০ জানুয়ারি (শনিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৪</td>
                    <td>আন্তর্জাতিক মাতৃভাষা দিবস</td>
                    <td>২১ ফেব্রুয়ারি (রবিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৫</td>
                    <td>ফিল্ড ট্রিপ</td>
                    <td>২০ মার্চ (শনিবার) - সম্ভাব্য</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৬</td>
                    <td>স্বাধীনতা দিবস</td>
                    <td>২৬-এ মার্চ (শুক্রবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৭</td>
                    <td>ফল উৎসব</td>
                    <td>৮ মে (শনিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৮</td>
                    <td>Eco-Reset</td>
                    <td>৫ জুন (শনিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৯</td>
                    <td>জুলাই শহিদ দিবস উপলক্ষে চিত্রাঙ্কন</td>
                    <td>১৬ জুলাই (শুক্রবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১০</td>
                    <td>জুলাই গণ-অভ্যুত্থান দিবস</td>
                    <td>৫-ই আগস্ট (বৃহস্পতিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১১</td>
                    <td>Eco-Reset</td>
                    <td>২৫ সেপ্টেম্বর (শনিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১২</td>
                    <td>Genius Hunt</td>
                    <td>১১ সেপ্টেম্বর (শনিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৩</td>
                    <td>1st Anniversary of Our School (স্কুলের ১ম প্রতিষ্ঠাবার্ষিকী)</td>
                    <td>৩ অক্টোবর (রবিবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৪</td>
                    <td>বিশ্ব শিক্ষক দিবস</td>
                    <td>৫ অক্টোবর (মঙ্গলবার)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৫</td>
                    <td>বিজয় দিবস</td>
                    <td>১৬ ডিসেম্বর (বৃহস্পতিবার)</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-success border-start border-4 border-success mb-0 d-flex align-items-center" role="alert">
        <i class="fas fa-handshake fa-lg me-3"></i>
        <div>
            <strong>বিশেষ কার্যক্রম:</strong> প্রত্যেক মাসের ১ম শনিবার — <strong>Teachers and Parents Collaboration</strong>।
        </div>
    </div>
</div>
HTML;

        $academicEventsSectionEn = <<<'HTML'

<div class="academic-events-wrapper mt-5 pt-4 border-top border-2">
    <div class="text-center mb-4 pb-3 border-bottom border-2 border-dark">
        <h2 class="fw-bold mb-1" style="color: var(--primary-color, #007f3d);">Academic Events - 2027</h2>
        <p class="text-muted mb-0">Dream Valley School — Annual Academic &amp; Co-Curricular Events</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle calendar-holiday-table mb-3">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 12%;">SL</th>
                    <th style="width: 44%;">Event / Activity</th>
                    <th style="width: 44%;">Date &amp; Day</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-semibold">1</td>
                    <td>Classes Inauguration Ceremony (পাঠদান অনুষ্ঠান)</td>
                    <td>05 January (Tuesday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">2</td>
                    <td>Sports Week</td>
                    <td>07–16 January</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">3</td>
                    <td>Pitha Festival</td>
                    <td>30 January (Saturday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">4</td>
                    <td>International Mother Language Day</td>
                    <td>21 February (Sunday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">5</td>
                    <td>Field Trip</td>
                    <td>20 March (Saturday) – Tentative</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">6</td>
                    <td>Independence Day</td>
                    <td>26 March (Friday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">7</td>
                    <td>Fruit Festival</td>
                    <td>08 May (Saturday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">8</td>
                    <td>Eco-Reset</td>
                    <td>05 June (Saturday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">9</td>
                    <td>Drawing Competition (July Martyrs' Day)</td>
                    <td>16 July (Friday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">10</td>
                    <td>July Mass Uprising Day</td>
                    <td>05 August (Thursday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">11</td>
                    <td>Eco-Reset</td>
                    <td>25 September (Saturday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">12</td>
                    <td>Genius Hunt</td>
                    <td>11 September (Saturday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">13</td>
                    <td>1st Anniversary of Our School</td>
                    <td>03 October (Sunday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">14</td>
                    <td>World Teachers' Day</td>
                    <td>05 October (Tuesday)</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">15</td>
                    <td>Victory Day</td>
                    <td>16 December (Thursday)</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-success border-start border-4 border-success mb-0 d-flex align-items-center" role="alert">
        <i class="fas fa-handshake fa-lg me-3"></i>
        <div>
            <strong>Monthly Program:</strong> Every 1st Saturday of the month — <strong>Teachers and Parents Collaboration</strong>.
        </div>
    </div>
</div>
HTML;

        // Append cleanly (idempotent) to `pages` row (`academic-calendar-school`)
        $page = DB::table('pages')->where('slug', 'academic-calendar-school')->first();
        if ($page && ! str_contains((string) $page->content_bn, 'academic-events-wrapper')) {
            DB::table('pages')->where('id', $page->id)->update([
                'content' => (string) $page->content . $academicEventsSectionBn,
                'content_bn' => (string) $page->content_bn . $academicEventsSectionBn,
                'content_en' => (string) $page->content_en . $academicEventsSectionEn,
                'updated_at' => $now,
            ]);
        }

        // Sync `academic_calendar_school_pages` table as well
        $cal = DB::table('academic_calendar_school_pages')->first();
        if ($cal && ! str_contains((string) $cal->content_bn, 'academic-events-wrapper')) {
            DB::table('academic_calendar_school_pages')->where('id', $cal->id)->update([
                'content' => (string) $cal->content . $academicEventsSectionBn,
                'content_bn' => (string) $cal->content_bn . $academicEventsSectionBn,
                'content_en' => (string) $cal->content_en . $academicEventsSectionEn,
                'updated_at' => $now,
            ]);
        }

        // 2. Ensure "Academic Events" category exists in `event_categories`
        $cat = DB::table('event_categories')->where('categoryName', 'Academic Events')->first();
        if ($cat) {
            $categoryId = $cat->id;
        } else {
            $categoryId = DB::table('event_categories')->insertGetId([
                'categoryName' => 'Academic Events',
                'categoryName_bn' => 'একাডেমিক ইভেন্টস',
                'categoryName_en' => 'Academic Events',
                'iconName' => 'fas fa-calendar-check',
                'isActive' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 3. Insert all 15 Academic Events (2027) into `events` table (isHomepage=0 so homepage featured cards remain clean)
        $events = [
            [
                'iconName' => 'fas fa-book-open',
                'title' => 'পাঠদান অনুষ্ঠান',
                'title_bn' => 'পাঠদান অনুষ্ঠান',
                'title_en' => 'Classes Inauguration Ceremony',
                'eventDate' => '2027-01-05 09:00:00',
                'msg_bn' => '<p>ড্রিম ভ্যালি স্কুলের ২০২৭ শিক্ষাবর্ষের <strong>পাঠদান অনুষ্ঠান</strong> আগামী <strong>৫ জানুয়ারি, ২০২৭ (মঙ্গলবার)</strong> অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>The <strong>Classes Inauguration Ceremony</strong> for the 2027 academic session at Dream Valley School will be held on <strong>05 January 2027 (Tuesday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-running',
                'title' => 'স্পোর্টস সপ্তাহ',
                'title_bn' => 'স্পোর্টস সপ্তাহ',
                'title_en' => 'Sports Week',
                'eventDate' => '2027-01-07 09:00:00',
                'msg_bn' => '<p>ড্রিম ভ্যালি স্কুলের বাৎসরিক <strong>স্পোর্টস সপ্তাহ</strong> আগামী <strong>৭ জানুয়ারি থেকে ১৬ জানুয়ারি, ২০২৭</strong> পর্যন্ত অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>Annual <strong>Sports Week</strong> at Dream Valley School will take place from <strong>07 January to 16 January 2027</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-utensils',
                'title' => 'পিঠা উৎসব',
                'title_bn' => 'পিঠা উৎসব',
                'title_en' => 'Pitha Festival',
                'eventDate' => '2027-01-30 09:00:00',
                'msg_bn' => '<p>বাংলার ঐতিহ্যবাহী <strong>পিঠা উৎসব</strong> আগামী <strong>৩০ জানুয়ারি, ২০২৭ (শনিবার)</strong> ড্রিম ভ্যালি স্কুল প্রাঙ্গণে অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>Traditional <strong>Pitha Festival</strong> will be celebrated at Dream Valley School on <strong>30 January 2027 (Saturday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-flag',
                'title' => 'আন্তর্জাতিক মাতৃভাষা দিবস',
                'title_bn' => 'আন্তর্জাতিক মাতৃভাষা দিবস',
                'title_en' => 'International Mother Language Day',
                'eventDate' => '2027-02-21 08:00:00',
                'msg_bn' => '<p>যথাযোগ্য মর্যাদায় <strong>আন্তর্জাতিক মাতৃভাষা দিবস</strong> আগামী <strong>২১ ফেব্রুয়ারি, ২০২৭ (রবিবার)</strong> ড্রিম ভ্যালি স্কুলে পালিত হবে।</p>',
                'msg_en' => '<p><strong>International Mother Language Day</strong> will be observed with due solemnity at Dream Valley School on <strong>21 February 2027 (Sunday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-bus',
                'title' => 'ফিল্ড ট্রিপ (সম্ভাব্য)',
                'title_bn' => 'ফিল্ড ট্রিপ (সম্ভাব্য)',
                'title_en' => 'Field Trip (Tentative)',
                'eventDate' => '2027-03-20 08:00:00',
                'msg_bn' => '<p>শিক্ষার্থীদের শিক্ষামূলক <strong>ফিল্ড ট্রিপ</strong> আগামী <strong>২০ মার্চ, ২০২৭ (শনিবার)</strong> — সম্ভাব্য তারিখ নির্ধারিত হয়েছে।</p>',
                'msg_en' => '<p>Educational <strong>Field Trip</strong> for students is tentatively scheduled for <strong>20 March 2027 (Saturday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-flag',
                'title' => 'স্বাধীনতা দিবস',
                'title_bn' => 'স্বাধীনতা দিবস',
                'title_en' => 'Independence Day',
                'eventDate' => '2027-03-26 08:00:00',
                'msg_bn' => '<p>মহান <strong>স্বাধীনতা দিবস</strong> আগামী <strong>২৬-এ মার্চ, ২০২৭ (শুক্রবার)</strong> ড্রিম ভ্যালি স্কুলে যথাযোগ্য মর্যাদায় উদযাপিত হবে।</p>',
                'msg_en' => '<p><strong>Independence Day</strong> will be celebrated at Dream Valley School on <strong>26 March 2027 (Friday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-apple-alt',
                'title' => 'ফল উৎসব',
                'title_bn' => 'ফল উৎসব',
                'title_en' => 'Fruit Festival',
                'eventDate' => '2027-05-08 09:00:00',
                'msg_bn' => '<p>মৌসুমি ফল নিয়ে আনন্দঘন <strong>ফল উৎসব</strong> আগামী <strong>৮ মে, ২০২৭ (শনিবার)</strong> ড্রিম ভ্যালি স্কুলে অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>Seasonal <strong>Fruit Festival</strong> will be celebrated at Dream Valley School on <strong>08 May 2027 (Saturday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-leaf',
                'title' => 'Eco-Reset (জুন)',
                'title_bn' => 'Eco-Reset (জুন)',
                'title_en' => 'Eco-Reset (June)',
                'eventDate' => '2027-06-05 09:00:00',
                'msg_bn' => '<p>পরিবেশ সচেতনতামূলক কার্যক্রম <strong>Eco-Reset</strong> আগামী <strong>৫ জুন, ২০২৭ (শনিবার)</strong> ড্রিম ভ্যালি স্কুলে অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>Environmental awareness program <strong>Eco-Reset</strong> will be held at Dream Valley School on <strong>05 June 2027 (Saturday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-palette',
                'title' => 'জুলাই শহিদ দিবস উপলক্ষে চিত্রাঙ্কন',
                'title_bn' => 'জুলাই শহিদ দিবস উপলক্ষে চিত্রাঙ্কন',
                'title_en' => "Drawing Competition on July Martyrs' Day",
                'eventDate' => '2027-07-16 09:00:00',
                'msg_bn' => '<p><strong>জুলাই শহিদ দিবস উপলক্ষে চিত্রাঙ্কন</strong> প্রতিযোগিতা আগামী <strong>১৬ জুলাই, ২০২৭ (শুক্রবার)</strong> ড্রিম ভ্যালি স্কুলে অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p><strong>Drawing Competition on July Martyrs\' Day</strong> will be organized at Dream Valley School on <strong>16 July 2027 (Friday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-landmark',
                'title' => 'জুলাই গণ-অভ্যুত্থান দিবস',
                'title_bn' => 'জুলাই গণ-অভ্যুত্থান দিবস',
                'title_en' => 'July Mass Uprising Day',
                'eventDate' => '2027-08-05 09:00:00',
                'msg_bn' => '<p><strong>জুলাই গণ-অভ্যুত্থান দিবস</strong> আগামী <strong>৫-ই আগস্ট, ২০২৭ (বৃহস্পতিবার)</strong> ড্রিম ভ্যালি স্কুলে পালিত হবে।</p>',
                'msg_en' => '<p><strong>July Mass Uprising Day</strong> will be observed at Dream Valley School on <strong>05 August 2027 (Thursday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-lightbulb',
                'title' => 'Genius Hunt',
                'title_bn' => 'Genius Hunt',
                'title_en' => 'Genius Hunt',
                'eventDate' => '2027-09-11 09:00:00',
                'msg_bn' => '<p>শিক্ষার্থীদের মেধা অন্বেষণমূলক প্রতিযোগিতা <strong>Genius Hunt</strong> আগামী <strong>১১ সেপ্টেম্বর, ২০২৭ (শনিবার)</strong> অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>Student talent competition <strong>Genius Hunt</strong> will be held at Dream Valley School on <strong>11 September 2027 (Saturday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-leaf',
                'title' => 'Eco-Reset (সেপ্টেম্বর)',
                'title_bn' => 'Eco-Reset (সেপ্টেম্বর)',
                'title_en' => 'Eco-Reset (September)',
                'eventDate' => '2027-09-25 09:00:00',
                'msg_bn' => '<p>পরিবেশ সচেতনতামূলক কার্যক্রম <strong>Eco-Reset</strong> আগামী <strong>২৫ সেপ্টেম্বর, ২০২৭ (শনিবার)</strong> ড্রিম ভ্যালি স্কুলে অনুষ্ঠিত হবে।</p>',
                'msg_en' => '<p>Environmental awareness program <strong>Eco-Reset</strong> will be held at Dream Valley School on <strong>25 September 2027 (Saturday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-birthday-cake',
                'title' => '1st Anniversary of Our School',
                'title_bn' => '1st Anniversary of Our School (স্কুলের ১ম প্রতিষ্ঠাবার্ষিকী)',
                'title_en' => '1st Anniversary of Our School',
                'eventDate' => '2027-10-03 09:00:00',
                'msg_bn' => '<p>ড্রিম ভ্যালি স্কুলের <strong>১ম প্রতিষ্ঠাবার্ষিকী (1st Anniversary of Our School)</strong> আগামী <strong>৩ অক্টোবর, ২০২৭ (রবিবার)</strong> আনন্দঘন পরিবেশে উদযাপিত হবে।</p>',
                'msg_en' => '<p><strong>1st Anniversary of Our School</strong> will be celebrated joyfully at Dream Valley School on <strong>03 October 2027 (Sunday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-chalkboard-teacher',
                'title' => 'বিশ্ব শিক্ষক দিবস',
                'title_bn' => 'বিশ্ব শিক্ষক দিবস',
                'title_en' => "World Teachers' Day",
                'eventDate' => '2027-10-05 09:00:00',
                'msg_bn' => '<p>শ্রদ্ধেয় শিক্ষকদের সম্মাননায় <strong>বিশ্ব শিক্ষক দিবস</strong> আগামী <strong>৫ অক্টোবর, ২০২৭ (মঙ্গলবার)</strong> ড্রিম ভ্যালি স্কুলে উদযাপিত হবে।</p>',
                'msg_en' => '<p><strong>World Teachers\' Day</strong> will be celebrated at Dream Valley School on <strong>05 October 2027 (Tuesday)</strong>.</p>',
            ],
            [
                'iconName' => 'fas fa-flag',
                'title' => 'বিজয় দিবস',
                'title_bn' => 'বিজয় দিবস',
                'title_en' => 'Victory Day',
                'eventDate' => '2027-12-16 08:00:00',
                'msg_bn' => '<p>মহান <strong>বিজয় দিবস</strong> আগামী <strong>১৬ ডিসেম্বর, ২০২৭ (বৃহস্পতিবার)</strong> ড্রিম ভ্যালি স্কুলে যথাযোগ্য মর্যাদায় উদযাপিত হবে।</p>',
                'msg_en' => '<p><strong>Victory Day</strong> will be celebrated with pride at Dream Valley School on <strong>16 December 2027 (Thursday)</strong>.</p>',
            ],
        ];

        foreach ($events as $ev) {
            $exists = DB::table('events')
                ->where('title_en', $ev['title_en'])
                ->where('eventDate', $ev['eventDate'])
                ->exists();
            if (! $exists) {
                DB::table('events')->insert([
                    'category_id' => $categoryId,
                    'iconName' => $ev['iconName'],
                    'title' => $ev['title'],
                    'title_bn' => $ev['title_bn'],
                    'title_en' => $ev['title_en'],
                    'eventDate' => $ev['eventDate'],
                    'msg' => $ev['msg_bn'],
                    'msg_bn' => $ev['msg_bn'],
                    'msg_en' => $ev['msg_en'],
                    'eventImage' => null,
                    'isActive' => 1,
                    'isHomepage' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        Cache::forget('seo.sitemap.xml');
        Cache::forget('seo.llms.txt');
    }

    public function down(): void
    {
        // Keep events intact on rollback
    }
};
