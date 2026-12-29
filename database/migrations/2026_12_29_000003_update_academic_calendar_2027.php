<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $contentBn = <<<'HTML'
<div class="academic-calendar-wrapper">
    <div class="text-center mb-4 pb-3 border-bottom border-2 border-dark">
        <h2 class="fw-bold mb-1" style="color: var(--primary-color, #007f3d);">ছুটির তালিকা - ২০২৭</h2>
        <p class="text-muted mb-0">ড্রিম ভ্যালি স্কুল — চরবাটা, সুবর্ণচর, নোয়াখালী</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle calendar-holiday-table mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 12%;">ক্রমিক</th>
                    <th style="width: 40%;">দিবস / ছুটির বিষয়</th>
                    <th style="width: 48%;">তারিখ ও বার</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-semibold">১</td>
                    <td>শবে মেরাজ</td>
                    <td>০৬ জানুয়ারি, বুধবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">২</td>
                    <td>শব-ই-বরাত</td>
                    <td>২৪ জানুয়ারি, রবিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৩</td>
                    <td>রমজান ও ঈদুল ফিতর</td>
                    <td>২৭ ফেব্রুয়ারি (শনিবার) - ১৩ মার্চ (শনিবার), ১৫ দিন</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৪</td>
                    <td>ইস্টার সানডে</td>
                    <td>২৮ মার্চ, রবিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৫</td>
                    <td>চৈত্র সংক্রান্তি</td>
                    <td>১৩ এপ্রিল, মঙ্গলবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৬</td>
                    <td>বাংলা নববর্ষ</td>
                    <td>১৪ এপ্রিল, বুধবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৭</td>
                    <td>মে দিবস</td>
                    <td>০১ মে, শনিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৮</td>
                    <td>ঈদুল আযহা</td>
                    <td>১৫ মে (শনিবার) - ২২ মে (শনিবার), ৮ দিন</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">৯</td>
                    <td>পবিত্র আশুরা</td>
                    <td>১৬ই জুন, বুধবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১০</td>
                    <td>আখেরী চাহার সোম্বা</td>
                    <td>২৪ জুলাই, শনিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১১</td>
                    <td>জুলাই গণঅভ্যুত্থান</td>
                    <td>০৫ই আগস্ট, বৃহস্পতিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১২</td>
                    <td>ঈদে মিলাদুন্নবী (সা.)</td>
                    <td>১৫ই আগস্ট, রবিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৩</td>
                    <td>শুভ জন্মাষ্টমী</td>
                    <td>২৫ই আগস্ট, বুধবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৪</td>
                    <td>ফাতেহা-ই-ইয়াজদাহম</td>
                    <td>১৩ সেপ্টেম্বর, সোমবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৫</td>
                    <td>দুর্গাপূজা</td>
                    <td>০৭ অক্টোবর (বৃহস্পতিবার) - ০৯ অক্টোবর (শনিবার), ৩ দিন</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৬</td>
                    <td>লক্ষ্মীপূজা</td>
                    <td>১৪ অক্টোবর, বৃহস্পতিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৭</td>
                    <td>জাতীয় বিপ্লব ও সংহতি</td>
                    <td>০৭ই নভেম্বর, রবিবার</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৮</td>
                    <td>শীতকালীন অবকাশ</td>
                    <td>২০শে ডিসেম্বর (সোমবার) - ৩১শে ডিসেম্বর (শুক্রবার), ১২ দিন</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">১৯</td>
                    <td>প্রতিষ্ঠান প্রধানের সংরক্ষিত ছুটি</td>
                    <td>৫ দিন</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="table-secondary fw-bold">
                    <td class="text-center">মোট</td>
                    <td>মোট ছুটি</td>
                    <td>৫২ দিন (সংরক্ষিত ছুটি ব্যতীত)</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
HTML;

        $contentEn = <<<'HTML'
<div class="academic-calendar-wrapper">
    <div class="text-center mb-4 pb-3 border-bottom border-2 border-dark">
        <h2 class="fw-bold mb-1" style="color: var(--primary-color, #007f3d);">Holiday List &amp; Academic Calendar - 2027</h2>
        <p class="text-muted mb-0">Dream Valley School — Charbata, Subarnachar, Noakhali</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle calendar-holiday-table mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 12%;">SL</th>
                    <th style="width: 40%;">Occasion / Holiday</th>
                    <th style="width: 48%;">Date &amp; Day</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-semibold">1</td>
                    <td>Shab-e-Miraj</td>
                    <td>06 January, Wednesday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">2</td>
                    <td>Shab-e-Barat</td>
                    <td>24 January, Sunday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">3</td>
                    <td>Ramadan &amp; Eid-ul-Fitr</td>
                    <td>27 February (Saturday) – 13 March (Saturday), 15 Days</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">4</td>
                    <td>Easter Sunday</td>
                    <td>28 March, Sunday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">5</td>
                    <td>Chaitra Sankranti</td>
                    <td>13 April, Tuesday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">6</td>
                    <td>Pohela Boishakh (Bengali New Year)</td>
                    <td>14 April, Wednesday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">7</td>
                    <td>May Day</td>
                    <td>01 May, Saturday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">8</td>
                    <td>Eid-ul-Adha</td>
                    <td>15 May (Saturday) – 22 May (Saturday), 8 Days</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">9</td>
                    <td>Holy Ashura</td>
                    <td>16 June, Wednesday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">10</td>
                    <td>Akheri Chahar Somba</td>
                    <td>24 July, Saturday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">11</td>
                    <td>July Mass Uprising Day</td>
                    <td>05 August, Thursday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">12</td>
                    <td>Eid-e-Miladunnabi (SM)</td>
                    <td>15 August, Sunday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">13</td>
                    <td>Shubho Janmashtami</td>
                    <td>25 August, Wednesday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">14</td>
                    <td>Fateha-e-Yazdaham</td>
                    <td>13 September, Monday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">15</td>
                    <td>Durga Puja</td>
                    <td>07 October (Thursday) – 09 October (Saturday), 3 Days</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">16</td>
                    <td>Lakshmi Puja</td>
                    <td>14 October, Thursday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">17</td>
                    <td>National Revolution &amp; Solidarity Day</td>
                    <td>07 November, Sunday</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">18</td>
                    <td>Winter Vacation</td>
                    <td>20 December (Monday) – 31 December (Friday), 12 Days</td>
                </tr>
                <tr>
                    <td class="text-center fw-semibold">19</td>
                    <td>Head of Institution's Reserved Holidays</td>
                    <td>5 Days</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="table-secondary fw-bold">
                    <td class="text-center">Total</td>
                    <td>Total Holidays</td>
                    <td>52 Days (Excluding Reserved Holidays)</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
HTML;

        // 1. Update or insert in `pages` table (slug = academic-calendar-school)
        $existingPage = DB::table('pages')->where('slug', 'academic-calendar-school')->first();
        $pageData = [
            'title' => 'একাডেমিক ক্যালেন্ডার ও ছুটির তালিকা - ২০২৭',
            'title_en' => 'Academic Calendar & Holiday List - 2027',
            'title_bn' => 'একাডেমিক ক্যালেন্ডার ও ছুটির তালিকা - ২০২৭',
            'content' => $contentBn,
            'content_en' => $contentEn,
            'content_bn' => $contentBn,
            'meta_title' => 'একাডেমিক ক্যালেন্ডার ও ছুটির তালিকা ২০২৭ - ড্রিম ভ্যালি স্কুল',
            'meta_description' => 'ড্রিম ভ্যালি স্কুল, চরবাটা, সুবর্ণচর, নোয়াখালীর ২০২৭ শিক্ষাবর্ষের সরকারি ও প্রাতিষ্ঠানিক ছুটির তালিকা (মোট ৫২ দিন, সংরক্ষিত ছুটি ব্যতীত) ও একাডেমিক ক্যালেন্ডার।',
            'meta_keywords' => 'একাডেমিক ক্যালেন্ডার ২০২৭, ছুটির তালিকা ২০২৭, ড্রিম ভ্যালি স্কুল, Academic Calendar 2027, Dream Valley School Holiday List',
            'is_active' => true,
            'updated_at' => $now,
        ];

        if ($existingPage) {
            DB::table('pages')->where('id', $existingPage->id)->update($pageData);
        } else {
            DB::table('pages')->insert(array_merge($pageData, [
                'slug' => 'academic-calendar-school',
                'is_default' => true,
                'created_at' => $now,
            ]));
        }

        // 2. Keep `academic_calendar_school_pages` table synced as well
        $existingCal = DB::table('academic_calendar_school_pages')->first();
        $calData = [
            'title' => 'একাডেমিক ক্যালেন্ডার ও ছুটির তালিকা - ২০২৭',
            'title_en' => 'Academic Calendar & Holiday List - 2027',
            'title_bn' => 'একাডেমিক ক্যালেন্ডার ও ছুটির তালিকা - ২০২৭',
            'content' => $contentBn,
            'content_en' => $contentEn,
            'content_bn' => $contentBn,
            'is_active' => true,
            'updated_at' => $now,
        ];

        if ($existingCal) {
            DB::table('academic_calendar_school_pages')->where('id', $existingCal->id)->update($calData);
        } else {
            DB::table('academic_calendar_school_pages')->insert(array_merge($calData, [
                'created_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        // Keep calendar content intact on rollback
    }
};
