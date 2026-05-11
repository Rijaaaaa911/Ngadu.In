<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(180deg, #4f6ef8 0%, #2f4dc4 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            animation: slideIn 0.8s ease-out;
            background: white;
            border-radius: 28px;
            box-shadow: 0 28px 80px rgba(15,23,42,0.18);
            padding: 40px;
            max-width: 540px;
            margin: 48px auto;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .input-focus:focus {
            border-color: #4f6ef8;
            box-shadow: 0 0 0 4px rgba(79,110,248,0.14);
        }
        .page-title {
            color: #111827;
        }
        .submit-button {
            background: #4f6ef8;
            border-radius: 999px;
            padding: 14px 22px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .submit-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 45px rgba(79,110,248,0.3);
        }
        .field-label {
            color: #334155;
        }
        #file-name-create {
            color: #475569;
        }
    </style>
</head>
<body class="min-h-screen">
<div class="container mx-auto px-4 py-8">
    <div class="form-container">
        <h2 class="text-3xl font-bold page-title text-center mb-6">Buat Pengaduan</h2>

        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-100 border border-red-200 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Judul</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none input-focus transition-all duration-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Isi</label>
                <textarea name="isi" class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none input-focus transition-all duration-300 h-32 resize-none" required>{{ old('isi') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Tanggal Kejadian</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="w-full px-4 py-3 border border-gray-300 rounded-2xl input-focus" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Lokasi Kejadian</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="w-full px-4 py-3 border border-gray-300 rounded-2xl input-focus" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Instansi Tujuan</label>
                <select name="instansi" class="w-full px-4 py-3 border border-gray-300 rounded-2xl input-focus" required>
                    <option value="" disabled selected>Pilih instansi</option>
                    <option value="pemerintah-pusat" {{ old('instansi') == 'pemerintah-pusat' ? 'selected' : '' }}>Pemerintah Pusat</option>
                    <option value="pemerintah-daerah" {{ old('instansi') == 'pemerintah-daerah' ? 'selected' : '' }}>Pemerintah Daerah</option>
                    <option value="kepolisian" {{ old('instansi') == 'kepolisian' ? 'selected' : '' }}>Kepolisian</option>
                    <option value="kejaksaan" {{ old('instansi') == 'kejaksaan' ? 'selected' : '' }}>Kejaksaan</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Kategori Laporan</label>
                <select name="kategori" class="w-full px-4 py-3 border border-gray-300 rounded-2xl input-focus" required>
                    <option value="" disabled selected>Pilih kategori</option>
                    <option value="infrastruktur" {{ old('kategori') == 'infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                    <option value="layanan-publik" {{ old('kategori') == 'layanan-publik' ? 'selected' : '' }}>Layanan Publik</option>
                    <option value="lingkungan" {{ old('kategori') == 'lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                    <option value="keamanan" {{ old('kategori') == 'keamanan' ? 'selected' : '' }}>Keamanan</option>
                    <option value="kesehatan" {{ old('kategori') == 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                    <option value="pendidikan" {{ old('kategori') == 'pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold field-label mb-2">Instansi Tujuan Yudicial</label>
                <select name="instansi_judicial" class="w-full px-4 py-3 border border-gray-300 rounded-2xl input-focus" required>
                    <option value="" disabled selected>Pilih instansi judicial</option>
                    <option value="polres" {{ old('instansi_judicial') == 'polres' ? 'selected' : '' }}>Polres</option>
                    <option value="polda" {{ old('instansi_judicial') == 'polda' ? 'selected' : '' }}>Polda</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold field-label mb-2">Gambar</label>
                <input type="file" name="gambar" id="gambar-create" class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none input-focus transition-all duration-300" required>
                <div class="mt-3 text-sm text-slate-600" id="file-name-create">Belum ada file dipilih</div>
            </div>

            <button type="submit" class="w-full text-white font-bold submit-button">Kirim</button>
        </form>
    </div>
</div>
<script>
    const gambarCreate = document.getElementById('gambar-create');
    const fileNameCreate = document.getElementById('file-name-create');

    if (gambarCreate && fileNameCreate) {
        gambarCreate.addEventListener('change', function(e) {
            fileNameCreate.textContent = e.target.files.length > 0 ? e.target.files[0].name : 'Belum ada file dipilih';
        });
    }
</script>
</body>
</html>
