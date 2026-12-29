<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // gather dynamic dashboard data
        $studentRole = \App\Models\Role::where('name', 'student')->first();
        $teacherRole = \App\Models\Role::where('name', 'teacher')->first();
        $parentRole = \App\Models\Role::where('name', 'parent')->first();

        $students = $studentRole ? $studentRole->users()->count() : 0;
        $teachers = $teacherRole ? $teacherRole->users()->count() : 0;
        $parents = $parentRole ? $parentRole->users()->count() : 0;

        // courses: use setting fallback
        $courses = \App\Models\Setting::get('dashboard_courses_count', 42);

        // role counts for sidebar card
        $roles = [
            'superadmin' => \App\Models\Role::where('name', 'superadmin')->first()?->users()->count() ?? 0,
            'teacher' => $teachers,
            'student' => $students,
            'parent' => $parents,
        ];

        // enrollment chart - last 6 months (students)
        $labels = [];
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $dt = now()->subMonths($i);
            $labels[] = $dt->format('M');
            $count = \App\Models\User::whereHas('roles', function ($q) {
                $q->where('name', 'student');
            })->whereYear('created_at', now()->subMonths($i)->year)
              ->whereMonth('created_at', now()->subMonths($i)->month)
              ->count();
            $data[] = $count;
        }

        // recent users as simple activity feed
        $recentUsers = \App\Models\User::with('roles')->latest()->take(6)->get();

        return view('admin.dashboard', compact('students','teachers','parents','courses','roles','labels','data','recentUsers'));
    }
}
