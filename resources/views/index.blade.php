<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ngadu.In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html,
        body {
            min-height: 100%;
            height: 100%;
            background: linear-gradient(180deg, #4f6ef8 0%, #2f4dc4 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
        }
        body {
            min-height: 100vh;
            background-attachment: fixed;
        }
        header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,255,255,0.16);
        }
        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .navbar-brand a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .navbar-links {
            display: flex;
            gap: 18px;
            align-items: center;
        }
        .navbar-links a,
        .navbar-actions a {
            color: rgba(255,255,255,0.92);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.25s ease;
        }
        .navbar-links a:hover,
        .navbar-actions a:hover {
            color: #ffffff;
        }
        .navbar-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .button-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.8rem 1.4rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(255,255,255,0.12);
            color: white;
            font-weight: 700;
            transition: transform 0.25s ease, background 0.25s ease;
        }
        .button-pill:hover {
            background: rgba(255,255,255,0.18);
            transform: translateY(-1px);
        }
        .page-shell {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 24px 60px;
            background: rgba(255,255,255,0.05);
            border-radius: 32px;
            box-shadow: 0 24px 80px rgba(15, 23, 42, 0.16);
            backdrop-filter: blur(18px);
        }
        .hero-card {
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            padding: 44px 34px;
            margin-top: 32px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
            backdrop-filter: blur(18px);
        }
        .hero-card h1 {
            font-size: 2.8rem;
            line-height: 1.05;
            color: white;
            margin-bottom: 18px;
        }
        .hero-card p {
            max-width: 680px;
            color: rgba(255,255,255,0.9);
            font-size: 1rem;
            margin-bottom: 28px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            margin-top: 28px;
        }
        @media (max-width: 1024px) {
            .cards-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
        .card {
            display: block;
            background: white;
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.12);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            color: #1f2937;
            text-decoration: none;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 28px 72px rgba(15, 23, 42, 0.16);
        }
        .card h5 {
            font-size: 1.15rem;
            margin-bottom: 0.8rem;
        }
        .card p {
            color: #4b5563;
            margin-bottom: 1rem;
            line-height: 1.75;
            max-height: 4.8rem;
            overflow: hidden;
        }
        .card img {
            width: 100%;
            height: 180px;
            border-radius: 18px;
            object-fit: cover;
            margin-bottom: 14px;
        }
        .card .card-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            background: #4f6ef8;
            color: white;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-top: 8px;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade {
            animation: fadeInUp 0.7s ease-out;
        }
        @media (max-width: 768px) {
            .hero-card {
                padding: 32px 24px;
            }
            .navbar {
                flex-wrap: wrap;
                justify-content: center;
            }
            .navbar-links {
                order: 3;
                width: 100%;
                justify-content: center;
            }
            .navbar-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<header>
    <div class="navbar">
        <div class="navbar-brand"><a href="{{ url('/') }}" class="brand"><img src="{{ asset('assets/logoNgadu_in.png') }}" alt="Logo Ngadu.In" style="height:40px;"></a></div>
        <div class="navbar-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('about') }}">Tentang</a>
        </div>
        <div class="navbar-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="button-pill">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="button-pill" style="border-color: rgba(255,255,255,0.22);">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="button-pill">Login</a>
                <a href="{{ route('register') }}" class="button-pill">Daftar</a>
            @endauth
        </div>
    </div>
</header>
<div class="page-shell">
    <div class="hero-card animate-fade">
        <h1>Ngadu.In - Laporan Aspirasi & Pengaduan</h1>
        <p>Selamat datang di platform pelaporan resmi. Sampaikan keluhan, aspirasi, atau permohonan informasi dengan mudah dan aman.</p>
    </div>
    <div class="cards-grid">
        @foreach($data as $d)
            <a href="{{ route('pengaduan.show', $d->id) }}" class="card animate-fade">
                <h5>{{ $d->judul }}</h5>
                <p>{{ Str::limit($d->isi, 100) }}</p>
                <img src="/uploads/{{ $d->gambar }}" alt="Gambar Pengaduan">
                <div class="card-link">Lihat detail</div>
            </a>
        @endforeach
    </div>
</div>
</body>
</html>