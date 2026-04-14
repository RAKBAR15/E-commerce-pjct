<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Beritahu Laravel nama tabel Anda
     */
    protected $table = 'users';

    /**
     * Kolom yang boleh diisi secara massal
     * Sesuaikan 'name' menjadi 'nama' sesuai database Anda
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    /**
     * Kolom yang disembunyikan saat data diubah ke JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting data
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: User (Penjual) bisa memiliki banyak Kos
     */
    public function kos()
    {
        return $this->hasMany(Kos::class, 'id_user');
    }

    /**
     * Relasi: User (Pembeli) bisa memiliki banyak Booking
     * (Akan berguna saat kita buat fitur Booking nanti)
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_user');
    }
}
