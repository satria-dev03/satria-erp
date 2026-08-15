<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Presensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            color: #000;
            background: #fff;
        }
        .kop {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .kop h2 {
            margin: 0;
            text-transform: uppercase;
            font-size: 18px;
        }
        .kop p {
            margin: 5px 0 0 0;
            font-size: 13px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .badge {
            border: 1px solid #000;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="kop">
        <h2>SATRIA ERP SCHOOL</h2>
        <p>LAPORAN REKAPITULASI PRESENSI SISWA</p>
        <p style="font-weight: normal; font-size: 11px; margin-top: 4px;">
            Periode: {{ $month ? date('F', mktime(0, 0, 0, $month, 10)) : '-' }} {{ $year }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th style="width: 130px;">NISN</th>
                <th>Nama Siswa</th>
                <th class="text-center" style="width: 80px;">Hadir (H)</th>
                <th class="text-center" style="width: 80px;">Sakit (S)</th>
                <th class="text-center" style="width: 80px;">Izin (I)</th>
                <th class="text-center" style="width: 80px;">Alpa (A)</th>
                <th class="text-center" style="width: 100px;">Kehadiran (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td style="font-family: monospace;">{{ $row['nisn'] }}</td>
                    <td style="font-weight: bold;">{{ $row['name'] }}</td>
                    <td class="text-center">{{ $row['hadir'] }}</td>
                    <td class="text-center">{{ $row['sakit'] }}</td>
                    <td class="text-center">{{ $row['izin'] }}</td>
                    <td class="text-center">{{ $row['alpa'] }}</td>
                    <td class="text-center">
                        <span class="badge">{{ $row['percentage'] }}%</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">
                        Tidak ada data presensi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>