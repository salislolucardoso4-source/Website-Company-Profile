<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login | Lolucloud Enterprise</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #060913;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.7);
        }
        .form-control {
            background-color: #090e1c !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #fff !important;
            padding: 12px 16px;
        }
        .form-control:focus {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 0.25rem rgba(2, 132, 199, 0.25) !important;
        }
        .btn-login {
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: #fff;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 20px rgba(2, 132, 199, 0.4);
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #0369a1, #1d4ed8);
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <div class="rounded-3 p-3 bg-primary bg-opacity-20 text-primary d-inline-block fs-2 mb-2">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h4 class="text-white fw-bold mb-1">Enterprise Admin Portal</h4>
            <p class="text-muted small">Lolucloud &bull; CS Networking &bull; Salis Consulting</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small mb-4">
                <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-light small fw-bold">Admin Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@lolucloud.com') }}" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label text-light small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" class="form-control" value="password123" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input bg-dark border-secondary" type="checkbox" name="remember" id="rememberMe" checked>
                    <label class="form-check-label text-muted small" for="rememberMe">Remember Session</label>
                </div>
                <a href="{{ route('home') }}" class="text-info small text-decoration-none">Back to Website</a>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> Authenticate & Enter Console
            </button>
        </form>

        <div class="text-center text-muted small mt-4 pt-3 border-top border-secondary">
            Default credentials prefilled for testing: <br>
            <code class="text-info">admin@lolucloud.com</code> / <code class="text-info">password123</code>
        </div>
    </div>

</body>
</html>
