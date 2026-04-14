<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = ['Kasur', 'Meja Belajar', 'Lemari', 'WiFi', 'AC', 'Kamar Mandi Dalam'];
        foreach ($data as $f) {
            \App\Models\Fasilitas::create(['nama_fasilitas' => $f]);
        }
    }
}
