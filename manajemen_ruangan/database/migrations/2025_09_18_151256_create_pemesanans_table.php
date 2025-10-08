<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk buat tabel pemesanans
     */
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('name');
            $table->string('department');
            $table->text('purpose');
            $table->integer('participants')->nullable();
            $table->string('equipment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi dengan hapus tabel pemesanans
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
