<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tambahkan logika booted di sini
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

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}