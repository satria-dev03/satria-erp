<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-4 text-center text-blue-600">Jadwal Pelajaran Sekolah</h1>

        <form method="GET" action="/jadwal" class="mb-6">
            <label class="block text-sm font-medium mb-1">Pilih Kelas:</label>
            <select name="classroom_id" onchange="this.form.submit()" class="w-full md:w-1/3 p-2 border rounded-md">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classrooms as $class)
                    <option value="{{ $class->id }}" {{ $selectedClassroom == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-3 border">Hari</th>
                        <th class="p-3 border">Waktu</th>
                        <th class="p-3 border">Mata Pelajaran</th>
                        <th class="p-3 border">Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            <td class="p-3 border font-medium">{{ $schedule->day }}</td>
                            <td class="p-3 border">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                            <td class="p-3 border font-semibold text-blue-800">{{ $schedule->subject->name ?? '-' }}</td>
                            <td class="p-3 border">{{ $schedule->teacher->name ?? 'Belum Ditentukan' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500">
                                {{ $selectedClassroom ? 'Belum ada jadwal untuk kelas ini.' : 'Pilih kelas terlebih dahulu untuk melihat jadwal.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>