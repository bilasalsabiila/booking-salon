<section>
    <header>
        <h2 class="text-3xl font-extrabold text-gray-900">
            👤 Informasi Profile
        </h2>

        <p class="mt-2 text-md text-gray-600">
            Perbarui nama dan alamat email akun Anda.
        </p>
    </header>

    {{-- Form untuk mengirim link verifikasi (jika email belum terverifikasi) --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- Form utama untuk update profile --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block font-semibold text-sm text-gray-700 mb-1">Nama</label>
            <input id="name" name="name" type="text" 
                   {{-- Style Input Disesuaikan dengan Focus Cyan --}}
                   class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm 
                   focus:border-cyan-500 focus:ring-cyan-500 transition duration-150
                   @error('name') border-red-500 @enderror" 
                   value="{{ old('name', $user->name ?? auth()->user()->name) }}" required autofocus autocomplete="name" />
            @error('name')
                <p class="text-sm text-red-600 mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block font-semibold text-sm text-gray-700 mb-1">Email</label>
            <input id="email" name="email" type="email" 
                   {{-- Style Input Disesuaikan dengan Focus Cyan --}}
                   class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm 
                   focus:border-cyan-500 focus:ring-cyan-500 transition duration-150
                   @error('email') border-red-500 @enderror" 
                   value="{{ old('email', $user->email ?? auth()->user()->email) }}" required autocomplete="username" />
            @error('email')
                <p class="text-sm text-red-600 mt-2 font-medium">{{ $message }}</p>
            @enderror

            {{-- Logika Verifikasi Email --}}
            @php
                $user = $user ?? auth()->user();
            @endphp
            @if ($user->hasVerifiedEmail() == false)
                <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-sm text-red-700 font-medium">
                        ❌ Alamat email Anda belum terverifikasi.
                    </p>
                    <button form="send-verification" class="underline text-sm text-cyan-600 hover:text-cyan-800 mt-1 font-medium transition duration-150">
                        Klik di sini untuk mengirim ulang email verifikasi.
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Tautan verifikasi baru telah dikirimkan ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" 
                class="bg-cyan-600 text-white px-6 py-3 rounded-xl hover:bg-cyan-700 font-bold shadow-lg shadow-cyan-300/50 transition duration-150">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium"
                >✅ Tersimpan.</p>
            @endif
        </div>
    </form>
</section>