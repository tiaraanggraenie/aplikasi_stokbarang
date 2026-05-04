<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id(); // id auto increment
            $table->string('nama');
            $table->string('jabatan');
            $table->string('id_card')->unique();
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down() {
        Schema::dropIfExists('karyawan');
    }
};