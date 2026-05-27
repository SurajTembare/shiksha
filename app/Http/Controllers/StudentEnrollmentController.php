<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentEnrollmentController extends Controller
{
    public function enroll(Request $request, Course $course)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        // if already enrolled, redirect back
        $exists = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists();
        if ($exists) {
            return back()->with('info', 'You are already enrolled in this course.');
        }

        // For paid courses you may want to integrate payment here. For now we create the enrollment.
        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        return redirect()->route('student.courses')->with('success', 'Enrolled successfully. You can now access course lectures.');
    }
}
