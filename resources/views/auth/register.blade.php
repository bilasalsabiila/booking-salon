<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Daftar - Adore Hair Studio</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f9ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .aqua-gradient {
            background-image: linear-gradient(to right, #06b6d4, #0891b2);
        }
        .text-cyan-link { color: #0891b2; transition: color .15s; }
        .text-cyan-link:hover { color: #06b6d4; }
    </style>
</head>
<body>

    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-2xl shadow-cyan-200 border border-gray-100">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold text-gray-800">Buat Akun Baru</h1>
            <p class="text-gray-500 mt-2">Daftar sekarang dan nikmati layanan booking kami.</p>
        </div>

        <!-- Session status (mis. setelah verifikasi/redirect) -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- FORM REGISTER: kirim ke route('register') agar controller auth bawaan memproses -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name') }}"
                       required autofocus
                       autocomplete="name"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="username"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password"
                       name="password"
                       type="password"
                       required
                       autocomplete="new-password"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-7">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       required
                       autocomplete="new-password"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Tombol Register -->
            <div>
                <button type="submit"
                        class="w-full aqua-gradient text-white font-bold px-4 py-3 rounded-xl shadow-lg shadow-cyan-300 hover:opacity-90 transition duration-150">
                    Daftar Akun
                </button>
            </div>

            <!-- Link ke Login -->
            <div class="text-center mt-6">
                <p class="text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-sm font-medium text-cyan-link hover:underline">
                        Masuk Sekarang
                    </a>
                </p>
            </div>
        </form>

    </div>

</body>
</html>
