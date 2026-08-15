<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use UnitEnum;
use BackedEnum;

class AttendanceReport extends Page implements HasForms
{
    use InteractsWithForms;

    // Ubah tipe data $navigationIcon agar sesuai kelas induk Filament:
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    // Deklarasi tipe data $navigationGroup:
    protected static string|UnitEnum|null $navigationGroup = 'Academic';

    protected static ?string $title = 'Laporan Rekapitulasi Presensi';
    protected string $view = 'filament.pages.attendance-report';
    
   protected function getHeaderActions(): array
{
    return [
        Action::make('print')
            ->label('Cetak Laporan')
            ->icon('heroicon-o-printer')
            ->color('warning')
            ->action(function () {
                // Mengambil nilai filter yang sedang dipilih di form
                $classroomId = $this->form->getState()['classroom_id'] ?? $this->classroom_id;
                $month = $this->form->getState()['month'] ?? $this->month;
                $year = $this->form->getState()['year'] ?? $this->year;

                // Membuat URL mengarah ke route khusus cetak
                $url = route('attendance-report.print', [
                    'classroom_id' => $classroomId,
                    'month' => $month,
                    'year' => $year,
                ]);

                // Buka tab baru ke route cetak
                $this->js("window.open('{$url}', '_blank')");
            }),
    ];
}

    public ?int $classroom_id = null;
    public ?int $month = null;
    public ?int $year = null;

    public function mount(): void
    {
        $this->month = (int) date('m');
        $this->year = (int) date('Y');
        $this->classroom_id = Classroom::first()?->id;

        $this->form->fill([
            'classroom_id' => $this->classroom_id,
            'month' => $this->month,
            'year' => $this->year,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Select::make('classroom_id')
                    ->label('Pilih Kelas')
                    ->options(Classroom::pluck('name', 'id'))
                    ->required()
                    ->live(),
                Select::make('month')
                    ->label('Pilih Bulan')
                    ->options([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ])
                    ->required()
                    ->live(),
                Select::make('year')
                    ->label('Pilih Tahun')
                    ->options(array_combine(
                        range((int)date('Y') - 2, (int)date('Y') + 1),
                        range((int)date('Y') - 2, (int)date('Y') + 1)
                    ))
                    ->required()
                    ->live(),
            ])->columns(3);
    }

    public function getReportDataProperty()
    {
        if (!$this->classroom_id || !$this->month || !$this->year) {
            return collect();
        }

        $daysInMonth = Carbon::createFromDate($this->year, $this->month, 1)->daysInMonth;
        $students = Student::where('classroom_id', $this->classroom_id)->get();

        $startDate = Carbon::createFromDate($this->year, $this->month, 1)->startOfDay();
        $endDate = Carbon::createFromDate($this->year, $this->month, $daysInMonth)->endOfDay();

        $attendances = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        return $students->map(function ($student) use ($attendances, $daysInMonth) {
            $studentAttendances = $attendances->where('student_id', $student->id);
            
            $hadir = $studentAttendances->where('status', 'Hadir')->count();
            $sakit = $studentAttendances->where('status', 'Sakit')->count();
            $izin = $studentAttendances->where('status', 'Izin')->count();
            $alpa = $studentAttendances->where('status', 'Alpa')->count();

            $percentage = $daysInMonth > 0 ? round(($hadir / $daysInMonth) * 100, 1) : 0;

            return [
                'name' => $student->name,
                'nisn' => $student->nisn,
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpa' => $alpa,
                'percentage' => $percentage,
            ];
        });
    }
}