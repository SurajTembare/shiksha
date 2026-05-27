<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register - Shiksha</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .login-container {
            background: rgba(15, 23, 42, 0.95);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 80px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        h2 {
            text-align: center;
            color: #7c3aed;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-weight: 600;
        }
        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #334155;
            border-radius: 10px;
            background: #0f172a;
            color: white;
            font-size: 1rem;
        }
        input:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.12);
        }
        .btn-register {
            width: 100%;
            padding: 14px 16px;
            background-color: #7c3aed;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.25s ease;
        }
        .btn-register:hover {
            background-color: #5b21b6;
        }
        .links {
            text-align: center;
            margin-top: 20px;
            color: #cbd5e1;
        }
        .links a {
            color: #7c3aed;
            text-decoration: none;
            font-weight: 600;
        }
        .error {
            color: #fb7185;
            font-size: 0.95rem;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Registration</h2>
        <form action="{{ route('admin.register.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required value="{{ old('name') }}">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required value="{{ old('email') }}">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn-register">Register as Admin</button>
        </form>
        <div class="links">
            <p>Already have an admin account? <a href="{{ route('admin.login') }}">Login here</a></p>
            <p>Back to <a href="{{ route('login') }}">user login</a></p>
        </div>
    </div>
</body>
</html>
