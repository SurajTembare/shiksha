<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lecture;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        return view('welcome', compact('courses'));
    }

    public function showCourse(Course $course)
    {
        if (auth()->guest()) {
            return redirect()->guest(route('login'))->with('info', 'Please login to access this course.');
        }

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $enrolled = $user->isEnrolled($course);

        return view('courses.show', compact('course', 'enrolled'));
    }

    public function showLecture(Course $course, Lecture $lecture)
    {
        if (auth()->guest()) {
            return redirect()->guest(route('login'))->with('info', 'Please login to watch this lecture.');
        }

        if ($lecture->course_id !== $course->id) {
            abort(404);
        }

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $canWatch = $lecture->isFree() || $user->isEnrolled($course);
        $isPaidCourse = $course->isPaid();
        $isEnrolled = $user->isEnrolled($course);
        $isCompleted = $user->hasCompletedLecture($lecture);

        if (!$canWatch) {
            return redirect()->route('courses.show', $course)->with('error', 'Please enroll to watch paid lectures.');
        }

        return view('lectures.show', compact('course', 'lecture', 'isPaidCourse', 'isEnrolled', 'isCompleted'));
    }
}
