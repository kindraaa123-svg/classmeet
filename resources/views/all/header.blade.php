<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $setting->website_name ?? 'Classmeet' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --school-navy: #123458;
            --school-blue: #1f4e79;
            --school-gold: #e0b13a;
            --page-bg: #eef3f8;
            --card-bg: #ffffff;
            --text-main: #1d2838;
            --text-muted: #6c7a89;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #dfe9f7 0%, var(--page-bg) 45%, #e8edf4 100%);
            color: var(--text-main);
        }

        .main-navbar {
            background: linear-gradient(95deg, var(--school-navy), var(--school-blue));
            border-bottom: 3px solid var(--school-gold);
            min-height: 70px;
        }

        .brand-wrap {
            color: #fff;
            line-height: 1.15;
        }

        .brand-title {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .brand-subtitle {
            font-size: .74rem;
            color: #d9e6f6;
            font-weight: 500;
        }

        .hello-btn {
            border-color: #c3d2e8;
            color: #11314f;
            background: #fff;
            font-weight: 600;
        }

        .hello-btn:hover,
        .hello-btn:focus {
            background: #f3f7fc;
            color: #11314f;
            border-color: #a9bfdd;
        }

        .sidebar {
            min-height: calc(100vh - 70px);
            background: linear-gradient(180deg, #0f2a46 0%, #143a60 45%, #1b446f 100%);
            padding-top: 1rem;
        }

        .sidebar-logo-wrap {
            display: flex;
            align-items: center;
            gap: .65rem;
            margin: 0 .55rem .8rem;
            padding: .55rem;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: #f7fbff;
        }

        .sidebar-logo-fallback {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .82rem;
            font-weight: 800;
            color: #0f2a46;
            background: #e0b13a;
        }

        .sidebar-school-name {
            color: #e8f1fb;
            font-weight: 700;
            font-size: .82rem;
            line-height: 1.15;
        }

        .sidebar .menu-label {
            color: #a8c1de;
            font-size: .72rem;
            letter-spacing: .8px;
            text-transform: uppercase;
            margin: .5rem .7rem;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: #e1ecf9;
            border-radius: 10px;
            padding: .6rem .75rem;
            font-size: .92rem;
            font-weight: 600;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.14);
        }

        .content-wrap {
            padding-top: 1.4rem;
            padding-bottom: 1.5rem;
        }

        .dashboard-hero {
            border: 0;
            color: #fff;
            border-radius: 18px;
            background: linear-gradient(125deg, #173b62 0%, #2a5888 70%, #3d74ad 100%);
            box-shadow: 0 10px 26px rgba(18, 52, 88, 0.22);
        }

        .dashboard-hero .hero-chip {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            padding: .28rem .75rem;
            font-size: .75rem;
            font-weight: 700;
        }

        .stats-card {
            border: 0;
            border-radius: 14px;
            background: var(--card-bg);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.07);
        }

        .stats-title {
            color: var(--text-muted);
            font-size: .8rem;
            font-weight: 600;
        }

        .stats-value {
            font-size: 1.65rem;
            font-weight: 800;
            margin: .2rem 0 0;
        }

        .event-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
        }

        .event-card .badge {
            font-size: .68rem;
            letter-spacing: .3px;
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: .9rem;
        }

        .main-footer {
            color: #d4e0ef;
            background: #0f2a46;
            font-size: .8rem;
            border-top: 2px solid var(--school-gold);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg main-navbar sticky-top">
    <div class="container-fluid px-4">
        <div class="brand-wrap">
            <div class="brand-title">{{ $setting->website_name ?? 'Classmeet' }}</div>
            <div class="brand-subtitle">{{ $setting->website_tagline ?? 'Sistem Informasi Kegiatan Sekolah' }}</div>
        </div>
        @auth
            <div class="dropdown">
                <button class="btn btn-sm hello-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Hello, {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</nav>
