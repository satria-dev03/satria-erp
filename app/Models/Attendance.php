<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'classroom_id',
        'date',
        'status',
        'notes',
        'attachment',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Scope untuk memfilter presensi sesuai kelas guru yang sedang login
     */
    public function scopeForTeacher($query)
    {
        $user = auth()->user();

        // Jika user yang login punya classroom_id (Guru Kelas), tampilkan kelasnya saja
        if ($user && $user->classroom_id) {
            return $query->where('classroom_id', $user->classroom_id)
                ->orWhereHas('student', function ($q) use ($user) {
                    $q->where('classroom_id', $user->classroom_id);
                });
        }

        return $query; // Admin biasa/utama tetap melihat semua data
    }
}