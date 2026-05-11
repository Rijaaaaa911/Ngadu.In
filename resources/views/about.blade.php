<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Ngadu.In</title>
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
            background: linear-gradient(180deg, #4f6ef8 0%, #2f4dc4 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
        }

        body {
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 0;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: white;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            align-items: center;
        }

        .nav-links a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        .hero {
            margin-top: 60px;
            padding: 42px;
            border-radius: 32px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(14px);
            box-shadow: 0 30px 90px rgba(15,23,42,0.18);
        }

        .hero h1 {
            font-size: 38px;
            font-weight: 800;
            line-height: 1.05;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 17px;
            color: rgba(255,255,255,0.92);
            max-width: 820px;
            line-height: 1.9;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-top: 40px;
        }

        .feature-card {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 26px;
            padding: 28px;
            min-height: 220px;
        }

        .feature-card h2 {
            font-size: 22px;
            margin-bottom: 14px;
        }

        .feature-card p {
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            font-size: 15px;
        }

        .footer-note {
            margin-top: 40px;
            color: rgba(255,255,255,0.75);
            font-size: 14px;
            line-height: 1.8;
        }

        @media (max-width: 960px) {
            .feature-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 720px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }
            .feature-grid {
                grid-template-columns: 1fr;
            }
            .hero {
                padding: 28px;
            }
        }
    </style>
</head>
<body>
    <header class="container">
        <a href="{{ url('/') }}" class="brand"><img src="{{ asset('assets/logoNgadu_in.png') }}" alt="Logo Ngadu.In" style="height:40px;"></a>
        <nav class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('about') }}">Tentang</a>
        </nav>
    </header>

    <main class="container">
        <section class="hero">
            <h1>Tentang Ngadu.In</h1>
            <p>Ngadu.In adalah platform pengaduan online yang dibuat untuk memudahkan masyarakat dalam menyampaikan suara mereka secara transparan dan aman kepada instansi berwenang. Dengan antarmuka yang sederhana dan alur proses yang jelas, laporan Anda bisa tersalurkan lebih cepat dan terdokumentasi dengan baik.</p>
        </section>

        <section class="feature-grid">
            <article class="feature-card">
                <h2>Mudah Diakses</h2>
                <p>Formulir pelaporan dirancang agar mudah digunakan untuk pengaduan, bahkan bagi pengguna baru.</p>
            </article>
            <article class="feature-card">
                <h2>Transparansi</h2>
                <p>Riwayat pengaduan Anda tersimpan dalam dashboard pribadi, sehingga Anda bisa memantau status laporan dan tetap mendapatkan informasi yang jelas.</p>
            </article>
            <article class="feature-card">
                <h2>Keamanan Data</h2>
                <p>Data pengguna dilindungi sesuai praktik terbaik keamanan, dan laporan diproses berdasarkan regulasi agar informasi Anda tetap aman.</p>
            </article>
        </section>

        <div class="footer-note">
            Ngadu.In bertujuan memberikan akses yang lebih baik bagi masyarakat untuk ikut serta dalam peningkatan kualitas layanan publik. Kami percaya bahwa setiap suara penting dan harus didengar oleh pihak yang berwenang BY Rasya Alriza XI PPLG 1
        </div>
    </main>
</body>
</html>
