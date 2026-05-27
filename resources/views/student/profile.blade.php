<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Shiksha</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7fb; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; position: fixed; top: 0; left: 0; right: 0; z-index: 100; }
        .navbar h1 { font-size: 1.5rem; }
        .nav-links { display: flex; align-items: center; gap: 16px; }
        .nav-links a { color: white; text-decoration: none; font-weight: 600; }
        .nav-links a:hover { text-decoration: underline; }
        .logout-btn { background: #ff6b6b; color: white; padding: 10px 18px; border: none; border-radius: 8px; cursor: pointer; }
        .page { max-width: 1040px; margin: 100px auto 40px; padding: 0 24px; }
        .page h2 { color: #1e293b; margin-bottom: 16px; }
        .grid { display: grid; grid-template-columns: 320px 1fr; gap: 24px; }
        .panel { background: white; border-radius: 18px; box-shadow: 0 18px 45px rgba(15,23,42,0.08); padding: 26px; }
        .avatar { width: 100%; border-radius: 18px; object-fit: cover; }
        .avatar-frame { width: 100%; max-width: 320px; margin: 0 auto 24px; text-align: center; }
        .avatar-frame img { width: 180px; height: 180px; border-radius: 50%; border: 5px solid rgba(102,126,234,0.22); object-fit: cover; }
        .section-title { font-size: 1.05rem; margin-bottom: 14px; color: #334155; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; }
        input { width: 100%; padding: 14px 16px; border-radius: 12px; border: 1px solid #cbd5e1; background: #f8fafc; }
        button { background: #667eea; color: white; border: none; padding: 14px 22px; border-radius: 12px; font-weight: 700; cursor: pointer; }
        .success { background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 14px 18px; margin-bottom: 20px; border-radius: 12px; }
        .error { color: #dc2626; margin-top: 6px; font-size: 0.95rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🎓 Shiksha</h1>
        <div class="nav-links">
            <a href="{{ route('student.dashboard') }}">Dashboard</a>
            <a href="{{ route('student.profile') }}">My Profile</a>
            <a href="{{ route('student.courses') }}">Courses</a>
            <a href="{{ route('student.my_courses') }}">My Courses</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <main class="page">
        <h2>My Student Profile</h2>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="grid">
            <section class="panel">
                <div class="avatar-frame">
                    <img src="{{ $user->profile_image_url }}" alt="Profile image for {{ $user->name }}">
                    <h3 style="margin-top: 18px; color: #0f172a;">{{ $user->name }}</h3>
                    <p style="color: #64748b;">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="section-title">Student details</p>
                    <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                    <p><strong>Member since:</strong> {{ $user->created_at->format('M j, Y') }}</p>
                </div>
            </section>

            <section class="panel">
                <div class="section-title">Edit your profile</div>
                <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="profile_image">Profile picture</label>
                        <input type="file" id="profile_image" name="profile_image" accept="image/*">
                        @error('profile_image')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit">Save changes</button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
