<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Adore Hair Studio</title>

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
    </style>
</head>
<body>

    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-2xl shadow-cyan-200">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold text-gray-800">Selamat Datang Kembali!</h1>
            <p class="text-gray-500 mt-2">Masuk ke akun Adore Hair Studio Anda.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500"
                       type="password"
                       name="password"
                       required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember & Forgot -->
            <div class="flex justify-between items-center mt-6 mb-8">

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-cyan-600" name="remember">
                    <label for="remember_me" class="ml-2 text-sm text-gray-600">Ingat Saya</label>
                </div>

                <!-- Forgot Password -->
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-cyan-600 hover:underline"
                       href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <!-- Tombol Login -->
            <button type="submit"
                    class="w-full aqua-gradient text-white font-bold px-4 py-3 rounded-xl shadow-lg hover:opacity-90">
                Masuk ke Akun
            </button>

            <!-- Link Register -->
            <div class="text-center mt-6">
                <p class="text-sm text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-cyan-600 font-medium hover:underline">
                        Daftar Sekarang
                    </a>
                </p>
            </div>

        </form>

    </div>

</body>
</html>
