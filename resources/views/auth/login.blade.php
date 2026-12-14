<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Workshop IT</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #d1fae5 0%, #6ee7b7 55%, #34d399 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(6, 95, 70, 0.16);
            background-color: #ffffff;
        }
        .badge-icon {
            width: 64px;
            height: 64px;
            background-color: #d1fae5;
            color: #059669;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 12px;
        }
        .btn-green {
            background-color: #10b981;
            border-color: #10b981;
            color: #ffffff;
            padding: 10px;
            border-radius: 8px;
        }
        .btn-green:hover {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
        }
        .link-green {
            color: #059669;
        }
        .link-green:hover {
            color: #047857;
        }
    </style>
</head>
<body>
    <div class="card login-card p-4 p-md-5 mx-3">
        <div class="text-center mb-4">
            <div class="badge-icon">IT</div>
            <h4 class="fw-bold text-dark mb-1">Login Administrator</h4>
            <p class="text-muted small mb-0">Sistem Informasi Workshop IT</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn btn-green w-100 fw-semibold shadow-sm">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-decoration-none small fw-semibold link-green">
                &larr; Kembali ke Halaman Utama
            </a>
        </div>
    </div>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
