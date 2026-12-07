<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Masuk</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #F5A623;
            --gold-dark: #D4891A;
            --gold-glow: rgba(245,166,35,0.25);
            --dark-1: #0D0D0D;
            --text-muted: #888;
            --radius: 12px;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Sans', sans-serif;
            background:
                linear-gradient(135deg, rgba(0,0,0,0.72), rgba(0,0,0,0.60)),
                url('{{ asset("images/bg-login.jpg") }}') center/cover no-repeat fixed;
        }

 .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            width: 100%;
            padding: 40px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 18px 55px rgba(0,0,0,0.30);
        }

        .login-title {
            margin: 0 0 8px;
            color: #111;
            font-family: 'Sora', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
        }

        .login-subtitle {
            margin: 0 0 28px;
            color: var(--text-muted);
            font-size: 14px;
            text-align: center;
        }

        .form-label {
            margin-bottom: 7px;
            color: #333;
            font-size: 13px;
            font-weight: 600;
        }

        .input-group {
            border-radius: var(--radius);
        }

        .input-group-text {
            padding: 0 14px;
            color: #888;
            background: #f7f7f7;
            border: 1px solid #e8e8e8;
            border-right: 0;
            border-radius: var(--radius) 0 0 var(--radius) !important;
        }

        .form-control {
            min-height: 48px;
            padding-left: 4px;
            color: #222;
            background: #fff;
            border: 1px solid #e8e8e8;
            border-left: 0;
            border-radius: 0 var(--radius) var(--radius) 0 !important;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            box-shadow: none !important;
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: var(--gold);
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 3px var(--gold-glow);
        }
                .form-control::placeholder { color: #bbb; }

        .pass-wrapper {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .pass-wrapper .form-control {
            width: 100%;
            padding-right: 44px;
        }

        .pass-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            z-index: 5;
            padding: 0;
            color: #999;
            background: none;
            border: 0;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .pass-toggle:hover { color: var(--gold-dark); }

        .btn-login {
            min-height: 48px;
            color: #111;
            background: var(--gold);
            border: 0;
            border-radius: var(--radius);
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            transition: background .2s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            color: #111;
            background: var(--gold-dark);
        }

        .register-text {
            margin: 22px 0 0;
            color: #888;
            font-size: 13px;
            text-align: center;
        }

        .register-link {
            color: var(--gold-dark);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: var(--gold);
            text-decoration: underline;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 0 0 18px 2px;
            color: #fff;
            font-size: 13px;
            text-decoration: none;
            transition: color .2s ease;
        }

        .back-home:hover { color: var(--gold); }

        .alert-float {
            position: fixed;
            top: 20px;
            left: 50%;
            z-index: 9999;
            width: min(420px, calc(100% - 32px));
            transform: translateX(-50%);
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(0,0,0,0.18);
        }

        @media (max-width: 480px) {
            body { padding: 20px 14px; }
            .login-card { padding: 30px 22px; border-radius: 15px; }
            .login-title { font-size: 1.55rem; }
        }
    </style>
</head>
<body>
    <main class="login-wrapper">
        <a href="{{ url('/') }}" class="back-home">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda
        </a>

        <section class="login-card">
            <h1 class="login-title">Login</h1>
            <p class="login-subtitle">Masuk ke akun kamu untuk melanjutkan.</p>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            id="email"
                            class="form-control"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="kamu@email.com"
                            autocomplete="email"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="passwordInput" class="form-label">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <div class="pass-wrapper">
                            <input
                                type="password"
                                id="passwordInput"
                                class="form-control"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="pass-toggle" id="togglePass" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Masuk <i class="bi bi-arrow-right-short"></i>
                </button>
            </form>

            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}" class="register-link">Register</a>
            </p>
        </section>
    </main>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show alert-float" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <script src="{{ asset('assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        const togglePass = document.getElementById('togglePass');
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePass.addEventListener('click', () => {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
