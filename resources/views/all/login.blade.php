<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ $setting->website_name ?? 'Classmeet' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-900: #0b2545;
            --navy-700: #134074;
            --navy-500: #2f5d8a;
            --gold-500: #d4a017;
            --paper: #ffffff;
            --paper-soft: #f2f6fb;
            --ink: #12263a;
            --ink-soft: #4f6272;
            --line: #d9e3ee;
            --danger-bg: #fdecec;
            --danger-line: #f5c2c2;
            --danger-text: #8a1f1f;
            --success-bg: #e9f7ee;
            --success-line: #c0e5cc;
            --success-text: #175b2e;
            --radius-lg: 20px;
            --radius-md: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Nunito Sans", sans-serif;
            color: var(--ink);
            background:
                linear-gradient(165deg, rgba(19, 64, 116, 0.96), rgba(11, 37, 69, 0.98)),
                repeating-linear-gradient(
                    -45deg,
                    rgba(255, 255, 255, 0.03) 0,
                    rgba(255, 255, 255, 0.03) 8px,
                    rgba(255, 255, 255, 0) 8px,
                    rgba(255, 255, 255, 0) 16px
                );
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }

        .login-shell {
            width: min(1040px, 100%);
            background: var(--paper);
            border-radius: var(--radius-lg);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 52px rgba(6, 20, 38, 0.4);
        }

        .panel-brand {
            background: linear-gradient(180deg, var(--paper-soft), #eaf1f9);
            padding: 36px 34px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .school-ribbon {
            display: inline-flex;
            display: flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: rgba(19, 64, 116, 0.12);
            color: var(--navy-700);
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 62px;
            height: 62px;
            border-radius: 14px;
            object-fit: cover;
            border: 2px solid rgba(19, 64, 116, 0.14);
            background: #fff;
        }

        .brand-logo-fallback {
            width: 62px;
            height: 62px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--navy-700), var(--navy-900));
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .brand-name {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--navy-900);
        }

        .brand-sub {
            margin: 2px 0 0;
            color: var(--ink-soft);
            font-size: 0.86rem;
        }

        .brand-copy h1 {
            margin: 4px 0 10px;
            font-family: "Merriweather", serif;
            font-size: clamp(1.55rem, 2.1vw, 2.1rem);
            line-height: 1.24;
            color: var(--navy-900);
        }

        .brand-copy p {
            margin: 0;
            color: var(--ink-soft);
            line-height: 1.62;
            font-size: 0.92rem;
        }

        .info-card {
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .info-card h3 {
            margin: 0 0 8px;
            font-size: 0.92rem;
            color: var(--navy-700);
        }

        .info-list {
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 6px;
        }

        .info-list li {
            font-size: 0.88rem;
            color: var(--ink-soft);
        }

        .panel-form {
            padding: 36px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
            border-left: 1px solid var(--line);
        }

        .form-head {
            padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 18px;
        }

        .panel-form h2 {
            margin: 0;
            font-family: "Merriweather", serif;
            font-size: 1.6rem;
            color: var(--navy-900);
        }

        .panel-form .lead {
            margin: 6px 0 0;
            color: var(--ink-soft);
            font-size: 0.9rem;
        }

        .alert {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 0.88rem;
        }

        .alert-danger {
            color: var(--danger-text);
            background: var(--danger-bg);
            border: 1px solid var(--danger-line);
        }

        .alert-success {
            color: var(--success-text);
            background: var(--success-bg);
            border: 1px solid var(--success-line);
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--navy-900);
        }

        .input-wrap {
            position: relative;
        }

        .field input[type="text"],
        .field input[type="password"] {
            width: 100%;
            border: 1px solid #cfdceb;
            border-radius: var(--radius-md);
            padding: 12px 14px;
            font: inherit;
            color: var(--ink);
            background: #fbfdff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field input:focus {
            outline: none;
            border-color: var(--navy-500);
            box-shadow: 0 0 0 3px rgba(47, 93, 138, 0.18);
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--navy-700);
            font: inherit;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            padding: 6px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 3px 0 20px;
            font-size: 0.88rem;
            color: var(--ink-soft);
        }

        .remember-row input {
            width: 16px;
            height: 16px;
            accent-color: var(--navy-700);
        }

        .btn-submit {
            width: 100%;
            border: 0;
            border-radius: var(--radius-md);
            padding: 12px;
            font: inherit;
            font-weight: 700;
            font-size: 0.93rem;
            letter-spacing: 0.01em;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(120deg, var(--navy-700), var(--navy-900));
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            box-shadow: 0 10px 22px rgba(11, 37, 69, 0.26);
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(11, 37, 69, 0.34);
        }

        .copyright {
            margin-top: 13px;
            color: #6a7c8e;
            font-size: 0.79rem;
            text-align: center;
        }

        .location-note {
            margin: -8px 0 14px;
            color: var(--ink-soft);
            font-size: 0.82rem;
        }

        @media (max-width: 900px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 640px;
            }

            .panel-brand,
            .panel-form {
                padding: 28px 22px;
            }

            .panel-form {
                border-left: 0;
                border-top: 1px solid var(--line);
            }
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="panel-brand">
        <div class="school-ribbon">{{ $setting->login_ribbon_text ?? 'Portal Sekolah' }}</div>

        <div class="brand-header">
            @if (!empty($setting?->website_logo))
                <img class="brand-logo" src="{{ asset('storage/'.$setting->website_logo) }}" alt="Logo {{ $setting->website_name ?? 'Classmeet' }}">
            @else
                <div class="brand-logo-fallback">CM</div>
            @endif
            <div>
                <p class="brand-name">{{ $setting->website_name ?? 'Classmeet' }}</p>
                <p class="brand-sub">{{ $setting->website_tagline ?? 'Sistem Informasi Kegiatan Sekolah' }}</p>
            </div>
        </div>

        <div class="brand-copy">
            <h1>{{ $setting->login_welcome_title ?? 'Selamat datang di portal kegiatan sekolah.' }}</h1>
            <p>{{ $setting->login_welcome_description ?? 'Akses akun untuk mengelola classmeet, memantau pendaftaran, dan melihat data kegiatan siswa dengan lebih tertib.' }}</p>
        </div>

        <div class="info-card">
            <h3>Informasi Sekolah</h3>
            <ul class="info-list">
                @if (!empty($setting?->address))
                    <li>Alamat: {{ $setting->address }}</li>
                @endif
                @if (!empty($setting?->contact_email))
                    <li>Email: {{ $setting->contact_email }}</li>
                @endif
                @if (!empty($setting?->contact_phone))
                    <li>Telepon: {{ $setting->contact_phone }}</li>
                @endif
            </ul>
        </div>

        @if (!empty($setting?->support_info))
            <div class="info-card">
                <h3>Pengumuman</h3>
                <ul class="info-list">
                    <li>{{ $setting->support_info }}</li>
                </ul>
            </div>
        @endif
    </section>

    <section class="panel-form">
        <div class="form-head">
            <h2>Login Pengguna</h2>
            <p class="lead">{{ $setting->login_form_lead ?? 'Silakan masuk menggunakan akun resmi sekolah Anda.' }}</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" id="loginForm">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                    <button class="toggle-password" type="button" id="togglePassword">Lihat</button>
                </div>
            </div>

            <label class="remember-row" for="remember">
                <input id="remember" type="checkbox" name="remember">
                <span>Ingat saya di perangkat ini</span>
            </label>

            <input type="hidden" name="latitude" id="latitudeInput" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="longitudeInput" value="{{ old('longitude') }}">
            <div class="location-note" id="locationStatus">Saat login, browser akan meminta akses lokasi.</div>

            <button class="btn-submit" type="submit">Masuk Portal</button>
        </form>

        <p class="copyright">&copy; {{ date('Y') }} {{ $setting->website_name ?? 'Classmeet' }}</p>
    </section>
</main>

<script>
    (function () {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const loginForm = document.getElementById('loginForm');
        const latitudeInput = document.getElementById('latitudeInput');
        const longitudeInput = document.getElementById('longitudeInput');
        const locationStatus = document.getElementById('locationStatus');
        const submitButton = loginForm ? loginForm.querySelector('button[type="submit"]') : null;

        if (!passwordInput || !toggleButton) {
            return;
        }

        toggleButton.addEventListener('click', function () {
            const hidden = passwordInput.type === 'password';
            passwordInput.type = hidden ? 'text' : 'password';
            toggleButton.textContent = hidden ? 'Sembunyikan' : 'Lihat';
        });

        if (!loginForm || !latitudeInput || !longitudeInput) {
            return;
        }

        let locationRequested = false;

        loginForm.addEventListener('submit', function (event) {
            if (locationRequested) {
                return;
            }

            event.preventDefault();
            locationRequested = true;

            if (!navigator.geolocation) {
                if (locationStatus) {
                    locationStatus.textContent = 'Browser tidak mendukung geolocation. Login dilanjutkan tanpa lokasi.';
                }
                loginForm.submit();
                return;
            }

            if (locationStatus) {
                locationStatus.textContent = 'Meminta izin lokasi...';
            }
            if (submitButton) {
                submitButton.disabled = true;
            }

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    latitudeInput.value = position.coords.latitude.toFixed(7);
                    longitudeInput.value = position.coords.longitude.toFixed(7);
                    if (locationStatus) {
                        locationStatus.textContent = 'Lokasi berhasil didapat. Memproses login...';
                    }
                    loginForm.submit();
                },
                function () {
                    if (locationStatus) {
                        locationStatus.textContent = 'Akses lokasi ditolak/tidak tersedia. Login tetap dilanjutkan.';
                    }
                    loginForm.submit();
                },
                {
                    enableHighAccuracy: true,
                    timeout: 12000,
                    maximumAge: 0
                }
            );
        });
    })();
</script>
</body>
</html>
