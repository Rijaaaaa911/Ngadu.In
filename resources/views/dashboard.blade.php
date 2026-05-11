<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ngadu.In</title>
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

        header {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(14px);
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(255,255,255,0.18);
        }

        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .header-brand img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        .header-menu {
            display: flex;
            gap: 24px;
            color: white;
            font-size: 14px;
        }

        .header-menu a {
            color: rgba(255,255,255,0.92);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.25s ease;
        }

        .header-menu a:hover {
            color: #ffffff;
        }

        .header-actions {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .btn-logout {
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.35);
            color: white;
            padding: 10px 18px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.28);
        }

        .hero-section {
            background: rgba(255,255,255,0.12);
            padding: 60px 24px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            border-radius: 32px;
            margin: 24px 20px 0;
            box-shadow: 0 24px 80px rgba(15,23,42,0.18);
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 60px;
            background: url('data:image/svg+xml,<svg viewBox="0 0 1200 60" xmlns="http://www.w3.org/2000/svg"><path d="M0,30 Q150,60 300,30 T600,30 T900,30 T1200,30 L1200,60 L0,60 Z" fill="rgba(255,255,255,0.18)"/></svg>') repeat-x;
            background-size: auto 100%;
        }

        .hero-section h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 18px;
            line-height: 1.05;
        }

        .hero-section p {
            font-size: 16px;
            opacity: 0.95;
            max-width: 760px;
            margin: 0 auto;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .main-content {
            position: relative;
            z-index: 10;
            margin-top: 40px;
        }

        .form-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 28px 80px rgba(15,23,42,0.14);
            padding: 40px;
            margin-bottom: 40px;
            margin-top: 30px;
            color: #1f2937;
        }

        .form-header {
            background: #4f6ef8;
            color: white;
            padding: 22px;
            margin: -40px -40px 30px -40px;
            border-radius: 24px 24px 0 0;
            font-weight: 700;
            font-size: 18px;
        }

        .form-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-tab {
            padding: 15px 20px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            border-bottom: 3px solid transparent;
            transition: all 0.25s ease;
        }

        .form-tab.active {
            color: #4f6ef8;
            border-bottom-color: #4f6ef8;
        }

        .form-tab:hover {
            color: #4f6ef8;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4f6ef8;
            box-shadow: 0 0 0 4px rgba(79,110,248,0.12);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-full {
            grid-column: 1 / -1;
        }

        .form-note {
            background: #eff6ff;
            border-left: 4px solid #4f6ef8;
            padding: 14px 16px;
            margin: 15px 0;
            font-size: 13px;
            color: #475569;
            border-radius: 8px;
        }

        .file-upload {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .file-upload:hover {
            border-color: #4f6ef8;
            background: #eef2ff;
        }

        .file-upload input {
            display: none;
        }

        .file-upload-label {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 28px;
            width: 100%;
            border: 2px dashed #d1d5db;
            border-radius: 16px;
            cursor: pointer;
            background: #f9fafb;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .file-upload-label:hover {
            border-color: #4f6ef8;
            background: #eef2ff;
        }

        .file-name {
            margin-top: 14px;
            font-size: 14px;
            color: #475569;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 16px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 4px;
        }

        .checkbox-group label {
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
        }

        .btn-submit {
            width: 100%;
            padding: 16px 0;
            background: #4f6ef8;
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            margin-top: 20px;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 34px rgba(79,110,248,0.25);
            background: #3d5cd3;
        }

        .pengaduan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .pengaduan-card {
            display: block;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(15,23,42,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: #1f2937;
            text-decoration: none;
        }

        .pengaduan-card:hover {
            box-shadow: 0 24px 70px rgba(15,23,42,0.15);
            transform: translateY(-4px);
        }

        .pengaduan-link {
            margin-top: 14px;
            font-size: 13px;
            color: #2563eb;
            font-weight: 600;
        }

        .pengaduan-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #e2e8f0;
        }

        .pengaduan-content {
            padding: 18px;
        }

        .pengaduan-title {
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .pengaduan-text {
            font-size: 14px;
            color: #4b5563;
            margin-bottom: 10px;
            line-height: 1.7;
        }

        .pengaduan-date {
            font-size: 12px;
            color: #6b7280;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #e2e8f0;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .empty-state a {
            display: inline-block;
            background: #4f6ef8;
            color: white;
            padding: 10px 30px;
            border-radius: 999px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .empty-state a:hover {
            background: #3d5cd3;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .header-menu {
                display: none;
            }

            .form-card {
                padding: 24px;
            }

            .form-header {
                margin: -24px -24px 20px -24px;
            }

            .hero-section h1 {
                font-size: 28px;
            }

            .pengaduan-grid {
                grid-template-columns: 1fr;
            }
        }

        .success-alert {
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #0369a1;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .error-alert {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .error-alert ul {
            list-style: disc inside;
            margin: 0;
            padding-left: 0;
        }

        .error-alert li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-brand">
                <img src="/assets/LogoNgadu_in.png" alt="Ngadu.In Logo">
            </div>
            <div class="header-menu">
                <a href="dashboard">Dashboard</a>
                <a href="{{ route('about') }}">Tentang</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users') }}">Admin Panel</a>
                @endif
            </div>
            <div class="header-actions">
                <span style="color: white; font-size: 14px;">Halo, {{ auth()->user()->name }}!</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Layanan Pengaduan Online Rakyat</h1>
            <p>Sampaikan laporan pengaduan Anda langsung kepada instansi pemerintah berwenang</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="success-alert">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error-alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Section -->
            <div class="form-card">
                <div class="form-header">Sampaikan Laporan Anda</div>
                
                <div class="form-tabs">
                    <button class="form-tab active">PENGADUAN</button>
                </div>

                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label>Judul Laporan Anda <span style="color: red;">*</span></label>
                            <input type="text" name="judul" placeholder="Contoh: Jalan Berlubang di Jalan Merdeka" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Kejadian <span style="color: red;">*</span></label>
                            <input type="date" name="tanggal" required>
                        </div>
                    </div>

                    <div class="form-group form-full">
                        <label>Isi Laporan Anda <span style="color: red;">*</span></label>
                        <textarea name="isi" placeholder="Jelaskan secara detail mengenai pengaduan Anda..." required></textarea>
                    </div>

                    <div class="form-note">
                        Perhatian: Ceritakan apa yang Anda alami dan bagaimana terjadinya pengaduan atau saran Anda dalam bentuk poin-poin atau narasi yang jelas dan rinci.
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Lokasi Kejadian <span style="color: red;">*</span></label>
                            <input type="text" name="lokasi" placeholder="Masukkan nama jalan, kota, provinsi" required>
                        </div>
                        <div class="form-group">
                            <label>Instansi Tujuan <span style="color: red;">*</span></label>
                            <select name="instansi" required>
                                <option value="">Pilih Instansi</option>
                                <option value="pemerintah-pusat">Pemerintah Pusat</option>
                                <option value="pemerintah-daerah">Pemerintah Daerah</option>
                                <option value="kepolisian">Kepolisian</option>
                                <option value="kejaksaan">Kejaksaan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Kategori Laporan <span style="color: red;">*</span></label>
                            <select name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="infrastruktur">Infrastruktur</option>
                                <option value="layanan-publik">Layanan Publik</option>
                                <option value="lingkungan">Lingkungan</option>
                                <option value="keamanan">Keamanan</option>
                                <option value="kesehatan">Kesehatan</option>
                                <option value="pendidikan">Pendidikan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Instansi Tujuan Yudicial <span style="color: red;">*</span></label>
                            <select name="instansi_judicial" required>
                                <option value="">Pilih Instansi</option>
                                <option value="polres">Polres</option>
                                <option value="polda">Polda</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group form-full">
                        <label>Unggah Bukti Pendukung <span style="color: red;">*</span></label>
                        <div class="file-upload">
                            <label for="gambar" class="file-upload-label">
                                <div style="font-size: 24px; margin-bottom: 10px;">📎</div>
                                <p style="margin: 0; color: #666; font-size: 14px;">Klik untuk memilih file</p>
                            </label>
                            <input type="file" id="gambar" name="gambar" accept="image/*" required>
                            <div class="file-name" id="file-name">Belum ada file dipilih</div>
                        </div>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="setuju" name="setuju" required>
                        <label for="setuju">Saya setuju bahwa laporan ini akan diproses sesuai dengan regulasi yang berlaku</label>
                    </div>

                    <button type="submit" class="btn-submit">Kirim</button>
                </form>
            </div>

            <!-- Pengaduan Saya Section -->
            <div class="pengaduan-section">
                <h2 class="section-title">Pengaduan Saya</h2>

                @if($pengaduans->count() > 0)
                    <div class="pengaduan-grid">
                        @foreach($pengaduans as $pengaduan)
                            <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="pengaduan-card">
                                <img src="/uploads/{{ $pengaduan->gambar }}" alt="Bukti" class="pengaduan-image">
                                <div class="pengaduan-content">
                                    <div class="pengaduan-title">{{ $pengaduan->judul }}</div>
                                    <div class="pengaduan-text">{{ Str::limit($pengaduan->isi, 80) }}</div>
                                    <div class="pengaduan-date">{{ $pengaduan->created_at->format('d M Y') }}</div>
                                    <div class="pengaduan-link">Lihat detail</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <p>Belum ada pengaduan dari Anda.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.form-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // File upload preview
        const gambarInput = document.getElementById('gambar');
        const fileNameDisplay = document.getElementById('file-name');
        if (gambarInput && fileNameDisplay) {
            gambarInput.addEventListener('change', function(e) {
                if (e.target.files.length > 0) {
                    fileNameDisplay.textContent = e.target.files[0].name;
                } else {
                    fileNameDisplay.textContent = 'Belum ada file dipilih';
                }
            });
        }
    </script>
</body>
</html>