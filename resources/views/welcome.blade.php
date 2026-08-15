<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satria ERP - Solusi Platform Digitalisasi Sekolah Terpadu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 20px 50px -10px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 50px -10px rgba(59, 130, 246, 0.2)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- 1. NAVBAR -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="#" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-blue-500/30">
                    S
                </div>
                <span class="text-2xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-700 bg-clip-text text-transparent">
                    Satria ERP
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-8 font-semibold text-slate-600 text-sm">
                <a href="#beranda" class="hover:text-blue-600 transition">Beranda</a>
                <a href="#fitur" class="hover:text-blue-600 transition">Fitur Utama</a>
                <a href="#keunggulan" class="hover:text-blue-600 transition">Keunggulan</a>
                <a href="#mobile" class="hover:text-blue-600 transition">Mobile App</a>
                <a href="/jadwal" class="hover:text-blue-600 transition">Jadwal Pelajaran</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="/admin/login" class="px-5 py-2.5 text-sm font-semibold text-slate-700 hover:text-blue-600 transition">
                    Masuk
                </a>
                <a href="/register" class="px-6 py-2.5 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition">
                  Daftar
                  </a>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section id="beranda" class="relative pt-12 pb-20 lg:pt-20 lg:pb-28 overflow-hidden bg-gradient-to-b from-white via-blue-50/20 to-slate-50">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6 text-center lg:text-left space-y-6">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold uppercase tracking-wider">
                    ✨ #1 Solusi Digitalisasi Sekolah di Indonesia
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.15]">
                    Solusi Platform <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Digitalisasi Sekolah</span> yang Modern & Terintegrasi
                </h1>
                
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                    Mengubah pekerjaan manual di sekolah menjadi digitalisasi terintegrasi. Kelola absensi harian & kelas, jadwal pelajaran, monitoring KBM, hingga notifikasi instan ke orang tua.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="/register" class="w-full sm:w-auto px-8 py-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-2xl shadow-xl shadow-amber-500/25 transition text-center">
                        Daftar Sekarang →
                    </a>
                    <a href="https://wa.me/6281333351945" target="_blank" class="w-full sm:w-auto px-8 py-4 bg-white hover:bg-slate-50 text-blue-600 font-semibold border border-slate-200 rounded-2xl transition text-center shadow-sm flex items-center justify-center gap-2">
                        💬 Konsultasi Gratis
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 relative flex justify-center">
                <img src="{{ asset('images/satria.png') }}" alt="Satria ERP Display" class="w-full max-w-xl h-auto object-contain drop-shadow-2xl hover:scale-[1.02] transition-transform duration-500">
            </div>

        </div>
    </section>

    <!-- 3. GRID FITUR UTAMA (PERIS KELOMPOK FITUR DISEKOLAHKU) -->
    <section id="fitur" class="py-24 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <span class="px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-xs font-bold uppercase">Fitur Utama</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Semua yang dibutuhkan sekolah <span class="text-blue-600">dalam satu aplikasi</span></h2>
                <p class="text-slate-600">Dirancang khusus untuk kebutuhan sekolah di Indonesia. Mudah dipakai, kuat, dan dapat diandalkan.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-soft hover:border-blue-300 transition-all duration-300">
                    <div class="w-12 h-12 bg-amber-500 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-amber-500/20">
                        🎓
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">SPMB (Penerimaan Murid Baru)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Mengatur pendaftaran, seleksi, hingga pengumuman calon siswa baru secara terpadu dan transparan.</p>
                </div>

                <!-- Card 2 -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-soft hover:border-blue-300 transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-blue-500/20">
                        📱
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Absensi Harian Cepat</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Gantikan absensi manual siswa, guru, dan tendik dengan scan QR Code atau kartu RFID secara instan.</p>
                </div>

                <!-- Card 3 -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-soft hover:border-blue-300 transition-all duration-300">
                    <div class="w-12 h-12 bg-amber-500 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-amber-500/20">
                        📅
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Absensi Pelajaran / Mapel</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Pencatatan kehadiran siswa di setiap sesi mata pelajaran secara digital sesuai dengan roster jadwal kelas.</p>
                </div>

                <!-- Card 4 -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-soft hover:border-blue-300 transition-all duration-300">
                    <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-emerald-500/20">
                        🛡️
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Poin Pelanggaran Siswa</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Pencatatan pelanggaran disiplin siswa, akumulasi poin otomatis, serta laporan langsung ke Guru BK & Orang Tua.</p>
                </div>

                <!-- Card 5 -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-soft hover:border-blue-300 transition-all duration-300">
                    <div class="w-12 h-12 bg-purple-600 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-purple-500/20">
                        📈
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Monitoring Pelajaran Realtime</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Pantau jalannya KBM secara langsung di dashboard untuk melihat guru pengampu dan kelas yang sedang aktif.</p>
                </div>

                <!-- Card 6 -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-soft hover:border-blue-300 transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-500 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md shadow-blue-500/20">
                        🔔
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Notifikasi Wali Murid</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Kirim notifikasi otomatis secara realtime ke orang tua saat anak tiba di sekolah atau mengikuti kelas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. HIGHLIGHT KEUNGGULAN (DESAIN BARIS BERSILANG) -->
    <section id="keunggulan" class="py-24 bg-slate-50 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-5 relative flex justify-center">
                <img src="{{ asset('images/satria.png') }}" alt="Satria ERP App Mobile" class="w-full max-w-md h-auto object-contain">
            </div>

            <div class="lg:col-span-7 space-y-8">
                <div>
                    <span class="px-4 py-1.5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase">Kenapa Satria ERP?</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">Platform Digitalisasi Sekolah Terlengkap</h2>
                    <p class="text-slate-600 mt-2">Menghadirkan ekosistem digitalisasi terlengkap untuk memangkas birokrasi dan menghemat waktu guru.</p>
                </div>

                <div class="space-y-6">
                    <div class="p-6 rounded-2xl bg-white border border-slate-200/70 shadow-sm flex items-start gap-5">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0 font-bold text-xl">
                            ⏱️
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="text-lg font-bold text-slate-900">Pangkas Beban Administrasi</h4>
                                <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2 py-0.5 rounded-full">Hemat 90% Waktu</span>
                            </div>
                            <p class="text-slate-600 text-sm">Proses absensi dan rekap laporan bulanan rampung otomatis dalam hitungan detik. Guru bebas dari berkas manual.</p>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-white border border-slate-200/70 shadow-sm flex items-start gap-5">
                        <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center shrink-0 font-bold text-xl">
                            🎯
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="text-lg font-bold text-slate-900">Data Presisi & Real-Time</h4>
                                <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2 py-0.5 rounded-full">Zero Human Error</span>
                            </div>
                            <p class="text-slate-600 text-sm">Sistem terverifikasi untuk mencegah rekayasa data kehadiran dengan notifikasi langsung ke orang tua.</p>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-white border border-slate-200/70 shadow-sm flex items-start gap-5">
                        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center shrink-0 font-bold text-xl">
                            ⚡
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="text-lg font-bold text-slate-900">Adopsi Instan & Ramah Pengguna</h4>
                                <span class="bg-blue-100 text-blue-800 text-[11px] font-bold px-2 py-0.5 rounded-full">Siap Pakai Langsung</span>
                            </div>
                            <p class="text-slate-600 text-sm">Didesain dengan antarmuka yang sangat sederhana. Guru, murid, hingga orang tua dapat menggunakannya tanpa kendala.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 5. MOBILE APP BANNER SECTION (BIRU TUA PERSIS DISEKOLAHKU) -->
    <section id="mobile" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-gradient-to-r from-blue-900 via-slate-900 to-blue-900 text-white rounded-[2.5rem] p-8 sm:p-14 shadow-2xl relative overflow-hidden">
                <div class="grid lg:grid-cols-12 gap-8 items-center relative z-10">
                    
                    <div class="lg:col-span-5 space-y-6">
                        <span class="px-4 py-1.5 rounded-full bg-blue-800/80 text-blue-200 text-xs font-bold uppercase tracking-wider">Mobile App</span>
                        <h3 class="text-3xl sm:text-4xl font-extrabold text-white">Satria ERP Mobile</h3>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Aplikasi mobile yang dirancang khusus untuk menghubungkan ekosistem sekolah secara realtime. Memantau kehadiran, jadwal, serta kedisiplinan langsung dari genggaman.
                        </p>
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs font-semibold text-slate-300">
                            📱 Tersedia untuk Android & iOS
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-white/10 backdrop-blur-md rounded-2xl p-6 sm:p-8 border border-white/10">
                        <h4 class="text-amber-400 font-bold text-lg mb-6">Fitur Utama Aplikasi Mobile:</h4>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm text-slate-200">
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Akun guru & orang tua dalam satu aplikasi
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Notifikasi kedatangan & kepulangan
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Notifikasi setiap masuk pelajaran
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Notifikasi pelanggaran siswa
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Rekapan kehadiran masuk & pulang
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Rekapan kehadiran tiap pelajaran
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Jadwal pelajaran harian
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-bold">✓</span> Laporan pelanggaran siswa
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center space-y-4">
            <div class="flex items-center justify-center gap-3">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">S</div>
                <span class="text-white font-bold text-lg">Satria ERP</span>
            </div>
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} Satria ERP. Platform Digitalisasi Sekolah Terpadu.</p>
        </div>
    </footer>

    <!-- FLOATING WHATSAPP BUTTON -->
    <a href="https://wa.me/628123456789" target="_blank" class="fixed bottom-6 right-6 z-50 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-5 py-3 rounded-full shadow-2xl flex items-center gap-3 transition group">
        <span class="text-xl">💬</span>
        <span class="text-sm">Konsultasi Gratis</span>
    </a>

</body>
</html>