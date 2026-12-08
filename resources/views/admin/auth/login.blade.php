<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login | {{ \App\Models\Setting::get('site_title', 'Lolucloud Enterprise') }}</title>

    @if($siteFavicon = \App\Models\Setting::get('site_favicon'))
        <link rel="icon" type="image/png" href="{{ str_starts_with($siteFavicon, 'http') ? $siteFavicon : asset(ltrim($siteFavicon, '/')) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('uploads/branding/lolucloud-favicon.png') }}">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fffaf5;
            background-image:
                radial-gradient(circle at 12% 18%, rgba(249, 115, 22, 0.16) 0%, transparent 42%),
                radial-gradient(circle at 88% 82%, rgba(234, 88, 12, 0.14) 0%, transparent 45%),
                radial-gradient(rgba(249, 115, 22, 0.08) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 28px 28px;
            color: #1c1917;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-card {
            width: 100%;
            max-width: 455px;
            background: #ffffff;
            border: 1px solid #fed7aa;
            border-radius: 24px;
            padding: 42px 38px;
            box-shadow: 0 24px 65px rgba(194, 65, 12, 0.14);
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #f97316, #fb923c, #ea580c);
        }

        .login-brand-emblem {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            color: #ffffff;
            box-shadow: 0 10px 26px rgba(249, 115, 22, 0.4);
            margin-bottom: 16px;
        }

        .form-control {
            background-color: #ffffff !important;
            border: 1px solid #e7e5e4 !important;
            color: #1c1917 !important;
            padding: 12px 14px;
            border-radius: 12px;
        }
        .form-control:focus {
            border-color: #f97316 !important;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2) !important;
        }
        .input-group-text {
            background-color: #fff7ed !important;
            border: 1px solid #e7e5e4 !important;
            color: #ea580c !important;
            border-radius: 12px;
        }

        .btn-login {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: #ffffff;
            font-weight: 700;
            padding: 13px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 22px rgba(249, 115, 22, 0.38);
            transition: all 0.25s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(234, 88, 12, 0.48);
        }

        .security-pill {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #c2410c;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            @if($loginLogo = \App\Models\Setting::get('site_logo'))
                <img src="{{ str_starts_with($loginLogo, 'http') ? $loginLogo : asset(ltrim($loginLogo, '/')) }}" alt="Logo" style="height: 68px; width: auto; object-fit: contain;" class="mb-3">
            @else
                <div class="login-brand-emblem">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
            @endif
            <h4 class="fw-extrabold mb-1" style="color: #1c1917; letter-spacing: -0.3px;">Enterprise Admin Portal</h4>
            <p class="small mb-2" style="color: #78716c;">Lolucloud &bull; CS Networking &bull; Salis Consulting</p>
            <span class="security-pill">
                <i class="bi bi-lock-fill"></i> Encrypted Session &bull; SRE Console
            </span>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small mb-4">
                <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-bold" style="color: #44403c;">Admin Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@lolucloud.com') }}" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold" style="color: #44403c;">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                    <input type="password" name="password" id="adminPasswordInput" class="form-control" value="password123" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePwd()" style="border-color: #e7e5e4; border-radius: 0 12px 12px 0;">
                        <i class="bi bi-eye" style="color: #ea580c;" id="pwdEyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberMe" checked>
                    <label class="form-check-label small" style="color: #57534e;" for="rememberMe">Remember Session</label>
                </div>
                <a href="{{ route('home') }}" class="small text-decoration-none fw-bold" style="color: #ea580c;">
                    <i class="bi bi-arrow-left me-1"></i> Back to Website
                </a>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> Authenticate & Enter Console
            </button>
        </form>

        <div class="text-center small mt-4 pt-3 border-top" style="color: #78716c; border-color: #f1e6dc !important;">
            Default credentials prefilled for testing: <br>
            <code style="color: #ea580c;">admin@lolucloud.com</code> / <code style="color: #ea580c;">password123</code>
        </div>
    </div>

    <script>
        function togglePwd() {
            const inp = document.getElementById('adminPasswordInput');
            const icon = document.getElementById('pwdEyeIcon');
            if (inp.type === 'password') {
                inp.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                inp.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</body>
</html>
