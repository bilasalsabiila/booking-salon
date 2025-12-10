<section>
    <header>
        <h2 class="text-3xl font-extrabold text-gray-900">
            🔒 Perbarui Kata Sandi
        </h2>

        <p class="mt-2 text-md text-gray-600">
            Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put') 

        <div>
            <label for="current_password" class="block font-semibold text-sm text-gray-700 mb-1">Kata Sandi Saat Ini</label>
            <input id="current_password" name="current_password" type="password" 
                   {{-- Style Input Disesuaikan dengan Focus Cyan --}}
                   class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm 
                   focus:border-cyan-500 focus:ring-cyan-500 transition duration-150
                   @error('current_password', 'updatePassword') border-red-500 @enderror" 
                   autocomplete="current-password" />
            @error('current_password', 'updatePassword')
                <p class="text-sm text-red-600 mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block font-semibold text-sm text-gray-700 mb-1">Kata Sandi Baru</label>
            <input id="password" name="password" type="password" 
                   {{-- Style Input Disesuaikan dengan Focus Cyan --}}
                   class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm 
                   focus:border-cyan-500 focus:ring-cyan-500 transition duration-150
                   @error('password', 'updatePassword') border-red-500 @enderror" 
                   autocomplete="new-password" />
            @error('password', 'updatePassword')
                <p class="text-sm text-red-600 mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block font-semibold text-sm text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" 
                   {{-- Style Input Disesuaikan dengan Focus Cyan --}}
                   class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm 
                   focus:border-cyan-500 focus:ring-cyan-500 transition duration-150
                   @error('password_confirmation', 'updatePassword') border-red-500 @enderror" 
                   autocomplete="new-password" />
            @error('password_confirmation', 'updatePassword')
                <p class="text-sm text-red-600 mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" 
                class="bg-cyan-600 text-white px-6 py-3 rounded-xl hover:bg-cyan-700 font-bold shadow-lg shadow-cyan-300/50 transition duration-150">
                Simpan Perubahan
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>