<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Create dedicated `academic_holidays` table for DB-driven Holiday List
        if (! Schema::hasTable('academic_holidays')) {
            Schema::create('academic_holidays', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('year')->default(2027)->index();
                $table->string('title_bn');
                $table->string('title_en');
                $table->string('date_text_bn');
                $table->string('date_text_en');
                $table->unsignedSmallInteger('days')->default(1);
                $table->boolean('is_reserved')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Seed 2027 Holidays (19 rows, Shyama Puja excluded, total non-reserved = 52 days)
        if (DB::table('academic_holidays')->where('year', 2027)->count() === 0) {
            $holidays = [
                [1, 'শবে মেরাজ', 'Shab-e-Miraj', '০৬ জানুয়ারি, বুধবার', '06 January, Wednesday', 1, false],
                [2, 'শব-ই-বরাত', 'Shab-e-Barat', '২৪ জানুয়ারি, রবিবার', '24 January, Sunday', 1, false],
                [3, 'রমজান ও ঈদুল ফিতর', 'Ramadan & Eid-ul-Fitr', '২৭ ফেব্রুয়ারি (শনিবার) - ১৩ মার্চ (শনিবার), ১৫ দিন', '27 February (Saturday) – 13 March (Saturday), 15 Days', 15, false],
                [4, 'ইস্টার সানডে', 'Easter Sunday', '২৮ মার্চ, রবিবার', '28 March, Sunday', 1, false],
                [5, 'চৈত্র সংক্রান্তি', 'Chaitra Sankranti', '১৩ এপ্রিল, মঙ্গলবার', '13 April, Tuesday', 1, false],
                [6, 'বাংলা নববর্ষ', 'Pohela Boishakh (Bengali New Year)', '১৪ এপ্রিল, বুধবার', '14 April, Wednesday', 1, false],
                [7, 'মে দিবস', 'May Day', '০১ মে, শনিবার', '01 May, Saturday', 1, false],
                [8, 'ঈদুল আযহা', 'Eid-ul-Adha', '১৫ মে (শনিবার) - ২২ মে (শনিবার), ৮ দিন', '15 May (Saturday) – 22 May (Saturday), 8 Days', 8, false],
                [9, 'পবিত্র আশুরা', 'Holy Ashura', '১৬ই জুন, বুধবার', '16 June, Wednesday', 1, false],
                [10, 'আখেরী চাহার সোম্বা', 'Akheri Chahar Somba', '২৪ জুলাই, শনিবার', '24 July, Saturday', 1, false],
                [11, 'জুলাই গণঅভ্যুত্থান', 'July Mass Uprising Day', '০৫ই আগস্ট, বৃহস্পতিবার', '05 August, Thursday', 1, false],
                [12, 'ঈদে মিলাদুন্নবী (সা.)', 'Eid-e-Miladunnabi (SM)', '১৫ই আগস্ট, রবিবার', '15 August, Sunday', 1, false],
                [13, 'শুভ জন্মাষ্টমী', 'Shubho Janmashtami', '২৫ই আগস্ট, বুধবার', '25 August, Wednesday', 1, false],
                [14, 'ফাতেহা-ই-ইয়াজদাহম', 'Fateha-e-Yazdaham', '১৩ সেপ্টেম্বর, সোমবার', '13 September, Monday', 1, false],
                [15, 'দুর্গাপূজা', 'Durga Puja', '০৭ অক্টোবর (বৃহস্পতিবার) - ০৯ অক্টোবর (শনিবার), ৩ দিন', '07 October (Thursday) – 09 October (Saturday), 3 Days', 3, false],
                [16, 'লক্ষ্মীপূজা', 'Lakshmi Puja', '১৪ অক্টোবর, বৃহস্পতিবার', '14 October, Thursday', 1, false],
                [17, 'জাতীয় বিপ্লব ও সংহতি', 'National Revolution & Solidarity Day', '০৭ই নভেম্বর, রবিবার', '07 November, Sunday', 1, false],
                [18, 'শীতকালীন অবকাশ', 'Winter Vacation', '২০শে ডিসেম্বর (সোমবার) - ৩১শে ডিসেম্বর (শুক্রবার), ১২ দিন', '20 December (Monday) – 31 December (Friday), 12 Days', 12, false],
                [19, 'প্রতিষ্ঠান প্রধানের সংরক্ষিত ছুটি', "Head of Institution's Reserved Holidays", '৫ দিন', '5 Days', 5, true],
            ];

            foreach ($holidays as [$order, $tBn, $tEn, $dBn, $dEn, $days, $reserved]) {
                DB::table('academic_holidays')->insert([
                    'year' => 2027,
                    'title_bn' => $tBn,
                    'title_en' => $tEn,
                    'date_text_bn' => $dBn,
                    'date_text_en' => $dEn,
                    'days' => $days,
                    'is_reserved' => $reserved,
                    'sort_order' => $order,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 2. Add Academic Calendar fields to `events` table so Academic Events are 100% DB-driven from `events`
        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'show_in_calendar')) {
                $table->boolean('show_in_calendar')->default(false)->after('isHomepage');
            }
            if (! Schema::hasColumn('events', 'calendar_year')) {
                $table->unsignedSmallInteger('calendar_year')->nullable()->default(2027)->after('show_in_calendar');
            }
            if (! Schema::hasColumn('events', 'date_text_bn')) {
                $table->string('date_text_bn')->nullable()->after('eventDate');
            }
            if (! Schema::hasColumn('events', 'date_text_en')) {
                $table->string('date_text_en')->nullable()->after('date_text_bn');
            }
            if (! Schema::hasColumn('events', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('calendar_year');
            }
        });

        // Backfill the 15 Academic Events (2027) in `events` table with calendar labels & exact sort order
        $eventCalendarMeta = [
            ['Classes Inauguration Ceremony', '2027-01-05 09:00:00', 1, '৫ জানুয়ারি (মঙ্গলবার)', '05 January (Tuesday)'],
            ['Sports Week', '2027-01-07 09:00:00', 2, '(৭–১৬) জানুয়ারি', '07–16 January'],
            ['Pitha Festival', '2027-01-30 09:00:00', 3, '৩০ জানুয়ারি (শনিবার)', '30 January (Saturday)'],
            ['International Mother Language Day', '2027-02-21 08:00:00', 4, '২১ ফেব্রুয়ারি (রবিবার)', '21 February (Sunday)'],
            ['Field Trip (Tentative)', '2027-03-20 08:00:00', 5, '২০ মার্চ (শনিবার) - সম্ভাব্য', '20 March (Saturday) – Tentative'],
            ['Independence Day', '2027-03-26 08:00:00', 6, '২৬-এ মার্চ (শুক্রবার)', '26 March (Friday)'],
            ['Fruit Festival', '2027-05-08 09:00:00', 7, '৮ মে (শনিবার)', '08 May (Saturday)'],
            ['Eco-Reset (June)', '2027-06-05 09:00:00', 8, '৫ জুন (শনিবার)', '05 June (Saturday)'],
            ["Drawing Competition on July Martyrs' Day", '2027-07-16 09:00:00', 9, '১৬ জুলাই (শুক্রবার)', '16 July (Friday)'],
            ['July Mass Uprising Day', '2027-08-05 09:00:00', 10, '৫-ই আগস্ট (বৃহস্পতিবার)', '05 August (Thursday)'],
            ['Eco-Reset (September)', '2027-09-25 09:00:00', 11, '২৫ সেপ্টেম্বর (শনিবার)', '25 September (Saturday)'],
            ['Genius Hunt', '2027-09-11 09:00:00', 12, '১১ সেপ্টেম্বর (শনিবার)', '11 September (Saturday)'],
            ['1st Anniversary of Our School', '2027-10-03 09:00:00', 13, '৩ অক্টোবর (রবিবার)', '03 October (Sunday)'],
            ["World Teachers' Day", '2027-10-05 09:00:00', 14, '৫ অক্টোবর (মঙ্গলবার)', '05 October (Tuesday)'],
            ['Victory Day', '2027-12-16 08:00:00', 15, '১৬ ডিসেম্বর (বৃহস্পতিবার)', '16 December (Thursday)'],
        ];

        foreach ($eventCalendarMeta as [$titleEn, $eventDate, $order, $dBn, $dEn]) {
            DB::table('events')
                ->where('title_en', $titleEn)
                ->where('eventDate', $eventDate)
                ->update([
                    'show_in_calendar' => true,
                    'calendar_year' => 2027,
                    'date_text_bn' => $dBn,
                    'date_text_en' => $dEn,
                    'sort_order' => $order,
                    'updated_at' => $now,
                ]);
        }

        // 3. Seed Academic Calendar Settings (year & monthly collaboration note)
        $calSettings = [
            'academic_calendar_year' => '2027',
            'academic_calendar_note_bn' => 'প্রত্যেক মাসের ১ম শনিবার — Teachers and Parents Collaboration।',
            'academic_calendar_note_en' => 'Every 1st Saturday of the month — Teachers and Parents Collaboration.',
        ];
        foreach ($calSettings as $key => $val) {
            if (! DB::table('settings')->where('key', $key)->exists()) {
                DB::table('settings')->insert([
                    'key' => $key,
                    'value' => $val,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 4. Remove hardcoded HTML tables from CMS `pages` & `academic_calendar_school_pages`
        // so /calendar-school renders purely from `academic_holidays` + `events` DB tables
        DB::table('pages')->where('slug', 'academic-calendar-school')->update([
            'content' => '',
            'content_bn' => '',
            'content_en' => '',
            'updated_at' => $now,
        ]);
        DB::table('academic_calendar_school_pages')->update([
            'content' => '',
            'content_bn' => '',
            'content_en' => '',
            'updated_at' => $now,
        ]);

        Cache::forget('settings.all');
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_holidays');
        Schema::table('events', function (Blueprint $table) {
            foreach (['show_in_calendar', 'calendar_year', 'date_text_bn', 'date_text_en', 'sort_order'] as $col) {
                if (Schema::hasColumn('events', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
