<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height:100vh; margin:0; background:#f5f7fb; display:flex; align-items:center; justify-content:center; padding:24px; font-family:system-ui,-apple-system,"Segoe UI",sans-serif; }
        .auth-card { width:100%; max-width:420px; background:#fff; border:1px solid #edf0f5; border-radius:16px; box-shadow:0 10px 35px rgba(15,23,42,.08); padding:36px; }
        .auth-icon { width:52px; height:52px; border-radius:12px; background:#eaf2ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:23px; margin-bottom:18px; }
        .form-label { color:#374151; font-size:14px; font-weight:600; margin-bottom:7px; }
        .form-control { min-height:46px; border:1px solid #dfe4ea; border-radius:8px; padding:10px 12px; }
        .form-control:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.10); }
        .auth-button { min-height:46px; border:0; border-radius:8px; background:#2563eb; font-weight:600; }
        .auth-button:hover { background:#1d4ed8; }
        @media (max-width:480px) { body{padding:16px}.auth-card{padding:26px 20px} }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-icon"><i class="bi bi-shield-lock"></i></div>
        <h4 class="fw-bold mb-1">Reset Password</h4>
        <p class="text-muted small mb-4">Create a new password for your account.</p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimum 8 characters" required autocomplete="new-password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" placeholder="Re-enter password" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary auth-button w-100">Reset Password</button>
        </form>

        <div class="text-center mt-4 small">
            <a href="{{ route('login') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>Back to login
            </a>
        </div>
    </div>
</body>
</html>
