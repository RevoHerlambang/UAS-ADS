<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Informasi Puskesmas - Pelayanan Kesehatan Terpadu">
    <title>Login | Sistem Informasi Puskesmas</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:    #0F4C81;
            --primary-dark: #0a3560;
            --secondary:  #42A5F5;
            --accent:     #2ECC71;
            --bg-light:   #F8FAFC;
            --text-dark:  #1a2332;
            --text-muted: #6c757d;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, #1565C0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Decorative background circles */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }
        body::before {
            width: 500px; height: 500px;
            top: -150px; right: -100px;
        }
        body::after {
            width: 350px; height: 350px;
            bottom: -100px; left: -80px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
            padding: 1rem;
            position: relative;
            z-index: 2;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 8px 25px rgba(15, 76, 129, 0.35);
        }

        .brand-logo i { font-size: 2rem; color: white; }

        .brand-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        .brand-sub {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin: 0;
        }

        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .login-subtitle {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-bottom: 1.75rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-dark);
            margin-bottom: 0.4rem;
        }

        .form-control {
            border: 2px solid #e8ecf0;
            border-radius: 10px;
            padding: 0.65rem 1rem 0.65rem 2.75rem;
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: #fafbfc;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.12);
            background-color: white;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1rem;
            pointer-events: none;
        }

        .btn-toggle-password {
            position: absolute;
            right: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0;
            font-size: 1rem;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary), #1565C0);
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(15, 76, 129, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(15, 76, 129, 0.5);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        }

        .btn-login:active { transform: translateY(0); }

        .form-check-label { font-size: 0.85rem; }

        .is-invalid { border-color: #dc3545 !important; }
        .invalid-feedback { font-size: 0.8rem; }

        .demo-accounts {
            background: #f0f7ff;
            border: 1px solid #c8e1ff;
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1.5rem;
        }

        .demo-accounts h6 {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .demo-badge {
            font-size: 0.72rem;
            background: var(--primary);
            color: white;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
            margin: 0.15rem 0.15rem;
            display: inline-block;
            cursor: pointer;
            transition: background 0.2s;
        }

        .demo-badge:hover { background: var(--primary-dark); }

        .footer-info {
            text-align: center;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        {{-- Brand Header --}}
        <div class="brand-header mb-3 text-center">
            <div class="brand-logo">
                <i class="bi bi-hospital"></i>
            </div>
            <p class="brand-name">Sistem Informasi Puskesmas</p>
            <p class="brand-sub">Pelayanan Kesehatan Masyarakat Terpadu</p>
        </div>

        {{-- Login Card --}}
        <div class="login-card">
            <h4 class="login-title">Selamat Datang 👋</h4>
            <p class="login-subtitle">Masuk ke sistem untuk melanjutkan</p>

            {{-- Error Alert --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible d-flex align-items-center gap-2 py-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                    <div style="font-size: 0.85rem;">{{ $errors->first() }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Success Alert --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 py-2 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                    <div style="font-size: 0.85rem;">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" id="loginForm">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@puskesmas.local"
                            autocomplete="email"
                            required
                        >
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="btn-toggle-password" id="togglePassword" aria-label="Tampilkan/sembunyikan password">
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="mb-3 d-flex align-items-center justify-content-between">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-decoration-none" style="font-size: 0.85rem; font-weight: 500; color: var(--primary);">Lupa kata sandi?</a>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login" id="btnLogin">
                    <span id="btnText"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem</span>
                    <span id="btnLoading" class="d-none">
                        <span class="spinner-border spinner-border-sm me-2"></span>Memproses...
                    </span>
                </button>
            </form>

            {{-- Demo Accounts --}}
            <div class="demo-accounts">
                <h6><i class="bi bi-info-circle me-1"></i>Akun Demo</h6>
                <div>
                    <span class="demo-badge" onclick="fillLogin('admin@puskesmas.local')">Administrator</span>
                    <span class="demo-badge" onclick="fillLogin('dokter@puskesmas.local')">Dokter</span>
                    <span class="demo-badge" onclick="fillLogin('perawat@puskesmas.local')">Perawat</span>
                    <span class="demo-badge" onclick="fillLogin('apoteker@puskesmas.local')">Apoteker</span>
                    <span class="demo-badge" onclick="fillLogin('petugas@puskesmas.local')">Petugas</span>
                    <span class="demo-badge" onclick="fillLogin('pasien@puskesmas.local')">Pasien</span>
                </div>
                <p class="mb-0 mt-1" style="font-size:0.72rem;color:#555;">Semua akun: password = <strong>password</strong></p>
            </div>
        </div>

        {{-- Footer --}}
        <p class="footer-info">
            &copy; {{ date('Y') }} Sistem Informasi Puskesmas &mdash; v1.0.0
        </p>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const pwd  = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');

            if (pwd.type === 'password') {
                pwd.type  = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                pwd.type  = 'password';
                icon.className = 'bi bi-eye';
            }
        });

        // Show loading state on submit
        document.getElementById('loginForm').addEventListener('submit', function () {
            document.getElementById('btnText').classList.add('d-none');
            document.getElementById('btnLoading').classList.remove('d-none');
            document.getElementById('btnLogin').disabled = true;
        });

        // Fill demo account email
        function fillLogin(email) {
            document.getElementById('email').value    = email;
            document.getElementById('password').value = 'password';
            document.getElementById('email').focus();
        }
    </script>
</body>
</html>
