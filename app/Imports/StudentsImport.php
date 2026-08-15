<?php

namespace App\Imports;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\School;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class StudentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $row = array_change_key_case($row, CASE_LOWER);

        $name = $row['nama'] ?? $row['name'] ?? null;
        if (empty($name)) {
            return null;
        }

        $schoolId = auth()->user()?->school_id ?? School::first()?->id ?? 1;

        // Ambil Kelas
        $rawKelas = $row['kelas'] ?? $row['class'] ?? null;
        $classroomName = $rawKelas;
        if ($rawKelas && !str_contains(strtolower((string)$rawKelas), 'kelas')) {
            $classroomName = 'Kelas ' . trim($rawKelas);
        }

        $classroom = Classroom::where('school_id', $schoolId)
            ->where(function ($query) use ($rawKelas, $classroomName) {
                $query->where('name', $rawKelas)->orWhere('name', $classroomName);
            })
            ->first();

        // PARSING TANGGAL LAHIR (Dapat membaca angka Excel maupun Teks biasa)
        $rawBirthDate = $row['tanggal_lahir'] ?? $row['birth_date'] ?? null;
        $birthDate = null;

        if (!empty($rawBirthDate)) {
            try {
                if (is_numeric($rawBirthDate)) {
                    // Jika format sel Excel berupa Date/Number
                    $birthDate = Carbon::instance(ExcelDate::excelToDateTimeObject($rawBirthDate))->format('Y-m-d');
                } else {
                    // Jika berupa Teks seperti '2014-05-09' atau '09/05/2014'
                    $birthDate = Carbon::parse(trim((string)$rawBirthDate))->format('Y-m-d');
                }
            } catch (\Exception $e) {
                $birthDate = null;
            }
        }

        // Gender
        $gender = $row['jenis_kelamin'] ?? $row['gender'] ?? null;
        if ($gender) {
            $gender = strtoupper(trim((string)$gender));
        }

        // UPDATE jika nama sudah ada, BUAT BARU jika belum ada
        return Student::updateOrCreate(
            [
                'school_id' => $schoolId,
                'name'      => trim($name),
            ],
            [
                'classroom_id' => $classroom?->id,
                'nisn'         => $row['nisn'] ?? null,
                'gender'       => $gender,
                'birth_date'   => $birthDate,
                'address'      => $row['alamat'] ?? $row['address'] ?? null,
            ]
        );
    }
}