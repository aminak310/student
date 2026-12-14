<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .auth-title { font-size: 22px; font-weight: 700; color: #1e2a3a; margin-bottom: 4px; }
        .auth-sub { color: #6c757d; font-size: 14px; margin-bottom: 28px; }
        .form-control { border-radius: 8px; padding: 10px 14px; border: 1.5px solid #e0e0e0; }
        .form-control:focus { border-color: #4e9af1; box-shadow: 0 0 0 3px rgba(78,154,241,0.1); }
        .btn-primary { background: #4e9af1; border: none; border-radius: 8px; padding: 11px; font-weight: 600; }
        .btn-primary:hover { background: #2176d2; }
        label { font-weight: 500; font-size: 14px; color: #374151; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-title">Sign In</div>
    <div class="auth-sub">Welcome back! Please enter your credentials.</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control mt-1 @error('email') is-invalid @enderror"
                   placeholder="you@example.com" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password"
                   class="form-control mt-1 @error('password') is-invalid @enderror"
                   placeholder="••••••••" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:13px;">Remember Me</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-primary text-decoration-none" style="font-size:13px;">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-100">Sign In</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0" style="font-size:13px;">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">Register</a>
    </p>
</div>
</body>
</html>
