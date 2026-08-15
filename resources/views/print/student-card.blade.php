<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Siswa - {{ $student->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-4">

    <!-- Tombol Cetak -->
    <div class="no-print mb-4 flex gap-2">
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 font-bold">
            🖨️ Cetak Kartu
        </button>
        <button onclick="window.close()" class="bg-gray-500 text-white px-4 py-2 rounded-lg shadow hover:bg-gray-600">
            Tutup
        </button>
    </div>

    <!-- Desain ID Card Siswa -->
    <div class="w-[340px] h-[215px] bg-white border-2 border-blue-600 rounded-xl shadow-lg relative overflow-hidden flex flex-col justify-between p-4 bg-gradient-to-br from-white to-blue-50">
        
        <!-- Header Sekolah -->
        <div class="flex items-center gap-3 border-b-2 border-blue-600 pb-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10 object-contain">
            <div>
                <h1 class="text-xs font-bold text-blue-900 uppercase tracking-wide">SATRIA SCHOOL ERP</h1>
                <p class="text-[9px] text-gray-500">KARTU TANDA SISWA RESMI</p>
            </div>
        </div>

        <!-- Body Identitas Siswa & QR Code -->
        <div class="flex items-center justify-between my-auto">
            <!-- Informasi Siswa -->
            <div class="space-y-1 text-left">
                <div>
                    <p class="text-[9px] text-gray-400 uppercase">Nama Siswa</p>
                    <p class="text-xs font-bold text-gray-800">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 uppercase">NISN</p>
                    <p class="text-xs font-semibold text-blue-700">{{ $student->nisn ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 uppercase">Kelas</p>
                    <p class="text-xs text-gray-700">{{ $student->classroom->name ?? '-' }}</p>
                </div>
            </div>

            <!-- QR Code NISN -->
            <div class="flex flex-col items-center bg-white p-1 rounded-lg border border-gray-200 shadow-sm">
                {!! QrCode::size(75)->generate($student->nisn ?? $student->id) !!}
                <span class="text-[8px] text-gray-400 mt-1">Scan Presensi</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-blue-600 -mx-4 -mb-4 p-1 text-center">
            <p class="text-[8px] text-white tracking-widest uppercase">Berlaku Selama Menjadi Siswa Aktif</p>
        </div>
    </div>

</body>
</html>