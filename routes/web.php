<?php

use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Models\Classroom;
use App\Http\Controllers\RegisterController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/admin/attendance-report/print', function (\Illuminate\Http\Request $request) {
    $classroomId = $request->query('classroom_id');
    $month = (int) ($request->query('month') ?? now()->month);
    $year = (int) ($request->query('year') ?? now()->year);

    if (! $classroomId) {
        return 'Pilih kelas terlebih dahulu pada filter laporan.';
    }

    $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
    $students = Student::where('classroom_id', $classroomId)->get();

    $reportData = [];

    foreach ($students as $student) {
        $hadir = Attendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->where('status', 'hadir')
            ->count();

        $sakit = Attendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->where('status', 'sakit')
            ->count();

        $izin = Attendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->where('status', 'izin')
            ->count();

        $alpa = Attendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->where('status', 'alpa')
            ->count();

        $percentage = $daysInMonth > 0 ? round(($hadir / $daysInMonth) * 100, 1) : 0;

        $reportData[] = [
            'nisn' => $student->nisn,
            'name' => $student->name,
            'hadir' => $hadir,
            'sakit' => $sakit,
            'izin' => $izin,
            'alpa' => $alpa,
            'percentage' => $percentage,
        ];
    }

    return view('print.attendance-report', [
        'data' => $reportData,
        'month' => $month,
        'year' => $year,
    ]);
})->name('attendance-report.print')->middleware(['web', 'auth']);
Route::get('/jadwal', function (\Illuminate\Http\Request $request) {
    $classrooms = \App\Models\Classroom::all();
    $selectedClassroom = $request->get('classroom_id');

    $schedules = \App\Models\Schedule::when($selectedClassroom, function ($query, $classId) {
            return $query->where('classroom_id', $classId);
        })
        ->with(['classroom', 'subject', 'teacher'])
        ->get();

    return view('public-schedule', compact('schedules', 'classrooms', 'selectedClassroom'));
});