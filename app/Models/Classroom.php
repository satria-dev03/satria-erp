<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    protected $guarded = [];

    // Relasi ke Sekolah (Setiap Kelas milik 1 Sekolah)
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    // Relasi ke Siswa (1 Kelas punya Banyak Siswa)
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}