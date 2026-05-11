<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ngadu.In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #1e40af; }
        html { background-color: #1e40af; }
    </style>
</head>
<body class="bg-blue-800 min-h-screen">
    <nav class="bg-blue-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-white font-bold text-xl"><img src="{{ asset('assets/logoNgadu_In.png') }}" alt="Logo Ngadu.In" class="h-10"></a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-white hover:bg-blue-700 px-3 py-2 rounded">Dashboard</a>
                    <a href="{{ route('admin.pengaduan.index') }}" class="text-white hover:bg-blue-700 px-3 py-2 rounded">Pengaduan</a>
                    <a href="{{ route('admin.users') }}" class="text-white hover:bg-blue-700 px-3 py-2 rounded">Users</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-white hover:bg-blue-700 px-3 py-2 rounded">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-white mb-6">Admin Dashboard</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Daftar Pengaduan</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Kelola semua pengaduan yang masuk.</p>
            </div>
            <ul class="divide-y divide-gray-200">
                @foreach($pengaduans as $pengaduan)
                    <li>
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white font-medium">{{ substr($pengaduan->user->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $pengaduan->judul }}</div>
                                        <div class="text-sm text-gray-500">Oleh: {{ $pengaduan->user->name }} | {{ $pengaduan->tanggal }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Lihat</a>
                                    <a href="{{ route('admin.pengaduan.edit', $pengaduan->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm">Edit</a>
                                    <form action="{{ route('admin.pengaduan.destroy', $pengaduan->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>