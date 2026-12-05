<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabang', function (Blueprint $table) {
            $table->increments('id_cabang');
            $table->string('nama_cabang', 100);
            $table->text('alamat');
            $table->string('no_telp', 20);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('akun', function (Blueprint $table) {
            $table->increments('id_akun');
            $table->unsignedInteger('id_cabang')->nullable();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
            $table->enum('peran', ['Owner', 'Admin'])->default('Admin');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_cabang')
                ->references('id_cabang')
                ->on('cabang')
                ->nullOnDelete();
        });

        Schema::create('customer', function (Blueprint $table) {
            $table->increments('id_customer');
            $table->string('nama', 100);
            $table->string('no_whatsapp', 20)->unique();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('kategori', ['Member', 'Non-Member'])->default('Non-Member');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer');
        Schema::dropIfExists('akun');
        Schema::dropIfExists('cabang');
    }
};
