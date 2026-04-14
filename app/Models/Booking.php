<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['id_user', 'id_kos', 'status'];

    // Relasi ke User (Siapa yang booking)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi ke Kos (Kos mana yang dibooking)
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'id_kos', 'id_kos');
    }
}
