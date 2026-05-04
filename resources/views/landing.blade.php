<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SupplyHub – Medion Talise</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#1B4FFF',
                            dark: '#080E2A',
                            green: '#00D4A0',
                            muted: '#94A3B8',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #080E2A;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-nav {
            background: rgba(8, 14, 42, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .glow-blue {
            box-shadow: 0 0 40px rgba(27, 79, 255, 0.25);
        }

        .glow-green {
            box-shadow: 0 0 30px rgba(0, 212, 160, 0.2);
        }

        .dot-grid {
            background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        .hero-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(27, 79, 255, 0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            transition: border-color 0.3s, transform 0.3s;
        }

        .stat-card:hover {
            border-color: rgba(27, 79, 255, 0.4);
            transform: translateY(-3px);
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 20px;
            padding: 1.75rem;
            transition: all 0.3s;
        }

        .feature-card:hover {
            background: rgba(27, 79, 255, 0.06);
            border-color: rgba(27, 79, 255, 0.3);
            transform: translateY(-4px);
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(0, 212, 160, 0.1);
            border: 1px solid rgba(0, 212, 160, 0.25);
            color: #00D4A0;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 28px;
            background: #1B4FFF;
            color: white;
            font-weight: 700;
            font-size: 15px;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.25s;
            box-shadow: 0 8px 24px rgba(27, 79, 255, 0.35);
        }

        .btn-primary:hover {
            background: #2B5FFF;
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(27, 79, 255, 0.45);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 28px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: white;
            font-weight: 600;
            font-size: 15px;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.25s;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #1B4FFF;
        }

        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.07);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .float-anim {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeUp 0.6s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
            opacity: 0;
        }

        .delay-2 {
            animation-delay: 0.2s;
            opacity: 0;
        }

        .delay-3 {
            animation-delay: 0.35s;
            opacity: 0;
        }

        .delay-4 {
            animation-delay: 0.5s;
            opacity: 0;
        }

        .nav-link {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: all 0.2s;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 1rem 1.25rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 14px;
        }

        .progress-bar {
            height: 6px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #1B4FFF, #00D4A0);
        }

        /* Mobile menu */
        #mobileMenu {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body>

    <!-- ══════════════════════ NAVBAR ══════════════════════ -->
    <nav id="mainNav"
        class="fixed top-0 left-0 right-0 h-[70px] z-[200] flex items-center px-6 md:px-14 glass-nav transition-all duration-300">

        <a href="#" class="flex items-center gap-3 shrink-0 group">
            <div class="relative">
                <div
                    class="w-9 h-9 bg-gradient-to-br from-blue-600 to-blue-400 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="bi bi-boxes text-white text-lg"></i>
                </div>
                <div
                    class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-[#00D4A0] rounded-full border-2 border-[#080E2A]">
                </div>
            </div>
            <div class="hidden sm:block">
                <span class="block text-white text-base font-black tracking-tight leading-none">SUPPLYHUB</span>
                <span class="block text-[#94A3B8] text-[9px] tracking-[2.5px] font-bold uppercase mt-0.5">Medion
                    Talise</span>
            </div>
        </a>

        <div class="hidden md:flex items-center ml-10 gap-1 flex-1">
            <a href="#" class="nav-link active">Beranda</a>
            <a href="#profil" class="nav-link">Profil Toko</a>
            <a href="#kontak" class="nav-link">Kontak</a>
        </div>

        <div class="hidden md:flex items-center gap-3">
            <a href="/login" class="btn-primary" style="padding: 9px 22px; font-size: 14px; border-radius: 11px;">
                <i class="bi bi-box-arrow-in-right"></i> Masuk Sistem
            </a>
        </div>

        <button onclick="toggleMenu()" id="menuBtn"
            class="md:hidden ml-auto w-9 h-9 flex flex-col items-center justify-center gap-[5px] rounded-lg border border-white/10 bg-white/5 focus:outline-none">
            <span id="l1" class="block w-[18px] h-0.5 bg-white transition-all duration-300 origin-center"></span>
            <span id="l2" class="block w-[18px] h-0.5 bg-white transition-all duration-300"></span>
            <span id="l3" class="block w-[18px] h-0.5 bg-white transition-all duration-300 origin-center"></span>
        </button>
    </nav>

    <!-- Mobile menu -->
    <div id="mobileMenu"
        class="fixed inset-0 z-[190] bg-[#080E2A]/97 backdrop-blur-xl translate-x-full md:hidden flex flex-col pt-24 px-8 gap-5">
        <a href="#" onclick="toggleMenu()"
            class="text-xl font-bold text-white py-2 border-b border-white/10">Beranda</a>
        <a href="#fitur" onclick="toggleMenu()"
            class="text-xl font-semibold text-white/60 py-2 border-b border-white/10">Profil Toko</a>
        <a href="#kontak" onclick="toggleMenu()" class="text-xl font-semibold text-white/60 py-2">Kontak</a>
        <div class="mt-auto mb-12">
            <a href="/login"
                class="w-full py-4 rounded-2xl bg-blue-600 text-white font-black text-center flex items-center justify-center gap-2">
                MASUK SISTEM <i class="bi bi-box-arrow-in-right"></i>
            </a>
        </div>
    </div>

    <!-- ══════════════════════ HERO ══════════════════════ -->
    <section class="relative min-h-screen flex items-center dot-grid overflow-hidden pt-20">

        <div class="hero-glow" style="top: -100px; left: -150px;"></div>
        <div class="hero-glow"
            style="bottom: -200px; right: -100px; background: radial-gradient(circle, rgba(0,212,160,0.1) 0%, transparent 70%);">
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 md:px-14 py-20 w-full">
            <div class="grid md:grid-cols-2 gap-14 items-center">

                <!-- Left -->
                <div>
                    <div class="badge fade-up delay-1 mb-6">
                        <i class="bi bi-circle-fill" style="font-size: 7px;"></i> Sistem Aktif & Terpercaya
                    </div>

                    <h1 class="text-4xl md:text-5xl font-black text-white leading-tight fade-up delay-2">
                        Kelola Rantai Pasok<br>
                        <span
                            style="background: linear-gradient(135deg, #1B4FFF, #00D4A0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Toko
                            Medion Talise</span>
                    </h1>

                    <p class="text-[#94A3B8] text-base md:text-lg leading-relaxed mt-5 fade-up delay-3">
                        Platform manajemen rantai pasok terpadu untuk toko Medion Talise.
                        Pantau stok, kelola pemasok, dan optimalkan distribusi produk medis dengan mudah dan efisien.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-8 fade-up delay-4">
                        <a href="/login" class="btn-primary">
                            <i class="bi bi-rocket-takeoff-fill"></i> Mulai Sekarang
                        </a>
                        <a href="#fitur" class="btn-ghost">
                            Lihat Fitur <i class="bi bi-arrow-down"></i>
                        </a>
                    </div>

                    <!-- Stats mini -->
                    <div class="grid grid-cols-3 gap-3 mt-10 fade-up delay-4">
                        <div class="stat-card text-center">
                            <div class="text-2xl font-black text-white">500+</div>
                            <div class="text-[#94A3B8] text-xs mt-1">Produk Terkelola</div>
                        </div>
                        <div class="stat-card text-center">
                            <div class="text-2xl font-black text-white">98%</div>
                            <div class="text-[#94A3B8] text-xs mt-1">Akurasi Stok</div>
                        </div>
                        <div class="stat-card text-center">
                            <div class="text-2xl font-black text-[#00D4A0]">Real-time</div>
                            <div class="text-[#94A3B8] text-xs mt-1">Monitoring</div>
                        </div>
                    </div>
                </div>

                <!-- Right – Dashboard preview card -->
                {{-- <div class="float-anim hidden md:block">
                    <div class="glass rounded-2xl p-5 glow-blue" style="max-width: 380px; margin-left: auto;">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-5">
                            <div>
                                <div class="text-white font-bold text-sm">Ringkasan Hari Ini</div>
                                <div class="text-[#94A3B8] text-xs mt-0.5">Selasa, 29 Apr 2025</div>
                            </div>
                            <div class="badge" style="font-size: 11px; padding: 4px 10px;">Live</div>
                        </div>

                        <!-- Metrics -->
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div
                                style="background: rgba(27,79,255,0.12); border: 1px solid rgba(27,79,255,0.2); border-radius: 12px; padding: 14px;">
                                <i class="bi bi-box-seam text-blue-400 text-xl"></i>
                                <div class="text-white font-black text-xl mt-2">248</div>
                                <div class="text-[#94A3B8] text-xs">Produk Tersedia</div>
                            </div>
                            <div
                                style="background: rgba(0,212,160,0.1); border: 1px solid rgba(0,212,160,0.2); border-radius: 12px; padding: 14px;">
                                <i class="bi bi-cart-check text-[#00D4A0] text-xl"></i>
                                <div class="text-white font-black text-xl mt-2">34</div>
                                <div class="text-[#94A3B8] text-xs">Order Hari Ini</div>
                            </div>
                            <div
                                style="background: rgba(255,183,0,0.08); border: 1px solid rgba(255,183,0,0.15); border-radius: 12px; padding: 14px;">
                                <i class="bi bi-exclamation-triangle text-yellow-400 text-xl"></i>
                                <div class="text-white font-black text-xl mt-2">12</div>
                                <div class="text-[#94A3B8] text-xs">Stok Menipis</div>
                            </div>
                            <div
                                style="background: rgba(160,100,255,0.1); border: 1px solid rgba(160,100,255,0.15); border-radius: 12px; padding: 14px;">
                                <i class="bi bi-truck text-purple-400 text-xl"></i>
                                <div class="text-white font-black text-xl mt-2">5</div>
                                <div class="text-[#94A3B8] text-xs">Pengiriman Aktif</div>
                            </div>
                        </div>

                        <!-- Stok progress -->
                        <div class="text-white text-xs font-bold mb-3">Kapasitas Gudang</div>
                        <div class="space-y-2.5">
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-[#94A3B8]">Obat-obatan</span>
                                    <span class="text-white font-semibold">72%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 72%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-[#94A3B8]">Alat Kesehatan</span>
                                    <span class="text-white font-semibold">45%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 45%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-[#94A3B8]">Suplemen</span>
                                    <span class="text-white font-semibold">88%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 88%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

            </div>
        </div>
    </section>
    <div class="divider max-w-5xl mx-auto px-6"></div>

    <!-- ══════════════════════ PROFIL TOKO ══════════════════════ -->
    <section id="profil" class="py-24 px-6 md:px-14 max-w-6xl mx-auto">

        <div class="grid md:grid-cols-2 gap-14 items-center">

            <!-- Left info -->
            <div>
                <div class="section-label mb-3">Profil Toko</div>
                <h2 class="text-3xl md:text-4xl font-black text-white leading-tight mb-5">
                    Toko Medion<br><span class="text-[#00D4A0]">Talise</span>
                </h2>
                <p class="text-[#94A3B8] leading-relaxed mb-6">
                    Medion Talise adalah toko medis yang melayani kebutuhan obat-obatan, alat kesehatan, dan suplemen
                    masyarakat di wilayah Talise dan sekitarnya. Beroperasi dengan komitmen untuk memberikan produk
                    berkualitas dengan layanan terbaik.
                </p>

                <div class="space-y-4">
                    <div class="flex gap-4 items-start">
                        <div class="w-9 h-9 shrink-0 rounded-xl flex items-center justify-center"
                            style="background: rgba(27,79,255,0.15);">
                            <i class="bi bi-geo-alt-fill text-blue-400 text-sm"></i>
                        </div>
                        <div>
                            <div class="text-white font-semibold text-sm">Lokasi</div>
                            <div class="text-[#94A3B8] text-sm mt-0.5">Jl. Talise, Palu, Sulawesi Tengah</div>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="w-9 h-9 shrink-0 rounded-xl flex items-center justify-center"
                            style="background: rgba(0,212,160,0.12);">
                            <i class="bi bi-clock-fill text-[#00D4A0] text-sm"></i>
                        </div>
                        <div>
                            <div class="text-white font-semibold text-sm">Jam Operasional</div>
                            <div class="text-[#94A3B8] text-sm mt-0.5">Senin – Sabtu, 08.00 – 21.00 WITA</div>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="w-9 h-9 shrink-0 rounded-xl flex items-center justify-center"
                            style="background: rgba(255,183,0,0.1);">
                            <i class="bi bi-award-fill text-yellow-400 text-sm"></i>
                        </div>
                        <div>
                            <div class="text-white font-semibold text-sm">Spesialisasi</div>
                            <div class="text-[#94A3B8] text-sm mt-0.5">Obat resep, OTC, alat kesehatan, suplemen</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right – store stats card -->
            <div>
                <div class="glass rounded-2xl p-6 glow-green">
                    <div class="text-white font-bold text-sm mb-5">Performa Toko</div>
                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#94A3B8]">Kepuasan Pelanggan</span>
                                <span class="text-white font-bold">4.8 / 5.0</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 96%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#94A3B8]">Kelengkapan Produk</span>
                                <span class="text-white font-bold">92%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 92%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#94A3B8]">Kecepatan Resupply</span>
                                <span class="text-white font-bold">87%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 87%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#94A3B8]">Akurasi Inventori</span>
                                <span class="text-white font-bold">98%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 98%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="divider my-5"></div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="text-center p-3 rounded-xl" style="background: rgba(255,255,255,0.04);">
                            <div class="text-2xl font-black text-white">8+ th</div>
                            <div class="text-[#94A3B8] text-xs mt-1">Berdiri Sejak</div>
                        </div>
                        <div class="text-center p-3 rounded-xl" style="background: rgba(255,255,255,0.04);">
                            <div class="text-2xl font-black text-[#00D4A0]">2k+</div>
                            <div class="text-[#94A3B8] text-xs mt-1">Pelanggan Setia</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <div class="divider max-w-5xl mx-auto px-6"></div>

    <!-- ══════════════════════ KONTAK ══════════════════════ -->
    <section id="kontak" class="py-24 px-6 md:px-14 max-w-4xl mx-auto">

        <div class="text-center mb-12">
            <div class="section-label mb-3">Hubungi Kami</div>
            <h2 class="text-3xl md:text-4xl font-black text-white">Ada Pertanyaan?</h2>
            <p class="text-[#94A3B8] mt-3">Tim kami siap membantu kebutuhan Anda seputar sistem ini</p>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="contact-item">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                    style="background: rgba(27,79,255,0.15);">
                    <i class="bi bi-telephone-fill text-blue-400"></i>
                </div>
                <div>
                    <div class="text-[#94A3B8] text-xs mb-1">Telepon</div>
                    <div class="text-white font-semibold text-sm">(0451) 123-4567</div>
                </div>
            </div>
            <div class="contact-item">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                    style="background: rgba(0,212,160,0.12);">
                    <i class="bi bi-whatsapp text-[#00D4A0]"></i>
                </div>
                <div>
                    <div class="text-[#94A3B8] text-xs mb-1">WhatsApp</div>
                    <div class="text-white font-semibold text-sm">+62 812-xxxx-xxxx</div>
                </div>
            </div>
            <div class="contact-item">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                    style="background: rgba(255,183,0,0.1);">
                    <i class="bi bi-envelope-fill text-yellow-400"></i>
                </div>
                <div>
                    <div class="text-[#94A3B8] text-xs mb-1">Email</div>
                    <div class="text-white font-semibold text-sm">medion@talise.co.id</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════ FOOTER ══════════════════════ -->
    <footer class="border-t border-white/7 py-8 px-6 md:px-14">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div
                    class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-400 rounded-lg flex items-center justify-center">
                    <i class="bi bi-boxes text-white text-sm"></i>
                </div>
                <span class="text-white font-bold text-sm">SupplyHub · Medion Talise</span>
            </div>
            <div class="text-[#94A3B8] text-xs">
                © 2025 Medion Talise. Sistem Manajemen Rantai Pasok.
            </div>
            <div class="flex gap-4">
                <a href="#" class="text-[#94A3B8] hover:text-white text-xs transition-colors">Kebijakan
                    Privasi</a>
                <a href="#" class="text-[#94A3B8] hover:text-white text-xs transition-colors">Syarat
                    Penggunaan</a>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu
        const menu = document.getElementById('mobileMenu');
        const l1 = document.getElementById('l1');
        const l2 = document.getElementById('l2');
        const l3 = document.getElementById('l3');
        let menuOpen = false;

        function toggleMenu() {
            menuOpen = !menuOpen;
            if (menuOpen) {
                menu.classList.remove('translate-x-full');
                l1.style.transform = 'rotate(45deg) translateY(7px)';
                l2.style.opacity = '0';
                l3.style.transform = 'rotate(-45deg) translateY(-7px)';
            } else {
                menu.classList.add('translate-x-full');
                l1.style.transform = '';
                l2.style.opacity = '';
                l3.style.transform = '';
            }
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('mainNav');
            nav.style.height = window.scrollY > 20 ? '62px' : '70px';
        });
    </script>

</body>

</html>
