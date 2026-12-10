<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e2a3a 0%, #2e3f54 50%, #1a5276 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .logo {
            width: 68px;
            height: 68px;
            background: linear-gradient(135deg, #4e9af1, #1a5276);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
            color: #fff;
            font-weight: 700;
        }

        h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1e2a3a;
            margin-bottom: 6px;
        }

        p {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .btn-login {
            display: block;
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #4e9af1, #1a5276);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 12px;
            transition: opacity 0.2s;
        }

        .btn-login:hover { opacity: 0.88; color: #fff; }

        .btn-register {
            display: block;
            width: 100%;
            padding: 13px;
            background: #fff;
            color: #1e2a3a;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.2s;
        }

        .btn-register:hover { border-color: #4e9af1; color: #1e2a3a; }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 16px 0;
            color: #adb5bd;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }
    </style>
</head>
<body>

    <div class="card">

        <div class="logo">
            {{ strtoupper(substr(config('app.name', 'L'), 0, 1)) }}
        </div>

        <h2>{{ config('app.name', 'Laravel') }}</h2>
        <p>Welcome back! Sign in to your account or create a new one.</p>

        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="btn-login">Sign In</a>
        @endif

        <div class="divider">or</div>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn-register">Create Account</a>
        @endif

    </div>

</body>
</html>
