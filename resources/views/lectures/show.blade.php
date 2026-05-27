<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lecture->title }} - {{ $course->title }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f5f5f5; }
        .page { max-width: 1000px; margin:auto; padding:30px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .topbar a { color:#667eea; text-decoration:none; font-weight:600; }
        .card { background:white; padding:30px; border-radius:14px; box-shadow:0 10px 25px rgba(0,0,0,0.08); }
        .title { font-size:2rem; margin-bottom:14px; }
        .meta { color:#555; margin-bottom:20px; }
        .video-wrap { position:relative; padding-top:56.25%; background:#000; border-radius:12px; overflow:hidden; margin-bottom:30px; }
        .video-wrap iframe, .video-wrap video { position:absolute; top:0; left:0; width:100%; height:100%; }
        .content p { line-height:1.8; color:#444; }
        .status { display:inline-flex; padding:10px 14px; border-radius:999px; background:#eef2ff; color:#1d4ed8; margin-bottom:20px; }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar">
            <div>
                <a href="{{ route('home') }}">Home</a>
                <span style="margin:0 10px;color:#999;">/</span>
                <a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a>
            </div>
            @guest
                <a href="{{ route('login') }}">Login</a>
            @else
                <span>{{ auth()->user()->name }}</span>
            @endguest
        </div>

        @if($lecture->uploaded_video_url)
            <div class="video-wrap">
                <video controls>
                    <source src="{{ $lecture->uploaded_video_url }}" type="video/mp4">
                    Your browser does not support HTML5 video.
                </video>
            </div>
        @elseif($lecture->video_url)
            <div class="video-wrap">
                <iframe src="{{ $lecture->video_url }}" frameborder="0" allowfullscreen></iframe>
            </div>
        @endif

        <div class="card">
            @if($lecture->isFree())
                <div class="status">Free Lecture</div>
            @elseif($isPaidCourse && $isEnrolled)
                <div class="status">Paid lecture - enrolled</div>
            @else
                <div class="status">Paid lecture</div>
            @endif

            @if(session('success'))
                <div class="alert" style="background:#d1fae5;color:#065f46; margin-bottom:20px;">{{ session('success') }}</div>
            @endif

            <h1 class="title">{{ $lecture->title }}</h1>
            <div class="meta">Course: {{ $course->title }} | Lecture #{{ $lecture->order }}</div>
            <div class="content">
                <p>{{ $lecture->description }}</p>
                @if($lecture->pdf_notes_url)
                    <p style="margin-top:20px;"><a href="{{ $lecture->pdf_notes_url }}" target="_blank" style="color:#667eea; text-decoration:none; font-weight:600;">Download PDF notes for this lecture</a></p>
                @endif

                @if(auth()->check() && ($lecture->isFree() || ($isPaidCourse && $isEnrolled)))
                    <form action="{{ route('student.lectures.complete', $lecture) }}" method="POST" style="margin-top:20px;">
                        @csrf
                        @if($isCompleted)
                            <button type="submit" disabled style="background:#a7f3d0;color:#065f46;border:none;padding:12px 18px;border-radius:10px;cursor:default;">Completed</button>
                        @else
                            <button type="submit" style="background:#667eea;color:white;border:none;padding:12px 18px;border-radius:10px;cursor:pointer;">Mark as Completed</button>
                        @endif
                    </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
