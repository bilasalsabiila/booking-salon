<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adore Hair Studio — Booking Salon Online Modern</title>
    
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Menggunakan font Inter secara default */
        body {
            font-family: 'Inter', sans-serif;
            /* Warna latar belakang sangat lembut */
            background-color: #f7fafc; 
        }
        .fade-in {
            animation: fadeIn 1.2s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .aqua-gradient {
            /* Warna dominan: Cyan/Aqua */
            background-image: linear-gradient(to right, #06b6d4, #0891b2); 
        }
        
        /* Efek Gradien Teks (Lebih Tajam) */
        .text-gradient-clip {
            background-image: linear-gradient(to right, #06b6d4, #0891b2);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            font-weight: 900; 
            display: inline-block; 
        }

        /* Hero Bubbles */
        .hero-bg-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        .shape {
            position: absolute;
            background-color: rgba(6, 182, 212, 0.1); /* Cyan semi-transparan */
            border-radius: 50%;
            animation: float 15s infinite ease-in-out;
        }
        .shape-1 { width: 80px; height: 80px; top: 10%; left: 5%; animation-delay: 0s; }
        .shape-2 { width: 150px; height: 150px; top: 50%; right: 10%; animation-delay: 5s; background-color: rgba(6, 182, 212, 0.05); }
        .shape-3 { width: 50px; height: 50px; bottom: 20%; left: 25%; animation-delay: 10s; }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 0.6; }
            50% { transform: translateY(-20px) rotate(10deg); opacity: 0.3; }
            100% { transform: translateY(0) rotate(0deg); opacity: 0.6; }
        }
    </style>
</head>

<body class="antialiased">
    
    <!-- ====================== HEADER/NAVIGASI (Fixed & Clean) ====================== -->
    <header class="fixed w-full z-40 bg-white/95 backdrop-blur-sm shadow-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            
            <!-- Logo - MENGGUNAKAN IMAGE PLACEHOLDER PUBLIK -->
            <a href="#" class="text-2xl font-extrabold text-cyan-600 tracking-wider flex items-center gap-2">
                <!-- CATATAN: Ganti URL ini dengan path publik Anda (misalnya: /images/logo.png) saat deploy -->
                <img src="{{ asset('images/logo.png') }}"
                    alt="Adore Hair Studio Logo" 
                    class="w-8 h-8 object-contain p-0.5">
                Adore Hair Studio
            </a>

            <nav class="space-x-4 flex items-center">
                <!-- Navigasi Statis -->
                <a href="#features" class="text-gray-600 hover:text-cyan-600 font-medium hidden md:block transition">Fitur</a>
                <a href="#testimonials" class="text-gray-600 hover:text-cyan-600 font-medium hidden md:block transition">Testimoni</a>
                <a href="#cta-section" class="text-gray-600 hover:text-cyan-600 font-medium hidden md:block transition">Kontak</a>

                <!-- Tombol Masuk/Login -->
                <a href="/login" class="text-gray-700 hover:text-cyan-600 font-medium hidden sm:block">
                    Masuk
                </a>
                <!-- Tombol Daftar/Register -->
                <a href="/register" class="aqua-gradient text-white px-5 py-2.5 rounded-lg font-bold shadow-lg shadow-cyan-200 hover:opacity-90 transition duration-150 transform hover:scale-[1.02]">
                    Daftar Gratis
                </a>
            </nav>
        </div>
    </header>

    <!-- ====================== HERO SECTION (Paling Berdampak) ====================== -->
    <div class="relative min-h-screen flex items-center">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <main class="pt-28 pb-20 lg:pt-40 lg:pb-32 fade-in relative z-10 w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center gap-12">
                
                <!-- Teks Hero -->
                <div class="lg:w-1/2 text-center lg:text-left">
                    <p class="text-cyan-600 font-bold uppercase tracking-widest mb-4 text-sm">Booking Kecantikan 4.0</p>
                    
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-gray-900 mb-6 leading-tight">
                        Booking Salon
                        <span class="text-gradient-clip">Seketika</span>.
                    </h1>
                    
                    <p class="text-xl text-gray-600 mb-10 max-w-xl mx-auto lg:mx-0">
                        Temukan stylist terbaik, lihat ketersediaan *real-time*, dan pesan slot Anda tanpa perlu menunggu antrian telepon.
                    </p>
                    
                    <!-- Tombol Call to Action (CTA) -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#features" 
                            class="inline-block aqua-gradient text-white text-xl font-bold px-10 py-4 rounded-full shadow-2xl shadow-cyan-300 hover:shadow-cyan-400 transition duration-300 transform hover:scale-[1.03]">
                            Lihat Semua Layanan →
                        </a>
                        
                        <a href="#features" class="inline-block text-cyan-600 bg-white border-2 border-cyan-400 text-xl font-semibold px-8 py-4 rounded-full shadow-lg hover:bg-cyan-50 transition duration-300">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>

                <!-- Ilustrasi/Gambar Mockup -->
                <div class="lg:w-1/2 w-full mt-10 lg:mt-0">
                    <img src="{{ asset('images/dashboard.jpeg') }}"
                        class="w-full rounded-3xl shadow-2xl shadow-cyan-400 border-4 border-white transition duration-500 hover:shadow-cyan-500 transform hover:scale-[1.01]" 
                        alt="Ilustrasi Antarmuka Aplikasi Booking Salon">
                </div>
                
            </div>
        </main>
    </div>
    
    <!-- ====================== FEATURES SECTION ====================== -->
    <section id="features" class="py-20 bg-white border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-800 mb-4">Fitur yang Membuat Booking Lebih Baik</h2>
            <p class="text-lg text-gray-500 mb-12">Dirancang untuk kemudahan Anda dan efisiensi salon.</p>

            <div class="grid md:grid-cols-3 gap-8">
                
                <!-- Fitur 1 -->
                <div class="group bg-gray-50 p-8 rounded-xl shadow-lg border-2 border-transparent hover:border-cyan-400 transition duration-300 transform hover:-translate-y-2">
                    <div class="w-16 h-16 mx-auto mb-6 bg-cyan-100 rounded-full flex items-center justify-center transition group-hover:bg-cyan-600">
                        <!-- Icon Jam -->
                        <svg class="w-8 h-8 text-cyan-600 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Jadwal Real-Time</h3>
                    <p class="text-gray-500">Lihat slot yang tersedia langsung, tanpa perlu menelepon atau menunggu balasan. Selalu akurat dan instan.</p>
                </div>

                <!-- Fitur 2 -->
                <div class="group bg-gray-50 p-8 rounded-xl shadow-lg border-2 border-transparent hover:border-cyan-400 transition duration-300 transform hover:-translate-y-2">
                    <div class="w-16 h-16 mx-auto mb-6 bg-cyan-100 rounded-full flex items-center justify-center transition group-hover:bg-cyan-600">
                        <!-- Icon Stylist -->
                        <svg class="w-8 h-8 text-cyan-600 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-2.67 0-8 1.33-8 4v2h16v-2c0-2.67-5.33-4-8-4z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pilih Stylist Favorit</h3>
                    <p class="text-gray-500">Pesan perawatan dengan stylist pilihan Anda. Lihat portofolio dan rating mereka sebelum booking.</p>
                </div>

                <!-- Fitur 3 -->
                <div class="group bg-gray-50 p-8 rounded-xl shadow-lg border-2 border-transparent hover:border-cyan-400 transition duration-300 transform hover:-translate-y-2">
                    <div class="w-16 h-16 mx-auto mb-6 bg-cyan-100 rounded-full flex items-center justify-center transition group-hover:bg-cyan-600">
                        <!-- Icon Notifikasi -->
                        <svg class="w-8 h-8 text-cyan-600 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h10M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Notifikasi Otomatis</h3>
                    <p class="text-gray-500">Dapatkan pengingat janji temu melalui email atau notifikasi. Anda tidak akan pernah lupa jadwal Anda.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ====================== TESTIMONIALS SECTION ====================== -->
    <section id="testimonials" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-800 mb-4">Apa Kata Mereka?</h2>
            <p class="text-lg text-gray-500 mb-12">Ulasan jujur dari pengguna Adore Hair Studio.</p>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Testimoni 1 -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-cyan-500 flex flex-col items-center text-center">
                    <!-- Avatar Placeholder -->
                    <img class="w-16 h-16 rounded-full mb-4 shadow-md" src="https://placehold.co/64x64/0891b2/ffffff?text=JN" alt="User Avatar">
                    <p class="text-gray-600 italic mb-4">"Mencari stylist dan booking jadi super cepat!."</p>
                    <div class="font-bold text-gray-900">Jessica Naomi</div>
                    <div class="text-sm text-cyan-600">⭐⭐⭐⭐⭐</div>
                </div>

                <!-- Testimoni 2 -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-cyan-500 flex flex-col items-center text-center">
                    <!-- Avatar Placeholder -->
                    <img class="w-16 h-16 rounded-full mb-4 shadow-md" src="https://placehold.co/64x64/0891b2/ffffff?text=RA" alt="User Avatar">
                    <p class="text-gray-600 italic mb-4">"Saya seluruh fiturnya. Benar-benar solusi terbaik!"</p>
                    <div class="font-bold text-gray-900">Rizky Adiwangsa</div>
                    <div class="text-sm text-cyan-600">⭐⭐⭐⭐⭐</div>
                </div>

                <!-- Testimoni 3 -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-t-4 border-cyan-500 flex flex-col items-center text-center">
                    <!-- Avatar Placeholder -->
                    <img class="w-16 h-16 rounded-full mb-4 shadow-md" src="https://placehold.co/64x64/0891b2/ffffff?text=SM" alt="User Avatar">
                    <p class="text-gray-600 italic mb-4">"Desainnya modern dan elegan. Pengalaman booking yang sangat nyaman."</p>
                    <div class="font-bold text-gray-900">Siti Mardiana</div>
                    <div class="text-sm text-cyan-600">⭐⭐⭐⭐</div>
                </div>

            </div>
        </div>
    </section>

    <!-- ====================== FINAL CTA SECTION ====================== -->
    <section id="cta-section" class="py-20">
        <div class="max-w-4xl mx-auto aqua-gradient text-white p-12 sm:p-16 rounded-3xl shadow-2xl shadow-cyan-400 text-center transition duration-500 hover:shadow-cyan-500">
            <h2 class="text-4xl font-extrabold mb-3">Siap Mencoba Kemudahan Booking?</h2>
            <p class="text-lg opacity-90 mb-8">Daftar sekarang di Adore Hair Studio dan amankan jadwal perawatan kecantikan Anda dalam 60 detik.</p>
            
            <!-- Tombol Daftar CTA Footer -->
            <a href="/register"
                class="inline-block bg-white text-cyan-600 text-xl font-bold px-10 py-4 rounded-full shadow-lg hover:bg-gray-100 transition duration-300 transform hover:scale-[1.03]">
                Daftar Akun Gratis Sekarang!
            </a>
        </div>
    </section>

    <!-- ====================== FOOTER ====================== -->
    <footer class="mt-10 py-8 text-center text-gray-500 text-sm border-t border-gray-200 bg-white">
        &copy; 2025 Adore Hair Studio. Hak Cipta Dilindungi.
    </footer>
</body>
</html>