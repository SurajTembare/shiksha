<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lecture - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        .container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        .form-actions {
            display: flex;
            gap: 10px;
        }
        .btn-save {
            padding: 12px 30px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-save:hover {
            background-color: #764ba2;
        }
        .btn-cancel {
            padding: 12px 30px;
            background-color: #999;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel:hover {
            background-color: #777;
        }
        .error {
            color: #ff6b6b;
            font-size: 0.9rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>🎓 Shiksha Admin</h2>
            <ul>
                <li><a href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
                <li><a href="{{ route('admin.courses.index') }}">📚 Courses</a></li>
                <li><a href="{{ route('admin.courses.create') }}">➕ Add Course</a></li>
                <li><a href="{{ route('admin.lectures.index') }}">🎥 Lectures</a></li>
                <li><a href="{{ route('admin.lectures.create') }}">➕ Add Lecture</a></li>
                <li><a href="{{ route('home') }}" target="_blank">🌐 View Website</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 30px;">
                @csrf
                <button type="submit" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.2); color: white; border: none; border-radius: 5px; cursor: pointer;">Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>✏️ Edit Lecture</h1>
            </div>

            <div class="form-container">
                <form action="{{ route('admin.lectures.update', $lecture) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="course_id">Select Course</label>
                        <select id="course_id" name="course_id" required>
                            <option value="">-- Select a Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id', $lecture->course_id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="title">Lecture Title</label>
                        <input type="text" id="title" name="title" required value="{{ old('title', $lecture->title) }}">
                        @error('title')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="order">Order</label>
                        <input type="number" id="order" name="order" required value="{{ old('order', $lecture->order) }}">
                        @error('order')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="video_url">Video URL (Optional)</label>
                        <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $lecture->video_url) }}">
                        @error('video_url')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="uploaded_video">Upload Lecture Video (MP4/MOV/AVI/WMV/MKV)</label>
                        <input type="file" id="uploaded_video" name="uploaded_video" accept="video/*">
                        @error('uploaded_video')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        @if($lecture->uploaded_video_path)
                            <p>Current video: <a href="{{ asset($lecture->uploaded_video_path) }}" target="_blank">View uploaded video</a></p>
                        @endif
                        <small>If you have a recorded lecture file, upload it here instead of using a URL.</small>
                    </div>

                    <div class="form-group">
                        <label for="pdf_notes">Upload PDF Notes</label>
                        <input type="file" id="pdf_notes" name="pdf_notes" accept="application/pdf">
                        @error('pdf_notes')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        @if($lecture->pdf_notes_path)
                            <p>Current notes: <a href="{{ asset($lecture->pdf_notes_path) }}" target="_blank">Download existing PDF</a></p>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="is_free">Free Lecture?</label>
                        <input type="checkbox" id="is_free" name="is_free" value="1" {{ old('is_free', $lecture->is_free) ? 'checked' : '' }}>
                        <small>Check to allow all students to watch this lecture without enrollment.</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" required>{{ old('description', $lecture->description) }}</textarea>
                        @error('description')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">💾 Update Lecture</button>
                        <a href="{{ route('admin.lectures.index') }}" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
