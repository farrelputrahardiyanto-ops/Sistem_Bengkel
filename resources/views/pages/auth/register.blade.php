<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #F5A623;
            --gold-dark: #D4891A;
            --gold-glow: rgba(245,166,35,.35);
            --radius: 16px;
            --danger: #e53e3e;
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
                linear-gradient(135deg, rgba(0,0,0,.72), rgba(0,0,0,.60)),
                url('{{ asset("images/bg-login.jpg") }}') center/cover no-repeat fixed;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            padding: 38px 40px;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 24px 65px rgba(0,0,0,.4);
        }

        .register-title {
            margin: 0 0 6px;
            color: #111;
            font-family: 'Sora', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            text-align: center;
        }

        .register-subtitle {
            margin: 0 0 28px;
            color: #888;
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
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            transition: box-shadow .2s;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 3px var(--gold-glow);
        }

        .input-group-text {
            padding: 0 15px;
            color: #888;
            background: #f7f7f7;
            border: 1.5px solid #e8e8e8;
            border-right: 0;
        }

        .form-control {
            height: 49px;
            padding-left: 4px;
            color: #222;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
                        border: 1.5px solid #e8e8e8;
            border-left: 0;
            border-radius: 0 var(--radius) var(--radius) 0 !important;
            box-shadow: none !important;
        }

        .form-control:focus {
            background: #fffdf7;
            border-color: var(--gold);
        }

        .form-control::placeholder { color: #bbb; }

        .input-group.is-invalid .input-group-text,
        .input-group.is-invalid .form-control,
        .form-control.is-invalid {
            border-color: var(--danger) !important;
        }

        .pass-wrapper { position: relative; }
        .pass-wrapper .form-control { padding-right: 44px; }

        .pass-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            z-index: 5;
            padding: 0;
            color: #aaa;
            font-size: 17px;
            line-height: 1;
            background: none;
            border: 0;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .pass-toggle:hover { color: var(--gold-dark); }

        .laravel-error {
            margin-top: 5px;
            color: var(--danger);
            font-size: 12px;
        }

        .btn-register {
            height: 50px;
            color: #111;
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            background: var(--gold);
            border: 0;
            border-radius: var(--radius);
            transition: background .2s, transform .2s, box-shadow .2s;
        }

        .btn-register:hover {
            color: #111;
            background: var(--gold-dark);
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(245,166,35,.3);
        }

        .login-link, .home-link {
            color: var(--gold-dark);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover, .home-link:hover {
            color: var(--gold);
            text-decoration: underline;
        }

        .home-link {
            display: inline-block;
            margin-bottom: 22px;
            font-size: 13px;
            font-weight: 600;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: #ccc;
            font-size: 12px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #eee;
        }

        .alert-float {
            position: fixed;
            top: 20px;
            left: 50%;
            z-index: 9999;
            width: min(480px, calc(100% - 32px));
            transform: translateX(-50%);
            box-shadow: 0 8px 28px rgba(0,0,0,.18);
        }

        @media (max-width: 480px) {
            body { padding: 16px 12px; }
            .register-card { padding: 30px 22px; border-radius: 20px; }
            .register-title { font-size: 1.55rem; }
        }
    </style>
</head>
<body>
        <main class="register-card">
        <a href="{{ url('/') }}" class="home-link">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>

        <h1 class="register-title">Buat Akun Baru</h1>
        <p class="register-subtitle">Lengkapi data berikut untuk mendaftar.</p>

        <form action="{{ route('register.post') }}" method="POST" id="registerForm">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <div class="input-group {{ $errors->has('name') ? 'is-invalid' : '' }}">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" id="name" name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name') }}" placeholder="Nama lengkap kamu"
                        maxlength="100" autocomplete="name" required>
                </div>
                @error('name')
                    <div class="laravel-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group {{ $errors->has('email') ? 'is-invalid' : '' }}">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" id="email" name="email"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email') }}" placeholder="kamu@email.com"
                        autocomplete="email" required>
                </div>
                @error('email')
                    <div class="laravel-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_whatsapp" class="form-label">Nomor WhatsApp</label>
                <div class="input-group {{ $errors->has('no_whatsapp') ? 'is-invalid' : '' }}">
                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                    <input type="tel" id="no_whatsapp" name="no_whatsapp"
                        class="form-control {{ $errors->has('no_whatsapp') ? 'is-invalid' : '' }}"
                        value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx"
                        maxlength="20" autocomplete="tel" required>
                </div>
                @error('no_whatsapp')
                    <div class="laravel-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="passwordInput" class="form-label">Kata Sandi</label>
                <div class="input-group {{ $errors->has('password') ? 'is-invalid' : '' }}">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <div class="pass-wrapper flex-grow-1 d-flex">
                        <input type="password" id="passwordInput" name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                        <button type="button" class="pass-toggle" data-toggle-password="passwordInput" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>
                @error('password')
                    <div class="laravel-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-4">
                <label for="passwordConfirm" class="form-label">Konfirmasi Kata Sandi</label>
                <div class="input-group" id="confirmGroup">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <div class="pass-wrapper flex-grow-1 d-flex">
                        <input type="password" id="passwordConfirm" name="password_confirmation"
                            class="form-control" placeholder="Ulangi kata sandi"
                            autocomplete="new-password" required>
                        <button type="button" class="pass-toggle" data-toggle-password="passwordConfirm" aria-label="Tampilkan konfirmasi kata sandi">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>
                <div class="laravel-error d-none" id="confirmError">
                    <i class="bi bi-exclamation-circle me-1"></i>Kata sandi tidak cocok.
                </div>
            </div>

            <button type="submit" class="btn btn-register w-100">
                Buat Akun <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
            </button>
        </form>

        <div class="divider">atau</div>
        <p class="mb-0 text-center" style="color:#888; font-size:13px;">
            Sudah punya akun? <a href="{{ route('login') }}" class="login-link">Masuk di sini</a>
        </p>
    </main>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show alert-float" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show alert-float" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <script src="{{ asset('assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Tampilkan/sembunyikan kedua input password.
        document.querySelectorAll('[data-toggle-password]').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                const icon = button.querySelector('i');
                const show = input.type === 'password';

                input.type = show ? 'text' : 'password';
                icon.className = show ? 'bi bi-eye' : 'bi bi-eye-slash';
            });
        });

        // Validasi konfirmasi password sebelum form dikirim.
        const registerForm = document.getElementById('registerForm');
        const passwordInput = document.getElementById('passwordInput');
        const passwordConfirm = document.getElementById('passwordConfirm');
        const confirmError = document.getElementById('confirmError');

        function validateConfirm() {
            const mismatch = passwordConfirm.value !== '' && passwordInput.value !== passwordConfirm.value;
            passwordConfirm.classList.toggle('is-invalid', mismatch);
            confirmError.classList.toggle('d-none', !mismatch);
            return !mismatch;
        }

        passwordInput.addEventListener('input', validateConfirm);
        passwordConfirm.addEventListener('input', validateConfirm);

        registerForm.addEventListener('submit', event => {
            if (passwordInput.value !== passwordConfirm.value) {
                event.preventDefault();
                validateConfirm();
                passwordConfirm.focus();
            }
        });

        // Nomor WhatsApp hanya menerima angka, +, - dan spasi.
        document.getElementById('no_whatsapp').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+\-\s]/g, '');
        });
    </script>
</body>
</html>

