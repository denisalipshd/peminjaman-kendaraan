<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kendaraan Dispora - Pinjam Kendaraan</title>
    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2563EB',
                        secondary: '#1E40AF',
                        success: '#10B981',
                        danger: '#EF4444',
                        warning: '#F59E0B',
                        slateBg: '#F8FAFC',
                        dark: '#0F172A',
                        customText: '#334155',
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom scrollbar & smooth transition tweak */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
        .active-nav {
            color: #2563EB !important;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-slateBg text-customText font-sans overflow-x-hidden">

    <!-- ========================================== -->
    <!-- 1. NAVBAR                                  -->
    <!-- ========================================== -->
    <header id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#home" class="text-xl font-bold text-primary flex items-center gap-2">
                        <i class="fa-solid fa-car-side"></i> Kendaraan Dispora</span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="nav-link text-sm font-medium text-slate-600 hover:text-primary transition-colors duration-200 active-nav">Beranda</a>
                    <a href="#kendaraan" class="nav-link text-sm font-medium text-slate-600 hover:text-primary transition-colors duration-200">Kendaraan</a>
                    <a href="#tentang" class="nav-link text-sm font-medium text-slate-600 hover:text-primary transition-colors duration-200">Tentang</a>
                    <a href="#footer" class="nav-link text-sm font-medium text-slate-600 hover:text-primary transition-colors duration-200">Kontak</a>
                </nav>

                <!-- Desktop Action Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/admin/login" class="text-sm font-semibold text-slate-700 hover:text-primary transition-colors duration-200">Masuk</a>
                    <a href="#kendaraan" class="bg-primary hover:bg-secondary text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        Pinjam Sekarang
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="menu-btn" class="text-slate-700 hover:text-primary focus:outline-none transition-colors duration-200" aria-label="Toggle Menu">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-100 absolute w-full left-0 transition-all duration-300 shadow-lg">
            <div class="px-4 pt-2 pb-6 space-y-4">
                <a href="#home" class="mobile-nav-link block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-primary">Beranda</a>
                <a href="#kendaraan" class="mobile-nav-link block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-primary">Kendaraan</a>
                <a href="#tentang" class="mobile-nav-link block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-primary">Tentang</a>
                <a href="#footer" class="mobile-nav-link block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-primary">Kontak</a>
                <hr class="border-slate-100 my-2">
                <div class="flex flex-col gap-3 px-3">
                    <button class="text-left font-semibold text-slate-700 hover:text-primary py-2">Masuk</button>
                    <a href="#kendaraan" class="bg-primary hover:bg-secondary text-white text-center py-3 rounded-xl font-medium shadow-md transition-all duration-300">
                        Pinjam Sekarang
                    </a>
                </div>
            </div>
        </div>
    </header>


    <!-- ========================================== -->
    <!-- 2. HERO SECTION                            -->
    <!-- ========================================== -->
    <section id="home" class="pt-32 pb-20 lg:pt-40 lg:pb-28 relative overflow-hidden bg-gradient-to-b from-blue-50/50 via-transparent to-transparent">
        <!-- Glow Decorative Backgrounds -->
        <div class="absolute top-20 right-[-10%] w-96 h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-10 left-[-10%] w-96 h-96 bg-blue-300/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-center gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center z-10">
                    <span class="inline-block bg-blue-50 text-primary px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-4 border border-blue-100">
                        🛡️ Layanan Pinjam Terpercaya di Indonesia
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-dark leading-tight mb-6">
                        Pinjam Kendaraan <br class="hidden sm:inline"> Jadi <span class="text-primary">Lebih Mudah</span>
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Nikmati perjalanan aman dan nyaman dengan armada mobil pilihan kami yang selalu prima, bersih, dan siap menemani segala kebutuhan petualangan Anda.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="#kendaraan" class="bg-primary hover:bg-secondary text-white px-8 py-4 rounded-xl font-medium shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-center">
                            Lihat Kendaraan <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
                        </a>
                        <a href="#footer" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-8 py-4 rounded-xl font-medium shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-1 text-center">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ========================================== -->
    <!-- 3. STATISTIK                               -->
    <!-- ========================================== -->
    <section class="py-10 bg-white border-y border-slate-100 relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-4 text-center divide-y md:divide-y-0 md:divide-x divide-slate-100">
                <div class="pt-4 md:pt-0">
                    <h3 class="text-3xl lg:text-4xl font-bold text-primary mb-1">100+</h3>
                    <p class="text-xs lg:text-sm text-slate-500 font-medium uppercase tracking-wider">Kendaraan Pilihan</p>
                </div>
                <div class="pt-4 md:pt-0">
                    <h3 class="text-3xl lg:text-4xl font-bold text-primary mb-1">500+</h3>
                    <p class="text-xs lg:text-sm text-slate-500 font-medium uppercase tracking-wider">Pelanggan Puas</p>
                </div>
                <div class="pt-4 md:pt-0">
                    <h3 class="text-3xl lg:text-4xl font-bold text-primary mb-1">1,000+</h3>
                    <p class="text-xs lg:text-sm text-slate-500 font-medium uppercase tracking-wider">Penyewaan Selesai</p>
                </div>
                <div class="pt-4 md:pt-0">
                    <h3 class="text-3xl lg:text-4xl font-bold text-primary mb-1">24 Jam</h3>
                    <p class="text-xs lg:text-sm text-slate-500 font-medium uppercase tracking-wider">Layanan Siaga</p>
                </div>
            </div>
        </div>
    </section>


    <!-- ========================================== -->
    <!-- 5. KENDARAAN POPULER                       -->
    <!-- ========================================== -->
    <section id="kendaraan" class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-primary text-xs font-bold uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-blue-100">Armada Pilihan</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-dark mt-4 mb-4">Kendaraan Populer Kami</h2>
                <p class="text-slate-500 text-sm sm:text-base">Pilih dari bermacam koleksi mobil premium, SUV tangguh, MPV keluarga hingga city car lincah yang siap dipinjam.</p>
            </div>

            <!-- Vehicle Grid (Cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" id="car-grid">
                <!-- Card -->
                @foreach ($kendaraan as $kendaraan)
                <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1.5 flex flex-col group">
                    <div class="relative overflow-hidden h-48 bg-slate-100">
                        <img src="{{ asset('storage/' . $kendaraan->gambar) }}" alt="{{ $kendaraan->nama_kendaraan }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <span class="absolute top-4 right-4 bg-success text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">{{ $kendaraan->status }}</span>
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $kendaraan->merk }}</span>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-calendar text-primary"></i> {{ $kendaraan->tahun }}
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-dark group-hover:text-primary transition-colors duration-200">{{ $kendaraan->nama_kendaraan }}</h3>
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            {{-- <div class="flex items-baseline justify-between mb-4">
                                <span class="text-xs text-slate-400 font-medium">Harga / Hari</span>
                                <span class="text-lg font-bold text-primary">Rp {{ number_format($kendaraan->harga_pinjam_per_hari, 0, ',', '.') }}<span class="text-xs text-slate-500 font-normal">/hari</span></span>
                            </div> --}}
                            <div class="w-full flex justify-center">
                                <button
                                    onclick="openModal(
                                        '{{ $kendaraan->id }}',
                                        '{{ $kendaraan->nama_kendaraan }}',
                                        '{{ $kendaraan->merk }}',
                                    )"
                                    class="w-full py-2.5 rounded-xl bg-primary hover:bg-secondary text-white text-xs font-semibold transition-all shadow-md"
                                >
                                    Pinjam
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- ========================================== -->
    <!-- 6. MENGAPA MEMILIH KAMI                    -->
    <!-- ========================================== -->
    <section id="tentang" class="py-20 lg:py-28 bg-white border-y border-slate-100 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-primary text-xs font-bold uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-blue-100">Mengapa Kami?</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-dark mt-4 mb-4">Keunggulan Layanan Pinjam Kami</h2>
                <p class="text-slate-500 text-sm sm:text-base">Kami berdedikasi tinggi memberikan kemudahan serta kualitas pengalaman berkendara paling mulus untuk Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1 -->
                <div class="p-8 rounded-2xl bg-slateBg border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col items-center text-center group">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 group-hover:bg-primary group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-3">Harga Terjangkau</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Nikmati tarif pinjam paling kompetitif dengan opsi paket harian yang fleksibel tanpa biaya siluman tersembunyi.</p>
                </div>

                <!-- Card 2 -->
                <div class="p-8 rounded-2xl bg-slateBg border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col items-center text-center group">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 group-hover:bg-primary group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-3">Kendaraan Terawat</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Seluruh armada menjalani proses maintenance ketat berkala demi menjamin kenyamanan maksimal & aspek keselamatan.</p>
                </div>

                <!-- Card 3 -->
                <div class="p-8 rounded-2xl bg-slateBg border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col items-center text-center group">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 group-hover:bg-primary group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-3">Booking Mudah</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Sistem reservasi full-online yang dirancang super ringkas, cepat, dan anti-ribet dalam hitungan menit saja.</p>
                </div>

                <!-- Card 4 -->
                <div class="p-8 rounded-2xl bg-slateBg border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col items-center text-center group">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 group-hover:bg-primary group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-3">Customer Support</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Tim dukungan layanan responsif kami siap sedia melayani segala pertanyaan dan bantuan darurat non-stop selama 24 jam.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- ========================================== -->
    <!-- 7. CARA PENYEUAN                           -->
    <!-- ========================================== -->
    <section class="py-20 lg:py-28 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-primary text-xs font-bold uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-blue-100">Alur Pinjam</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-dark mt-4 mb-4">Cara Mudah Menyewa</h2>
                <p class="text-slate-500 text-sm sm:text-base">Mulai perjalanan impian Anda hanya dalam empat tahapan langkah pemesanan yang praktis.</p>
            </div>

            <!-- Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Step 1 -->
                <div class="relative text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-white rounded-full shadow-lg border border-slate-100 flex items-center justify-center text-primary text-3xl mb-6 relative z-10 transition-transform duration-300 hover:scale-110">
                        <i class="fa-solid fa-car"></i>
                        <span class="absolute -top-1 -right-1 w-7 h-7 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center border-2 border-white shadow">1</span>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Pilih Kendaraan</h3>
                    <p class="text-slate-500 text-sm max-w-xs leading-relaxed">Tentukan pilihan unit mobil yang paling ideal sesuai keinginan Anda di katalog kami.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-white rounded-full shadow-lg border border-slate-100 flex items-center justify-center text-primary text-3xl mb-6 relative z-10 transition-transform duration-300 hover:scale-110">
                        <i class="fa-solid fa-file-pen"></i>
                        <span class="absolute -top-1 -right-1 w-7 h-7 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center border-2 border-white shadow">2</span>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Isi Data Diri</h3>
                    <p class="text-slate-500 text-sm max-w-xs leading-relaxed">Lengkapi informasi identitas diri secara ringkas dan tentukan jadwal tanggal pinjam Anda.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-white rounded-full shadow-lg border border-slate-100 flex items-center justify-center text-primary text-3xl mb-6 relative z-10 transition-transform duration-300 hover:scale-110">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="absolute -top-1 -right-1 w-7 h-7 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center border-2 border-white shadow">3</span>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Konfirmasi</h3>
                    <p class="text-slate-500 text-sm max-w-xs leading-relaxed">Lakukan konfirmasi pembayaran dengan beragam metode opsi aman yang tersedia.</p>
                </div>

                <!-- Step 4 -->
                <div class="relative text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-white rounded-full shadow-lg border border-slate-100 flex items-center justify-center text-primary text-3xl mb-6 relative z-10 transition-transform duration-300 hover:scale-110">
                        <i class="fa-solid fa-key"></i>
                        <span class="absolute -top-1 -right-1 w-7 h-7 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center border-2 border-white shadow">4</span>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-2">Ambil Kendaraan</h3>
                    <p class="text-slate-500 text-sm max-w-xs leading-relaxed">Mobil siap diserahterimakan langsung atau dikirim tepat ke depan pintu lokasi Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 10. CTA SECTION                            -->
    <!-- ========================================== -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-primary to-secondary rounded-3xl shadow-xl overflow-hidden relative p-8 sm:p-12 lg:p-16 text-center">
            <!-- Glow graphics inside CTA -->
            <div class="absolute -top-24 -left-24 w-80 h-80 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-blue-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">Siap Menyewa Kendaraan?</h2>
                <p class="text-blue-100 text-base sm:text-lg mb-8 leading-relaxed">
                    Dapatkan kemudahan memesan mobil sekarang juga. Perjalanan nyaman dan menyenangkan bersama keluarga telah menanti di depan mata Anda.
                </p>
                <a href="#kendaraan" class="inline-block bg-white hover:bg-slate-50 text-primary px-8 py-4 rounded-xl font-bold text-base shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    Booking Sekarang <i class="fa-solid fa-calendar-days ml-2"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- ========================================== -->
    <!-- 11. FOOTER                                 -->
    <!-- ========================================== -->
    <footer id="footer" class="bg-dark text-slate-400 pt-16 pb-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-12 pb-12 border-b border-slate-800">
            <!-- Brand & About -->
            <div class="md:col-span-4 space-y-6">
                <a href="#home" class="text-2xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-car-side text-primary"></i> Kendaraan Dispora</span>
                </a>
                <p class="text-sm leading-relaxed text-slate-400">
                    Kendaraan Dispora adalah layanan solusi pinjam kendaraan premium terpercaya di Indonesia yang menawarkan proses paling praktis, andal, fleksibel, serta didukung armada kualitas terbaik.
                </p>
                <div class="flex space-x-4">
                    <a href="#" aria-label="Facebook" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary hover:text-white flex items-center justify-center text-slate-400 transition-all duration-300">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" aria-label="Instagram" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary hover:text-white flex items-center justify-center text-slate-400 transition-all duration-300">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" aria-label="LinkedIn" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary hover:text-white flex items-center justify-center text-slate-400 transition-all duration-300">
                        <i class="fa-brands fa-linkedin-in text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="md:col-span-2 space-y-6">
                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Menu Cepat</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="#home" class="hover:text-primary transition-colors">Beranda</a></li>
                    <li><a href="#kendaraan" class="hover:text-primary transition-colors">Kendaraan</a></li>
                    <li><a href="#tentang" class="hover:text-primary transition-colors">Keunggulan</a></li>
                    <li><a href="#tentang" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="md:col-span-4 space-y-6">
                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Informasi Kontak</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-primary mt-1"></i>
                        <span>Jl. Sudirman No. 123, Senayan, Kebayoran Baru, Jakarta Selatan, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-primary"></i>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-primary"></i>
                        <span>support@pinjamku.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs gap-4">
            <p>&copy; 2026 Kendaraan Dispora. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

    <!-- Modal Pinjam -->
    <div id="pinjamModal" class="fixed inset-0 z-50 hidden bg-black/60 p-4 md:p-6 overflow-y-auto flex items-center justify-center">

        <!-- Card Modal -->
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl my-auto flex flex-col max-h-[calc(100vh-3rem)] md:max-h-[calc(100vh-5rem)]">

            <!-- Header (Fixed at top of modal) -->
            <div class="flex justify-between items-center border-b p-4 md:p-5 flex-shrink-0">
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">
                    Form Penyewaan Kendaraan
                </h2>
                <button onclick="closeModal()" class="text-3xl text-gray-500 hover:text-red-500 leading-none p-2">
                    &times;
                </button>
            </div>

            <!-- Form & Content (Scrollable if content is too long) -->
            <form action="{{ route('front.pinjam') }}" method="POST" class="flex flex-col overflow-hidden m-0">
                @csrf

                <input type="hidden" name="kendaraan_id" id="kendaraan_id">
                {{-- <input type="hidden" name="harga_per_hari" id="harga_per_hari"> --}}

                <!-- Alert Sukses -->
                @session('success')
                    <div class="mx-4 md:mx-6 mt-4 p-4 text-sm text-green-800 bg-green-50 rounded-lg border border-green-200 flex justify-between items-center" role="alert">
                        <div>
                            <span class="font-medium">Success!</span> {{ $value }}
                        </div>
                    </div>
                @endsession

                <!-- Body Content -->
                <div class="overflow-y-auto p-4 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">

                    <!-- ===================== -->
                    <!-- DATA CUSTOMER -->
                    <!-- ===================== -->
                    <div class="space-y-4">
                        <h3 class="font-bold text-lg border-b pb-2 text-gray-700">
                            Data Customer
                        </h3>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                                <div class="flex gap-2">
                                    <input
                                        type="text"
                                        name="search_nik"
                                        id="search_nik"
                                        class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                        placeholder="Masukkan NIK"
                                    >
                                    <button
                                        type="button"
                                        id="btnCari"
                                        class="px-4 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
                                        Cari
                                    </button>
                                </div>
                                <small class="text-xs text-gray-500 block mt-1">
                                    Jika sudah pernah menyewa cukup masukkan NIK.
                                </small>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                                <input
                                    type="text"
                                    name="nik"
                                    id="nik"
                                    class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                                <input
                                    type="text"
                                    name="no_hp"
                                    id="no_hp"
                                    class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                <textarea
                                    name="alamat"
                                    id="alamat"
                                    rows="3"
                                    class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ===================== -->
                    <!-- DATA PINJAM -->
                    <!-- ===================== -->
                    <div class="space-y-4">
                        <h3 class="font-bold text-lg border-b pb-2 text-gray-700">
                            Data Pinjam
                        </h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kendaraan</label>
                                <input
                                    type="text"
                                    id="modalNama"
                                    class="w-full border rounded-lg p-2 text-sm bg-gray-100 cursor-not-allowed"
                                    readonly>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Merk</label>
                                <input
                                    type="text"
                                    id="modalMerk"
                                    class="w-full border rounded-lg p-2 text-sm bg-gray-100 cursor-not-allowed"
                                    readonly>
                            </div>
                            
                            {{-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga / Hari</label>
                                <input
                                    type="text"
                                    id="modalHarga"
                                    class="w-full border rounded-lg p-2 text-sm bg-gray-100 cursor-not-allowed"
                                    readonly>
                            </div> --}}

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                                <input
                                    type="date"
                                    name="tanggal_pinjam"
                                    id="tanggal_pinjam"
                                    class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali</label>
                                <input
                                    type="date"
                                    name="tanggal_kembali"
                                    id="tanggal_kembali"
                                    class="w-full border rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            {{-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Total Harga</label>
                                <input
                                    type="text"
                                    id="total_harga_text"
                                    class="w-full border rounded-lg p-2 text-sm bg-gray-100 font-bold text-blue-600"
                                    readonly>
                                <input
                                    type="hidden"
                                    name="total_harga"
                                    id="total_harga">
                            </div> --}}
                        </div>
                    </div>
                </div>

                <!-- Footer (Fixed at bottom of modal) -->
                <div class="border-t p-4 md:p-5 flex justify-end gap-3 flex-shrink-0 bg-gray-50 rounded-b-2xl">
                    <button
                        type="button"
                        onclick="closeModal()"
                        class="px-5 py-2 rounded-lg border bg-white hover:bg-gray-100 text-sm font-medium transition">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shadow-sm">
                        Pinjam Sekarang
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- script modal --}}
    <script>
        // Jika ada session success dari Laravel, otomatis buka modalnya kembali
        @if(session('success'))
            document.getElementById('pinjamModal').classList.remove('hidden');
        @endif
    </script>

    <!-- ========================================== -->
    <!-- VANILLA JAVASCRIPT                         -->
    <!-- ========================================== -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>