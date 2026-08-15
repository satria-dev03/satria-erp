<x-filament-panels::page>
    <style>
        .report-card {
            background-color: #18181b;
            border: 1px solid #27272a;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            color: #f4f4f5;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }
        .report-table th, .report-table td {
            border: 1px solid #3f3f46;
            padding: 10px 12px;
            text-align: left;
        }
        .report-table th {
            background-color: #27272a;
            color: #e4e4e7;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }
        .text-center { text-align: center !important; }
        .text-green { color: #10b981; font-weight: bold; }
        .text-amber { color: #f59e0b; font-weight: bold; }
        .text-blue { color: #3b82f6; font-weight: bold; }
        .text-red { color: #ef4444; font-weight: bold; }
        
        .badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-success { background-color: #064e3b; color: #6ee7b7; }
        .badge-danger { background-color: #7f1d1d; color: #fca5a5; }

        /* Sembunyikan kop surat di mode layar desktop */
        .kop-surat-print { display: none; }

        /* CSS KHUSUS PRINT CETAK */
        @media print {
            /* Sembunyikan Sidebar, Header, Form Filter bawaan Filament */
            aside, header, nav, .fi-sidebar, .fi-topbar, .fi-header, .no-print { 
                display: none !important; 
            }

            /* Paksa background & teks menjadi putih & hitam bersih */
            body, main, .fi-main, .fi-body {
                background: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .report-card {
                background: #ffffff !important;
                color: #000000 !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Tampilkan Kop Surat */
            .kop-surat-print {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
            }

            .report-table {
                font-size: 12px !important;
            }

            .report-table th, .report-table td {
                border: 1px solid #000000 !important;
                color: #000000 !important;
            }

            .report-table th {
                background-color: #f2f2f2 !important;
            }

            .badge {
                border: 1px solid #000 !important;
                background: transparent !important;
                color: #000 !important;
            }
        }
    </style>

    <div>
        <!-- Filter Form (Sembunyi saat diprint) -->
        <div class="report-card no-print">
            {{ $this->form }}
        </div>

        <!-- Card Tabel -->
        <div class="report-card">
            <!-- Kop Surat Khusus Mode Print -->
            <div class="kop-surat-print">
                <h2 style="margin: 0; font-size: 20px; text-transform: uppercase; font-weight: bold;">SATRIA ERP SCHOOL</h2>
                <p style="margin: 5px 0 0 0; font-size: 14px; font-weight: bold;">LAPORAN REKAPITULASI PRESENSI SISWA</p>
                <p style="margin: 3px 0 0 0; font-size: 12px; color: #333;">Periode: {{ $this->month ? date('F', mktime(0, 0, 0, $this->month, 10)) : '-' }} {{ $this->year }}</p>
            </div>

            <div style="overflow-x: auto;">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">No</th>
                            <th style="width: 140px;">NISN</th>
                            <th>Nama Siswa</th>
                            <th class="text-center text-green" style="width: 90px;">Hadir (H)</th>
                            <th class="text-center text-amber" style="width: 90px;">Sakit (S)</th>
                            <th class="text-center text-blue" style="width: 90px;">Izin (I)</th>
                            <th class="text-center text-red" style="width: 90px;">Alpa (A)</th>
                            <th class="text-center" style="width: 110px;">Kehadiran (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->reportData as $index => $row)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td style="font-family: monospace;">{{ $row['nisn'] }}</td>
                                <td style="font-weight: 600;">{{ $row['name'] }}</td>
                                <td class="text-center text-green">{{ $row['hadir'] }}</td>
                                <td class="text-center text-amber">{{ $row['sakit'] }}</td>
                                <td class="text-center text-blue">{{ $row['izin'] }}</td>
                                <td class="text-center text-red">{{ $row['alpa'] }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $row['percentage'] >= 85 ? 'badge-success' : 'badge-danger' }}">
                                        {{ $row['percentage'] }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center" style="padding: 20px; color: #a1a1aa;">
                                    Tidak ada data siswa untuk kelas dan periode yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>