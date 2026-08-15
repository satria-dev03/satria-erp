<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;

class AttendanceOverviewChart extends ChartWidget
{
    // Hilangkan kata 'static' di sini
    protected ?string $heading = 'Rekapitulasi Presensi Siswa Bulan Ini';

    // $sort tetap menggunakan 'static'
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $currentMonth = now()->month;
        $currentYear  = now()->year;

        $presentCount = Attendance::whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->where('status', 'present')
            ->count();

        $permissionCount = Attendance::whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->where('status', 'permission')
            ->count();

        $sickCount = Attendance::whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->where('status', 'sick')
            ->count();

        $alphaCount = Attendance::whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->where('status', 'alpha')
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Presensi',
                    'data' => [
                        $presentCount,
                        $permissionCount,
                        $sickCount,
                        $alphaCount,
                    ],
                    'backgroundColor' => [
                        '#22c55e', // Hijau - Hadir
                        '#3b82f6', // Biru - Izin
                        '#f59e0b', // Kuning - Sakit
                        '#ef4444', // Merah - Alpa
                    ],
                ],
            ],
            'labels' => ['Hadir', 'Izin', 'Sakit', 'Alpa'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}