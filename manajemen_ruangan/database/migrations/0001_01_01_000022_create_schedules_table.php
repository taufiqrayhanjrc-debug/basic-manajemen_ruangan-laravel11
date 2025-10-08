<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchedulesTable extends Migration
{
    public function up()
    {
        Schema::create('schedules', function (Blueprint $table) {
        $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status')->default('pending'); // pending, used, cancelled
            $table->string('name', 25); // nama yang pesan
            $table->string('department')->nullable();
            $table->string('purpose')->nullable();
            $table->integer('participants')->nullable();
            $table->string('equipment')->nullable();
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('schedules');
    }
}
