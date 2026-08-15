<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\School;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class User extends Authenticatable
{
   
    
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'school_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    protected static function booted(): void
{
   
    // 2. Isi school_id otomatis saat membuat user baru
    static::creating(function ($user) {
        if (auth()->check() && ! $user->school_id) {
            $currentUser = auth()->user();
            if ($currentUser && $currentUser->school_id) {
                $user->school_id = $currentUser->school_id;
            }
        }
    });
}
    public function school(): BelongsTo
    {
        return $this->belongsTo(\App\Models\School::class);
    }
}
