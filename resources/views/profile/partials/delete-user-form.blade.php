<section class="space-y-6">
    <header>
        {{-- Judul tetap Merah untuk Peringatan --}}
        <h2 class="text-3xl font-bold text-red-600">
            ⚠️ Hapus Akun Anda
        </h2>

        <p class="mt-2 text-md text-gray-700">
            Setelah akun Anda dihapus, semua data dan sumber daya yang terkait akan dihapus secara permanen. **Tindakan ini tidak dapat dibatalkan.**
        </p>
    </header>

    {{-- Tombol untuk memicu modal konfirmasi (Tetap Merah) --}}
    <button 
        type="button" 
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 font-bold shadow-lg shadow-red-300/50 transition duration-150"
    >Hapus Akun</button>

    {{-- MODAL KONFIRMASI (Alpine.js/Tailwind CSS) --}}
    @php
        // Logic untuk menampilkan modal jika ada error penghapusan
        $showModal = $errors->hasBag('userDeletion'); 
    @endphp
    
    <div x-data="{ open: {{ $showModal ? 'true' : 'false' }} }" 
         x-show="open" 
         x-on:open-modal.window="open = $event.detail === 'confirm-user-deletion'"
         x-on:close.window="open = false" 
         style="display: {{ $showModal ? 'block' : 'none' }}"
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            {{-- Backdrop (Dipertahankan gaya default Tailwind) --}}
            <div x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900 bg-opacity-70 transition-opacity" x-on:click="open = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            {{-- Modal Content --}}
            <div x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                
                <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
                    @csrf
                    @method('delete')

                    <h2 class="text-2xl font-extrabold text-red-600 mb-2">
                        Konfirmasi Penghapusan Akun
                    </h2>

                    <p class="mt-1 text-gray-600">
                        Harap masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun Anda secara permanen.
                    </p>

                    <div class="mt-6">
                        <label for="password_delete" class="sr-only">Kata Sandi</label>

                        <input
                            id="password_delete"
                            name="password"
                            type="password"
                            {{-- Input disesuaikan dengan fokus Cyan, border error Merah --}}
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm 
                                focus:border-cyan-500 focus:ring-cyan-500 
                                @error('password', 'userDeletion') border-red-500 ring-red-500 @enderror"
                            placeholder="Masukkan Kata Sandi Anda"
                        />
                        @error('password', 'userDeletion')
                            <p class="text-sm text-red-600 mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        {{-- Tombol Batal --}}
                        <button type="button" x-on:click="open = false" 
                            class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl hover:bg-gray-200 font-semibold transition duration-150">
                            Batal
                        </button>

                        {{-- Tombol Hapus (Tetap Merah) --}}
                        <button type="submit" 
                            class="bg-red-600 text-white px-6 py-2.5 rounded-xl hover:bg-red-700 font-bold shadow-lg shadow-red-300/50 transition duration-150">
                            Hapus Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>