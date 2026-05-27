<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\Course;
use Illuminate\Http\Request;

class LectureController extends Controller
{
    public function index()
    {
        $lectures = Lecture::with('course')->get();
        return view('admin.lectures.index', compact('lectures'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admin.lectures.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'video_url' => 'nullable|url',
            'order' => 'required|integer',
        ]);

        Lecture::create($validated);
        
        return redirect()->route('admin.lectures.index')->with('success', 'Lecture created successfully!');
    }

    public function edit(Lecture $lecture)
    {
        $courses = Course::all();
        return view('admin.lectures.edit', compact('lecture', 'courses'));
    }

    public function update(Request $request, Lecture $lecture)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'video_url' => 'nullable|url',
            'order' => 'required|integer',
        ]);

        $lecture->update($validated);
        
        return redirect()->route('admin.lectures.index')->with('success', 'Lecture updated successfully!');
    }

    public function destroy(Lecture $lecture)
    {
        $lecture->delete();
        
        return redirect()->route('admin.lectures.index')->with('success', 'Lecture deleted successfully!');
    }
}
