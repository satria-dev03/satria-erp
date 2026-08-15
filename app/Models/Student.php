<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $guarded = [];

    // Filter data otomatis per sekolah & isi school_id saat tambah data baru
    protected static function booted(): void
    {
        static::addGlobalScope('school', function ($builder) {
            if (auth()->check() && auth()->user()->role !== 'super_admin') {
                $builder->where('school_id', auth()->user()->school_id);
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && ! $model->school_id) {
                $model->school_id = auth()->user()->school_id;
            }
        });
    }

    // Relasi ke Sekolah (Setiap Siswa milik 1 Sekolah)
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    // Relasi ke Kelas (Setiap Siswa terdaftar di 1 Kelas)
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }
}