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
        Schema::create('create_kos_tables', function (Blueprint $table) {
            $table->id('id_kos'); // Primary Key
            $table->foreignId('id_penjual')->constrained('users')->onDelete('cascade');
            $table->string('nama_kos', 100);
            $table->text('alamat');
            $table->integer('harga');
            $table->enum('tipe_sewa', ['harian', 'bulanan']);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps(); // Pengganti created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('create_kos_tables');
    }
};
