<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $courseCount = Course::count();
        $lectureCount = Lecture::count();
        $studentCount = User::where('role', 'student')->count();

        return view('admin.dashboard', compact('courseCount', 'lectureCount', 'studentCount'));
    }
}
