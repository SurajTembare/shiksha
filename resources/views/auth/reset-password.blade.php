<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Shiksha</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { width: 100%; max-width: 420px; background: white; border-radius: 20px; padding: 36px; box-shadow: 0 24px 80px rgba(0,0,0,0.16); }
        h2 { color: #334155; margin-bottom: 18px; text-align: center; }
        p { color: #475569; margin-bottom: 24px; line-height: 1.6; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; }
        input { width: 100%; padding: 14px 16px; border: 1px solid #d1d5db; border-radius: 12px; margin-bottom: 16px; }
        button { width: 100%; padding: 14px 16px; border: none; border-radius: 12px; background: #667eea; color: white; font-weight: 700; cursor: pointer; }
        .error { color: #dc2626; font-size: 0.95rem; margin-top: 8px; }
        .links { text-align: center; margin-top: 18px; }
        .links a { color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset your password</h2>
        <p>Enter a new password for your account.</p>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror

            <label for="password">New password</label>
            <input type="password" id="password" name="password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror

            <label for="password_confirmation">Confirm password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>

            <button type="submit">Reset password</button>
        </form>

        <div class="links">
            <p><a href="{{ route('login') }}">Back to login</a></p>
        </div>
    </div>
</body>
</html>
