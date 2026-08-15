<?php

namespace App\Filament\Pages;

use App\Models\Attendance;
use App\Models\Student;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use UnitEnum;

class ScanAttendance extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static UnitEnum|string|null $navigationGroup = 'Academic';

    // Hapus kata static di bawah ini
    protected string $view = 'filament.pages.scan-attendance';

    public function processScan(string $nisn)
    {
        $student = Student::where('nisn', $nisn)->first();

        if (! $student) {
            Notification::make()
                ->title('Siswa Tidak Ditemukan')
                ->danger()
                ->send();
            return;
        }

        $today = now()->format('Y-m-d');

        // Cek apakah siswa sudah presensi hari ini
        $alreadyAttended = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->exists();

        if ($alreadyAttended) {
            Notification::make()
                ->title("{$student->name} Sudah Absen Hari Ini!")
                ->warning()
                ->send();
            return;
        }

        // Catat presensi
        Attendance::create([
            'student_id'   => $student->id,
            'classroom_id' => $student->classroom_id,
            'date'         => $today,
            'status'       => 'present',
            'notes'        => 'Presensi via Scan QR Code',
        ]);

        Notification::make()
            ->title("Berhasil! {$student->name} Hadir")
            ->success()
            ->send();
    }
}