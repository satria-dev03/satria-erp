<?php

namespace App\Filament\Resources\Attendances\Pages;

use App\Filament\Resources\Attendances\AttendanceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Carbon;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_excel')
                ->label('Download Excel / CSV')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    $attendances = \App\Models\Attendance::forTeacher()
                    ->with(['student.school', 'student.classroom'])
                    ->get();
                    
                    // Menambahkan BOM (Byte Order Mark) agar Excel membaca UTF-8 dengan rapi
                    $output = "\xEF\xBB\xBF";
                    
                    // Header dengan pemisah Tab (\t) agar Excel otomatis memisahkannya ke kolom terpisah
                    $output .= "No\tTanggal\tSekolah\tKelas\tNama Siswa\tStatus\tJam Masuk\n";

                    $no = 1;
                    foreach ($attendances as $row) {
                        $school  = $row->student->school->name ?? '-';
                        $class   = $row->student->classroom->name ?? '-';
                        $student = $row->student->name ?? '-';
                        
                        // Konversi status ke Bahasa Indonesia jika tersimpan sebagai 'present'
                        $status = match (strtolower($row->status ?? '')) {
                            'present', 'hadir' => 'Hadir',
                            'sick', 'sakit'    => 'Sakit',
                            'permission', 'izin' => 'Izin',
                            'absent', 'alpa'   => 'Alpa',
                            default            => $row->status ?? '-',
                        };

                        // Pengecekan kolom Jam Masuk (mencoba time_in, scanned_at, atau created_at)
                        $rawTime = $row->time_in ?? $row->scanned_at ?? $row->created_at;
                        $timeIn  = $rawTime ? Carbon::parse($rawTime)->format('H:i:s') : '-';
                        $dateFormatted = $row->date ? Carbon::parse($row->date)->format('d/m/Y') : '-';

                        $output .= "{$no}\t{$dateFormatted}\t{$school}\t{$class}\t{$student}\t{$status}\t{$timeIn}\n";
                        $no++;
                    }

                    return response()->streamDownload(function () use ($output) {
                        echo $output;
                    }, 'Laporan_Presensi_' . date('Y-m-d') . '.xls', [
                        'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                    ]);
                }),

            Actions\CreateAction::make(),
        ];
    }
}