<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lecture;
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
            'is_free' => 'nullable|boolean',
            'pdf_notes' => 'nullable|file|mimes:pdf|max:20480',
            'uploaded_video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-ms-wmv,video/x-matroska|max:51200',
        ]);

        if ($request->hasFile('pdf_notes')) {
            $pdf = $request->file('pdf_notes');
            $pdfName = time() . '_notes_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $pdf->getClientOriginalName());
            $pdfPath = 'uploads/lecture_notes/' . $pdfName;
            $pdf->move(public_path('uploads/lecture_notes'), $pdfName);
            $validated['pdf_notes_path'] = $pdfPath;
        }

        if ($request->hasFile('uploaded_video')) {
            $video = $request->file('uploaded_video');
            $videoName = time() . '_video_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $video->getClientOriginalName());
            $videoPath = 'uploads/lecture_videos/' . $videoName;
            $video->move(public_path('uploads/lecture_videos'), $videoName);
            $validated['uploaded_video_path'] = $videoPath;
        }

        $validated['is_free'] = $request->boolean('is_free');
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
            'is_free' => 'nullable|boolean',
            'pdf_notes' => 'nullable|file|mimes:pdf|max:20480',
            'uploaded_video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-ms-wmv,video/x-matroska|max:51200',
        ]);

        if ($request->hasFile('pdf_notes')) {
            if ($lecture->pdf_notes_path && file_exists(public_path($lecture->pdf_notes_path))) {
                @unlink(public_path($lecture->pdf_notes_path));
            }
            $pdf = $request->file('pdf_notes');
            $pdfName = time() . '_notes_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $pdf->getClientOriginalName());
            $pdfPath = 'uploads/lecture_notes/' . $pdfName;
            $pdf->move(public_path('uploads/lecture_notes'), $pdfName);
            $validated['pdf_notes_path'] = $pdfPath;
        }

        if ($request->hasFile('uploaded_video')) {
            if ($lecture->uploaded_video_path && file_exists(public_path($lecture->uploaded_video_path))) {
                @unlink(public_path($lecture->uploaded_video_path));
            }
            $video = $request->file('uploaded_video');
            $videoName = time() . '_video_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $video->getClientOriginalName());
            $videoPath = 'uploads/lecture_videos/' . $videoName;
            $video->move(public_path('uploads/lecture_videos'), $videoName);
            $validated['uploaded_video_path'] = $videoPath;
        }

        $validated['is_free'] = $request->boolean('is_free');
        $lecture->update($validated);

        return redirect()->route('admin.lectures.index')->with('success', 'Lecture updated successfully!');
    }

    public function destroy(Lecture $lecture)
    {
        $lecture->delete();

        return redirect()->route('admin.lectures.index')->with('success', 'Lecture deleted successfully!');
    }
}
