<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} - Shiksha</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f5f5f5; }
        .page { max-width: 1140px; margin: auto; padding: 30px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .topbar a { color:#667eea; text-decoration:none; font-weight:600; }
        .course-header { background:white; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.08); margin-bottom:25px; }
        .course-title { font-size:2.4rem; margin-bottom:10px; }
        .course-meta { display:flex; flex-wrap:wrap; gap:16px; color:#555; margin-top:20px; }
        .course-meta span { background:#eef2ff; padding:10px 14px; border-radius:8px; }
        .course-actions { margin-top:20px; display:flex; gap:12px; flex-wrap:wrap; }
        .btn, .btn-secondary { padding:14px 24px; border:none; border-radius:8px; cursor:pointer; text-decoration:none; display:inline-block; }
        .btn { background:#667eea; color:white; }
        .btn-secondary { background:white; color:#667eea; border:1px solid #667eea; }
        .course-body, .lecture-list { background:white; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.08); margin-bottom:25px; }
        .lecture-item { display:flex; justify-content:space-between; align-items:center; padding:16px 0; border-bottom:1px solid #eee; }
        .lecture-item:last-child { border-bottom:none; }
        .lecture-title { font-size:1rem; color:#222; font-weight:600; }
        .lecture-badge { padding:6px 12px; border-radius:999px; font-size:0.8rem; background:#e2e8f0; }
        .free-badge { background:#d1fae5; color:#065f46; }
        .paid-badge { background:#fee2e2; color:#b91c1c; }
        .alert { background:#fff4e5; color:#92400e; padding:18px 22px; border-radius:10px; margin-bottom:20px; }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar">
            <div>
                <a href="{{ route('home') }}">Home</a>
                <span style="margin:0 10px; color:#999;">/</span>
                <span>{{ $course->title }}</span>
            </div>
            @guest
                <a href="{{ route('login') }}">Login to enroll</a>
            @else
                <span>{{ auth()->user()->name }}</span>
            @endguest
        </div>

        @if(session('success'))
            <div class="alert" style="background:#d1fae5;color:#065f46;">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="alert" style="background:#eef2ff;color:#1e40af;">{{ session('info') }}</div>
        @endif

        <section class="course-header">
            <h1 class="course-title">{{ $course->title }}</h1>
            <p>{{ $course->description }}</p>
            <div class="course-meta">
                <span>Category: {{ $course->category }}</span>
                <span>Duration: {{ $course->duration }}</span>
                <span>Price: {{ $course->formattedPrice() }}</span>
            </div>
            <div class="course-actions">
                @if($course->isPaid() && auth()->check() && !auth()->user()->isEnrolled($course))
                    <form action="{{ route('student.courses.enroll', $course) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn">Enroll in this course</button>
                    </form>
                @elseif($course->isPaid() && auth()->check() && auth()->user()->isEnrolled($course))
                    <span class="btn-secondary">Enrolled</span>
                @elseif(!$course->isPaid())
                    <span class="btn-secondary">Free course</span>
                @endif
                <a href="{{ route('student.courses') }}" class="btn-secondary">Browse all courses</a>
            </div>
        </section>

        <section class="lecture-list">
            <h2>Course Lectures</h2>
            @forelse($course->lectures as $lecture)
                <div class="lecture-item">
                    <div>
                        <div class="lecture-title">{{ $lecture->order }}. {{ $lecture->title }}</div>
                        <div style="color:#555; margin-top:6px;">{{ Str::limit($lecture->description, 120) }}</div>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center;">
                        <span class="lecture-badge {{ $lecture->isFree() ? 'free-badge' : 'paid-badge' }}">
                            {{ $lecture->isFree() ? 'Free' : 'Paid' }}
                        </span>
                        @if($lecture->isFree() || auth()->check() && auth()->user()->isEnrolled($course))
                            <a href="{{ route('courses.lecture', [$course, $lecture]) }}" class="btn">Watch</a>
                        @else
                            <span class="btn-secondary">Enroll to watch</span>
                        @endif
                    </div>
                </div>
            @empty
                <p>No lectures have been added to this course yet.</p>
            @endforelse
        </section>
    </div>
</body>
</html>
