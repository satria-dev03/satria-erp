<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftarkan Sekolah Anda - Satria ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fafafa;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- HEADER / NAVBAR -->
    <header class="w-full bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-blue-500/30">
                    S
                </div>
                <span class="text-2xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-700 bg-clip-text text-transparent">
                    Satria ERP
                </span>
            </a>

            <!-- Tombol Kembali di Pojok Kanan Atas -->
            <a href="/" class="flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-4xl mx-auto px-6 py-12">
        
        <!-- TITLE SECTION -->
        <div class="text-center space-y-3 mb-10">
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold">
                🛡️ Pendaftaran Sekolah
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900">
                Daftarkan <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Sekolah Anda</span>
            </h1>
            <p class="text-slate-500 text-sm sm:text-base">
                Lengkapi formulir berikut untuk mulai menggunakan Satria ERP.
            </p>
        </div>
        <!-- ALERT NOTIFIKASI SUKSES & GAGAL -->
@if(session('success'))
    <div class="p-4 mb-6 text-sm text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-200">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="p-4 mb-6 text-sm text-rose-800 rounded-2xl bg-rose-50 border border-rose-200">
        {{ session('error') }}
    </div>
@endif
        <!-- FORM REGISTRASI -->
        <form action="{{ route('register.store') }}" method="POST" class="space-y-8">
            @csrf

            <!-- CARD 1: INFORMASI SEKOLAH -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20">
                        🏛️
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Informasi Sekolah</h2>
                        <p class="text-xs text-slate-500">Data identitas dan lokasi sekolah Anda</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">NPSN <span class="text-red-500">*</span></label>
                        <input type="text" name="npsn" placeholder="Masukkan NPSN" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Nama Sekolah <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_sekolah" placeholder="Masukkan Nama Sekolah" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Jenjang <span class="text-red-500">*</span></label>
                        <select name="jenjang" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition text-slate-600" required>
                            <option value="" disabled selected>Pilih Jenjang</option>
                            <option value="SD">SD / MI</option>
                            <option value="SMP">SMP / MTs</option>
                            <option value="SMA">SMA / MA / SMK</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Status Sekolah <span class="text-red-500">*</span></label>
                        <select name="status_sekolah" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition text-slate-600" required>
                            <option value="" disabled selected>Pilih Status</option>
                            <option value="Negeri">Negeri</option>
                            <option value="Swasta">Swasta</option>
                        </select>
                    </div>

                    <!-- DROPDOWN WILAYAH OTOMATIS -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Provinsi <span class="text-red-500">*</span></label>
                        <select id="provinsi" name="provinsi" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition text-slate-600" required>
                            <option value="" disabled selected>Sedang memuat data...</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Kabupaten / Kota <span class="text-red-500">*</span></label>
                        <select id="kabupaten" name="kabupaten" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition text-slate-600" disabled required>
                            <option value="" disabled selected>Pilih Kabupaten / Kota</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-2">Kecamatan <span class="text-red-500">*</span></label>
                    <select id="kecamatan" name="kecamatan" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition text-slate-600" disabled required>
                       <option value="" disabled selected>Pilih Kecamatan</option>
                      </select>
                     </div>
                </div>
            </div>

            <!-- CARD 2: INFORMASI AKUN PENANGGUNG JAWAB -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <div class="w-12 h-12 bg-amber-500 text-white rounded-2xl flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                        👤
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Informasi Akun</h2>
                        <p class="text-xs text-slate-500">Data penanggung jawab akun sekolah</p>
                    </div>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition" required>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Jabatan <span class="text-red-500">*</span></label>
                            <select name="jabatan" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition text-slate-600" required>
                                <option value="" disabled selected>Pilih Jabatan</option>
                                <option value="Kepala Sekolah">Kepala Sekolah</option>
                                <option value="Operator Sekolah">Operator Sekolah</option>
                                <option value="Guru / Staf">Guru / Staf</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Email Aktif <span class="text-red-500">*</span></label>
                            <input type="email" name="email" placeholder="Masukkan Email" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Nomor HP Aktif (WhatsApp) <span class="text-red-500">*</span></label>
                        <input type="tel" name="no_hp" placeholder="Masukkan Nomor HP" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Kode Referral <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" name="kode_referral" placeholder="KODE REFERRAL" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    </div>
                </div>
            </div>

            <!-- PERSETUJUAN & SUBMIT -->
            <div class="space-y-6">
                <div class="flex items-center gap-3 px-2">
                    <input type="checkbox" id="terms" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500" required>
                    <label for="terms" class="text-xs text-slate-600">
                        Saya menyetujui <a href="#" class="text-blue-600 font-semibold hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-blue-600 font-semibold hover:underline">Kebijakan Privasi</a> Satria ERP.
                    </label>
                </div>

                <button type="submit" class="w-full py-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-2xl shadow-xl shadow-amber-500/25 transition text-center text-base">
                    Daftar Sekarang
                </button>
            </div>

        </form>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200/80 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">S</div>
                    <span class="text-slate-900 font-bold text-lg">Satria ERP</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Solusi platform digitalisasi sekolah yang modern dan terintegrasi. Kelola absensi, KBM, hingga komunikasi orang tua.
                </p>
            </div>
            <div>
                <h4 class="font-bold text-slate-900 text-sm mb-3">Navigasi</h4>
                <ul class="space-y-2 text-xs text-slate-600">
                    <li><a href="/" class="hover:text-blue-600">Beranda</a></li>
                    <li><a href="/#fitur" class="hover:text-blue-600">Fitur Utama</a></li>
                    <li><a href="/jadwal" class="hover:text-blue-600">Jadwal Pelajaran</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-slate-900 text-sm mb-3">Kontak</h4>
                <p class="text-xs text-slate-600">📞 +62 812-3456-789</p>
                <p class="text-xs text-slate-600 mt-1">📍 Tuban, Jawa Timur, Indonesia</p>
            </div>
        </div>
    </footer>

    <!-- SCRIPT FETCH API WILAYAH -->
    <script>
        const baseUrl = 'https://www.emsifa.com/api-wilayah-indonesia/api';

        // 1. Fetch Provinsi saat halaman dimuat
        fetch(`${baseUrl}/provinces.json`)
            .then(res => res.json())
            .then(provinces => {
                let options = '<option value="" disabled selected>Pilih Provinsi</option>';
                provinces.forEach(prov => {
                    options += `<option value="${prov.name}" data-id="${prov.id}">${prov.name}</option>`;
                });
                document.getElementById('provinsi').innerHTML = options;
            });

        // 2. Fetch Kabupaten saat Provinsi dipilih
document.getElementById('provinsi').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const provId = selectedOption.getAttribute('data-id');
    const kabSelect = document.getElementById('kabupaten');
    const kecSelect = document.getElementById('kecamatan');

    kabSelect.innerHTML = '<option value="" disabled selected>Sedang memuat data...</option>';
    kabSelect.disabled = false;
    kecSelect.innerHTML = '<option value="" disabled selected>Pilih Kecamatan</option>';
    kecSelect.disabled = true;

    fetch(`${baseUrl}/regencies/${provId}.json`)
        .then(res => res.json())
        .then(regencies => {
            let options = '<option value="" disabled selected>Pilih Kabupaten / Kota</option>';
            regencies.forEach(kab => {
                options += `<option value="${kab.name}" data-id="${kab.id}">${kab.name}</option>`;
            });
            kabSelect.innerHTML = options;
        });
});

// 3. Fetch Kecamatan saat Kabupaten dipilih
document.getElementById('kabupaten').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const kabId = selectedOption.getAttribute('data-id');
    const kecSelect = document.getElementById('kecamatan');

    kecSelect.innerHTML = '<option value="" disabled selected>Sedang memuat data...</option>';
    kecSelect.disabled = false;

    fetch(`${baseUrl}/districts/${kabId}.json`)
        .then(res => res.json())
        .then(districts => {
            let options = '<option value="" disabled selected>Pilih Kecamatan</option>';
            districts.forEach(dist => {
                options += `<option value="${dist.name}">${dist.name}</option>`;
            });
            kecSelect.innerHTML = options;
        });
});
    </script>
</body>
</html>