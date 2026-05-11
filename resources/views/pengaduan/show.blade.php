<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #1e40af; color: #111827; }
        html { background-color: #1e40af; }
    </style>
</head>
<body class="min-h-screen">
    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="bg-blue-900 px-6 py-5 text-white flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Detail Pengaduan</h1>
                    <p class="text-sm opacity-90">Judul: {{ $pengaduan->judul }}</p>
                </div>
                <a href="{{ url()->previous() }}" class="bg-white text-blue-900 px-4 py-2 rounded-full font-semibold">Kembali</a>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500 mb-2">Isi Laporan</p>
                        <div class="rounded-3xl bg-slate-50 p-5 text-gray-800">{{ $pengaduan->isi }}</div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Tanggal</p>
                            <p class="font-semibold">{{ $pengaduan->tanggal }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Lokasi</p>
                            <p class="font-semibold">{{ $pengaduan->lokasi }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kategori</p>
                            <p class="font-semibold">{{ $pengaduan->kategori }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Instansi</p>
                            <p class="font-semibold">{{ $pengaduan->instansi }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Instansi Judicial</p>
                            <p class="font-semibold">{{ $pengaduan->instansi_judicial }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Pengadu</p>
                            <p class="font-semibold">{{ $pengaduan->user->name }}</p>
                        </div>
                    </div>
                </div>
                @if($pengaduan->gambar)
                    <div>
                        <p class="text-sm text-gray-500 mb-3">Bukti Gambar</p>
                        <img src="{{ asset('uploads/' . $pengaduan->gambar) }}" alt="Gambar Pengaduan" class="w-full rounded-3xl object-cover max-h-96">
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>