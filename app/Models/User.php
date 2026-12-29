<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'jenis_pengguna',
        'nomor_identitas',
        'no_telepon',
        'unit',
        'fakultas',
        'program_studi',
        'foto',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // BARU
    public function peran()
    {
        return $this->belongsTo(Peran::class);
    }

    // BARU
    public function isAdmin(): bool
    {
        return $this->peran?->nama === 'admin';
    }
}
