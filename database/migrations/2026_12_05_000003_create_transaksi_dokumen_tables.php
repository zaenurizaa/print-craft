<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->string('nomor_pesanan', 30)->unique();
            $table->unsignedInteger('id_customer');
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_bahan');
            $table->unsignedInteger('id_ukuran');
            $table->unsignedInteger('id_jenis_sablon');
            $table->integer('titik_sablon')->default(1);
            $table->integer('jumlah');
            $table->integer('harga_dasar');
            $table->integer('margin_persen')->default(30);
            $table->integer('potongan')->default(0);
            $table->integer('total_harga');
            $table->date('tanggal_pesan');
            $table->date('deadline');
            $table->enum('status_pesanan', [
                'Menunggu Bahan',
                'Produksi Sablon',
                'Selesai Sablon',
                'Siap Diambil',
                'Selesai',
            ])->default('Menunggu Bahan');
            $table->enum('status_pembayaran', ['Belum Bayar', 'DP 50%', 'Lunas'])->default('DP 50%');
            $table->integer('sisa_piutang')->default(0);
            $table->string('file_desain', 255)->nullable();
            $table->text('catatan_desain')->nullable();
            $table->timestamps();

            $table->index(['id_cabang', 'tanggal_pesan']);
            $table->index(['deadline', 'status_pembayaran']);

            $table->foreign('id_customer')->references('id_customer')->on('customer')->restrictOnDelete();
            $table->foreign('id_cabang')->references('id_cabang')->on('cabang')->restrictOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('bahan')->restrictOnDelete();
            $table->foreign('id_ukuran')->references('id_ukuran')->on('ukuran')->restrictOnDelete();
            $table->foreign('id_jenis_sablon')->references('id_jenis_sablon')->on('jenis_sablon')->restrictOnDelete();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan');
            $table->enum('jenis_pembayaran', ['DP 50%', 'Pelunasan'])->default('DP 50%');
            $table->string('metode_pembayaran', 50)->default('Tunai');
            $table->integer('nominal');
            $table->dateTime('tanggal_bayar')->useCurrent();
            $table->timestamps();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->restrictOnDelete();
        });

        Schema::create('pengadaan_kaos', function (Blueprint $table) {
            $table->increments('id_pengadaan');
            $table->string('nomor_po', 30)->unique();
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_harga_beli');
            $table->string('pemasok', 100);
            $table->integer('jumlah');
            $table->date('tanggal_pengadaan');
            $table->enum('status_pengadaan', [
                'Dipesan ke Vendor',
                'Dalam Pengiriman',
                'Tiba di Cabang',
            ])->default('Dipesan ke Vendor');
            $table->timestamps();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->restrictOnDelete();
            $table->foreign('id_harga_beli')->references('id_harga_beli')->on('harga_beli_kaos')->restrictOnDelete();
        });

        Schema::create('invoice', function (Blueprint $table) {
            $table->increments('id_invoice');
            $table->unsignedInteger('id_pesanan');
            $table->string('nomor_invoice', 30)->unique();
            $table->date('tanggal_invoice');
            $table->string('file_pdf', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->restrictOnDelete();
        });

        Schema::create('pengiriman_invoice', function (Blueprint $table) {
            $table->increments('id_pengiriman');
            $table->unsignedInteger('id_invoice');
            $table->enum('channel', ['WhatsApp', 'Email']);
            $table->string('tujuan', 100);
            $table->enum('status_kirim', ['Pending', 'Terkirim', 'Gagal'])->default('Pending');
            $table->dateTime('waktu_kirim')->nullable();
            $table->timestamps();

            $table->foreign('id_invoice')->references('id_invoice')->on('invoice')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman_invoice');
        Schema::dropIfExists('invoice');
        Schema::dropIfExists('pengadaan_kaos');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
    }
};
