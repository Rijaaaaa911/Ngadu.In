<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Ngadu.In</title>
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
            margin-top: 48px;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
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
        .hint-text {
            color: #475569;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
<div class="container mx-auto px-4 py-8 max-w-md">
    <div class="form-container">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-6">Daftar ke Ngadu.In</h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300" required>
            </div>

            <button class="w-full text-white font-bold submit-button">
                Daftar
            </button>
        </form>

        <p class="text-center mt-6 text-gray-600">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-pink-500 hover:text-pink-700 font-semibold">Login</a>
        </p>
    </div>
</div>
</body>
</html>