<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicHoliday;
use App\Models\Event;
use App\Models\Setting;
use Illuminate\Http\Request;

class AcademicHolidayController extends Controller
{
    public function index(Request $request)
    {
        $defaultYear = (int) (Setting::get('academic_calendar_year', 2027) ?: 2027);
        $year = (int) $request->query('year', $defaultYear);

        $availableYears = AcademicHoliday::select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->push($defaultYear)
            ->unique()
            ->sortDesc()
            ->values();

        $holidays = AcademicHoliday::where('year', $year)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $totalHolidayDays = $holidays->where('is_active', true)->where('is_reserved', false)->sum('days');
        $reservedDays = $holidays->where('is_active', true)->where('is_reserved', true)->sum('days');

        $calendarEvents = Event::with('category')
            ->where('show_in_calendar', true)
            ->where(function ($q) use ($year) {
                $q->where('calendar_year', $year)->orWhereNull('calendar_year');
            })
            ->orderBy('sort_order')
            ->orderBy('eventDate')
            ->get();

        $calSettings = [
            'academic_calendar_year' => (string) $defaultYear,
            'academic_calendar_note_bn' => Setting::get('academic_calendar_note_bn', ''),
            'academic_calendar_note_en' => Setting::get('academic_calendar_note_en', ''),
        ];

        return view('admin.academic-holidays.index', compact(
            'year',
            'availableYears',
            'holidays',
            'totalHolidayDays',
            'reservedDays',
            'calendarEvents',
            'calSettings'
        ));
    }

    public function create(Request $request)
    {
        $defaultYear = (int) $request->query('year', Setting::get('academic_calendar_year', 2027) ?: 2027);
        $nextOrder = ((int) AcademicHoliday::where('year', $defaultYear)->max('sort_order')) + 1;
        $holiday = new AcademicHoliday([
            'year' => $defaultYear,
            'days' => 1,
            'sort_order' => $nextOrder,
            'is_active' => true,
            'is_reserved' => false,
        ]);

        return view('admin.academic-holidays.form', compact('holiday'));
    }

    public function store(Request $request)
    {
        $data = $this->validateHoliday($request);
        AcademicHoliday::create($data);

        return redirect()
            ->route('admin.academic-holidays.index', ['year' => $data['year']])
            ->with('success', 'Holiday added to Academic Calendar.');
    }

    public function edit(AcademicHoliday $academicHoliday)
    {
        $holiday = $academicHoliday;
        return view('admin.academic-holidays.form', compact('holiday'));
    }

    public function update(Request $request, AcademicHoliday $academicHoliday)
    {
        $data = $this->validateHoliday($request);
        $academicHoliday->update($data);

        return redirect()
            ->route('admin.academic-holidays.index', ['year' => $data['year']])
            ->with('success', 'Holiday updated successfully.');
    }

    public function destroy(AcademicHoliday $academicHoliday)
    {
        $year = $academicHoliday->year;
        $academicHoliday->delete();

        return redirect()
            ->route('admin.academic-holidays.index', ['year' => $year])
            ->with('success', 'Holiday removed from Academic Calendar.');
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'academic_calendar_year' => 'required|integer|min:2020|max:2100',
            'academic_calendar_note_bn' => 'nullable|string|max:1000',
            'academic_calendar_note_en' => 'nullable|string|max:1000',
        ]);

        Setting::set('academic_calendar_year', (string) $data['academic_calendar_year']);
        Setting::set('academic_calendar_note_bn', trim((string) ($data['academic_calendar_note_bn'] ?? '')));
        Setting::set('academic_calendar_note_en', trim((string) ($data['academic_calendar_note_en'] ?? '')));

        return redirect()
            ->route('admin.academic-holidays.index', ['year' => $data['academic_calendar_year']])
            ->with('success', 'Academic Calendar settings saved.');
    }

    private function validateHoliday(Request $request): array
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'date_text_bn' => 'required|string|max:255',
            'date_text_en' => 'required|string|max:255',
            'days' => 'required|integer|min:1|max:365',
            'sort_order' => 'required|integer|min:0|max:9999',
            'is_reserved' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_reserved'] = (bool) ($request->input('is_reserved', 0));
        $validated['is_active'] = (bool) ($request->input('is_active', 0));

        return $validated;
    }
}
