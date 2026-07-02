<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->datetime('tanggal_mulai');
            $table->integer('durasi'); // in minutes
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
            $table->boolean('require_exambro')->default(true);
            $table->integer('max_toleransi_keluar')->default(3);
            $table->timestamps();
        });

        Schema::create('ujian_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_id')->constrained('ujians')->onDelete('cascade');
            $table->text('pertanyaan');
            $table->string('gambar')->nullable(); // path to question image
            $table->text('opsi_a');
            $table->text('opsi_b');
            $table->text('opsi_c');
            $table->text('opsi_d');
            $table->text('opsi_e');
            $table->char('jawaban_benar', 1); // A, B, C, D, E
            $table->timestamps();
        });

        Schema::create('ujian_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_id')->constrained('ujians')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->datetime('waktu_mulai');
            $table->datetime('waktu_selesai')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->integer('jumlah_benar')->default(0);
            $table->integer('jumlah_salah')->default(0);
            $table->integer('toleransi_keluar_sisa')->default(3);
            $table->enum('status', ['sedang_mengerjakan', 'selesai', 'diblokir'])->default('sedang_mengerjakan');
            $table->timestamps();
        });

        Schema::create('ujian_jawaban_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_siswa_id')->constrained('ujian_siswas')->onDelete('cascade');
            $table->foreignId('ujian_soal_id')->constrained('ujian_soals')->onDelete('cascade');
            $table->char('jawaban', 1)->nullable(); // A, B, C, D, E
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian_jawaban_siswas');
        Schema::dropIfExists('ujian_siswas');
        Schema::dropIfExists('ujian_soals');
        Schema::dropIfExists('ujians');
    }
};
