<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Pelajar Siswa</title>
    <style>
        @page {
            size: 85.6mm 53.9mm; /* Ukuran Standar ID Card (CR80) */
            margin: 0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica', 'Arial', sans-serif;
            background-color: #ffffff;
            color: #0f172a;
        }
        .card-container {
            width: 85.6mm;
            height: 53.9mm;
            position: relative;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            overflow: hidden;
        }
        .card-header {
            height: 14mm;
            background: #1e3a8a;
            color: #ffffff;
            padding: 2mm 3mm;
            width: 100%;
        }
        .school-name {
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            color: #ffffff;
        }
        .card-title {
            font-size: 5.5pt;
            color: #93c5fd;
            text-transform: uppercase;
            margin-top: 1px;
        }
        .card-body {
            padding: 3mm;
            width: 100%;
        }
        .details-col {
            float: left;
            width: 58%;
        }
        .student-name {
            font-size: 8.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .student-nisn {
            font-size: 6.5pt;
            color: #2563eb;
            font-weight: bold;
            margin-bottom: 2mm;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            font-size: 5.5pt;
            padding: 1px 0;
        }
        .label { color: #64748b; width: 35%; }
        .colon { width: 5%; color: #64748b; }
        .value { color: #1e293b; font-weight: bold; }
        .qr-col {
            float: right;
            width: 38%;
            text-align: center;
        }
        .qr-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 2mm;
            padding: 1.5mm;
            display: inline-block;
        }
        .qr-box img {
            width: 22mm;
            height: 22mm;
            display: block;
        }
        .qr-hint {
            font-size: 4.5pt;
            color: #64748b;
            margin-top: 1mm;
        }
        .card-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1.5mm;
            background: #1e3a8a;
        }
    </style>
</head>
<body>

<div class="card-container">
    <div class="card-header">
        <div class="school-name">{{ $student->school->name ?? 'UPT SD NEGERI KUTOREJO 3' }}</div>
        <div class="card-title">KARTU PRESENSI DIGITAL SISWA</div>
    </div>

    <div class="card-body">
        <div class="details-col">
            <div class="student-name">{{ $student->name }}</div>
            <div class="student-nisn">NISN: {{ $student->nisn }}</div>

            <table class="info-table">
                <tr>
                    <td class="label">Kelas</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->classroom->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis Kelamin</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <td class="label">Tgl Lahir</td>
                    <td class="colon">:</td>
                    <td class="value">{{ \Carbon\Carbon::parse($student->birth_date)->translatedFormat('d F Y') }}</td>
                </tr>
            </table>
        </div>

        <div class="qr-col">
            <div class="qr-box">
                <img src="data:image/svg+xml;base64, {!! base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(150)->generate($student->nisn)) !!} ">
            </div>
            <div class="qr-hint">Scan untuk Presensi</div>
        </div>
    </div>

    <div class="card-footer"></div>
</div>

</body>
</html>