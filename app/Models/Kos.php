<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    protected $table = 'kos';
    protected $primaryKey = 'id_kos';

    protected $fillable = [
        'nama_kos',
        'alamat',
        'harga',
        'tipe_sewa',
        'deskripsi',
        'foto',
        'id_user',
    ];

    // Jika Anda ingin mengambil data penjual juga nanti
    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kos_fasilitas', 'id_kos', 'id_fasilitas');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_kos', 'id_kos');
    }
}
