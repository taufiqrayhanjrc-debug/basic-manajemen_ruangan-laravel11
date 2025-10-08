<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('jabatan', 50)->change();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('jabatan', 20)->change(); // Kembalikan ke tipe lama jika perlu
    });
}

};
