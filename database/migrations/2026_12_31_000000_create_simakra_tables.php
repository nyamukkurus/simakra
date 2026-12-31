<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('peran', ['admin', 'guru']);
            $table->string('nomor_hp')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->string('tahun_ajaran');
            $table->integer('nilai_kkm')->default(75);
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('nis')->nullable();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nama_wali');
            $table->string('nomor_wa_wali');
            $table->timestamps();
        });

        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['H', 'I', 'S', 'A']);
            $table->string('keterangan')->nullable();
            $table->foreignId('dicatat_oleh')->constrained('pengguna')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['siswa_id', 'tanggal']);
        });

        Schema::create('aspek_nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('nama_aspek');
            $table->string('kode_singkat');
            $table->timestamps();
        });

        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('aspek_nilai_id')->constrained('aspek_nilai')->cascadeOnDelete();
            $table->string('judul_penilaian');
            $table->date('tanggal');
            $table->integer('skor')->nullable();
            $table->boolean('is_susulan')->default(false);
            $table->timestamps();
        });

        Schema::create('catatan_rapor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('semester');
            $table->string('tahun_ajaran');
            $table->text('catatan_khusus')->nullable();
            $table->enum('gaya_sapaan', ['nama', 'ananda']);
            $table->text('isi_narasi');
            $table->timestamps();
            $table->unique(['kelas_id', 'siswa_id', 'semester', 'tahun_ajaran']);
        });

        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('judul');
            $table->time('waktu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda');
        Schema::dropIfExists('catatan_rapor');
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('aspek_nilai');
        Schema::dropIfExists('absensi');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('pengguna');
    }
};
