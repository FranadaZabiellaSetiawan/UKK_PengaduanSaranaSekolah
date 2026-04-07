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
        Schema::create('admins', function (Blueprint $table) {
            $table->string('username', 50)->primary();
            $table->string('password', 255);
            $table->timestamps();
        });

        Schema::create('kategoris', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('ket_kategori', 30);
            $table->timestamps();
        });

        Schema::create('siswas', function (Blueprint $table) {
            $table->string('nis', 10)->primary();
            $table->string('kelas', 10);
            $table->timestamps();
        });

        Schema::create('input_aspirasis', function (Blueprint $table) {
            $table->id('id_pelaporan');
            $table->string('nis', 10);
            $table->unsignedBigInteger('id_kategori');
            $table->string('lokasi', 50);
            $table->string('ket', 50);
            $table->timestamps();

            $table->foreign('nis')->references('nis')->on('siswas')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kategori')->references('id_kategori')->on('kategoris')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id('id_aspirasi');
            $table->unsignedBigInteger('id_pelaporan');
            $table->enum('status', ['Menunggu', 'Proses', 'Selesai']);
            $table->unsignedBigInteger('id_kategori');
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->foreign('id_pelaporan')->references('id_pelaporan')->on('input_aspirasis')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kategori')->references('id_kategori')->on('kategoris')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
        Schema::dropIfExists('input_aspirasis');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('kategoris');
        Schema::dropIfExists('admins');
    }
};