<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('skp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->year('tahun');
            $table->text('butir_kegiatan');
            $table->string('satuan_hasil');
            $table->decimal('target', 10, 2)->default(0);
            $table->decimal('realisasi', 10, 2)->default(0);
            $table->enum('status', ['draft', 'menunggu', 'disetujui', 'ditolak'])->default('draft');
            $table->text('catatan_pimpinan')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('bukti_skps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skp_id')->constrained('skp')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('path_file');
            $table->unsignedBigInteger('ukuran')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis_shift', ['pagi', 'siang', 'malam', 'sabtu', 'jumat']);
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('penugasan_akademiks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->enum('jenis', ['library_class', 'narasumber', 'akreditasi', 'konsultasi', 'surat_tugas']);
            $table->string('judul');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_pelaksanaan');
            $table->string('nama_institusi')->nullable();
            $table->string('nama_pengguna')->nullable();
            $table->string('nim_nip')->nullable();
            $table->string('kategori_konsultasi')->nullable();
            $table->string('path_surat')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('penugasan_akademiks');
        Schema::dropIfExists('jadwals');
        Schema::dropIfExists('bukti_skps');
        Schema::dropIfExists('skp');
    }
};
