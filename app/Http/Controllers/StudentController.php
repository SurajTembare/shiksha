<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lecture;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function courses()
    {
        $courses = Course::with('lectures')->get();

        $enrollments = [];
        if (auth()->check()) {
            $rows = \App\Models\Enrollment::where('user_id', auth()->id())->get()->keyBy('course_id');
            foreach ($rows as $courseId => $row) {
                $enrollments[$courseId] = $row;
            }
        }

        return view('student.courses', compact('courses', 'enrollments'));
    }

    public function profile()
    {
        $user = auth()->user();

        return view('student.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $image->getClientOriginalName());
            $destination = public_path('profile_images');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $image->move($destination, $filename);
            $validated['profile_image'] = $filename;
        }

        $user->update($validated);

        return redirect()->route('student.profile')->with('success', 'Your profile has been updated successfully.');
    }

    public function myCourses()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $courses = $user->enrolledCourses()->with('lectures')->get();

        return view('student.my_courses', compact('courses'));
    }

    public function progress()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $courses = $user->enrolledCourses()->with('lectures')->get();
        $completedLectureIds = $user->completedLectures()->pluck('lecture_id')->all();

        $totalLectures = $courses->sum(function ($course) {
            return $course->lectures->count();
        });

        $completedLectures = count($completedLectureIds);
        $completionRate = $totalLectures ? (int) round($completedLectures * 100 / $totalLectures) : 0;

        $courseProgress = $courses->map(function ($course) use ($completedLectureIds) {
            $completed = $course->lectures->filter(function ($lecture) use ($completedLectureIds) {
                return in_array($lecture->id, $completedLectureIds, true);
            })->count();

            $total = $course->lectures->count();

            return (object) [
                'course' => $course,
                'completed' => $completed,
                'total' => $total,
                'rate' => $total ? (int) round($completed * 100 / $total) : 0,
            ];
        });

        return view('student.progress', compact('courses', 'completedLectures', 'totalLectures', 'completionRate', 'courseProgress'));
    }

    public function completeLecture(Request $request, Lecture $lecture)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $course = $lecture->course;

        if (! $lecture->isFree() && ! $user->isEnrolled($course)) {
            return redirect()->route('courses.show', $course)->with('error', 'Please enroll to complete this lecture.');
        }

        $user->completedLectures()->syncWithoutDetaching([
            $lecture->id => ['completed_at' => now()],
        ]);

        return redirect()->route('courses.lecture', [$course, $lecture])->with('success', 'Lecture marked complete.');
    }

    public function enroll(Request $request, Course $course)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($course->isPaid()) {
            $user->enrolledCourses()->syncWithoutDetaching([$course->id]);
            return redirect()->route('courses.show', $course)->with('success', 'You are now enrolled in this course.');
        }

        return redirect()->route('courses.show', $course)->with('info', 'This course is free, all lectures are available.');
    }
}