<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'pegawai'])->default('pegawai');
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | SOPIR
        |--------------------------------------------------------------------------
        */
        Schema::create('sopirs', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('nama');
            $table->string('no_hp')->nullable();
            $table->string('alamat')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | TRUK
        |--------------------------------------------------------------------------
        */
        Schema::create('truks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_polisi')->unique();
            $table->string('nomor_lambung')->nullable();
            $table->string('jenis_truk')->nullable();
            $table->decimal('kapasitas', 10, 2)->nullable();
            $table->foreignId('sopir_id')
                ->nullable()
                ->constrained('sopirs')
                ->nullOnDelete();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | LOKASI
        |--------------------------------------------------------------------------
        */
        Schema::create('lokasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('alamat')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | ANTRIAN
        |--------------------------------------------------------------------------
        */
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_antrian')->unique();

            $table->foreignId('sopir_id')
                ->constrained('sopirs')
                ->cascadeOnDelete();

            $table->foreignId('truk_id')
                ->constrained('truks')
                ->cascadeOnDelete();

            $table->foreignId('lokasi_id')
                ->nullable()
                ->constrained('lokasis')
                ->nullOnDelete();

            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();

            $table->enum('status', [
                'menunggu',
                'dipanggil',
                'ditimbang',
                'bongkar',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | TIMBANGAN
        |--------------------------------------------------------------------------
        */
        Schema::create('timbangans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('antrian_id')
                ->constrained('antrians')
                ->cascadeOnDelete();

            $table->decimal('berat_masuk', 12, 2)->nullable();
            $table->decimal('berat_keluar', 12, 2)->nullable();
            $table->decimal('berat_bersih', 12, 2)->nullable();

            $table->date('tanggal_timbang');
            $table->time('jam_timbang')->nullable();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | BONGKAR
        |--------------------------------------------------------------------------
        */
        Schema::create('bongkars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('antrian_id')
                ->constrained('antrians')
                ->cascadeOnDelete();

            $table->foreignId('lokasi_id')
                ->nullable()
                ->constrained('lokasis')
                ->nullOnDelete();

            $table->date('tanggal_bongkar');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();

            $table->enum('status', [
                'menunggu',
                'proses',
                'selesai'
            ])->default('menunggu');

            $table->text('keterangan')->nullable();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bongkars');
        Schema::dropIfExists('timbangans');
        Schema::dropIfExists('antrians');
        Schema::dropIfExists('lokasis');
        Schema::dropIfExists('truks');
        Schema::dropIfExists('sopirs');
        Schema::dropIfExists('users');
    }
};