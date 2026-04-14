<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id('id_kos'); // Primary Key
            $table->string('nama_kos');
            $table->text('alamat');
            $table->integer('harga');
            $table->string('tipe_sewa'); // misal: bulan, tahun
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();

            // Ini kolom yang tadi hilang dan bikin error di Controller:
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
