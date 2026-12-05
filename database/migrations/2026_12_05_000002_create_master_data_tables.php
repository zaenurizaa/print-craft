<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan', function (Blueprint $table) {
            $table->increments('id_bahan');
            $table->string('nama_bahan', 100);
            $table->string('gramasi', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('ukuran', function (Blueprint $table) {
            $table->increments('id_ukuran');
            $table->string('nama_ukuran', 20);
            $table->integer('biaya_tambahan')->default(0);
            $table->timestamps();
        });

        Schema::create('jenis_sablon', function (Blueprint $table) {
            $table->increments('id_jenis_sablon');
            $table->string('nama_sablon', 100);
            $table->string('area_cetak', 50)->nullable();
            $table->integer('tarif');
            $table->timestamps();
        });

        Schema::create('harga_beli_kaos', function (Blueprint $table) {
            $table->increments('id_harga_beli');
            $table->unsignedInteger('id_bahan');
            $table->integer('nilai_harga');
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir')->nullable();
            $table->timestamps();

            $table->foreign('id_bahan')
                ->references('id_bahan')
                ->on('bahan')
                ->cascadeOnDelete();
        });

        Schema::create('potongan_member', function (Blueprint $table) {
            $table->increments('id_potongan');
            $table->integer('batas_min_nilai_pesanan');
            $table->integer('persentase_potongan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('potongan_member');
        Schema::dropIfExists('harga_beli_kaos');
        Schema::dropIfExists('jenis_sablon');
        Schema::dropIfExists('ukuran');
        Schema::dropIfExists('bahan');
    }
};
