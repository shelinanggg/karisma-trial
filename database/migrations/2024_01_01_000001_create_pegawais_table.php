<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nik')->nullable();
            $table->string('nama');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->enum('fungsional', ['Pustakawan', 'Arsiparis', 'Fungsional Umum'])->default('Pustakawan');
            $table->string('jabatan_pustakawan')->nullable();
            $table->date('tmt_jabatan_pustakawan')->nullable();
            $table->string('pangkat')->nullable();
            $table->string('golongan')->nullable();
            $table->date('tmt_pangkat')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('kualifikasi_pendidikan')->nullable();
            $table->date('tanggal_kgb')->nullable();
            $table->string('unit_kerja');
            $table->enum('status_kepegawaian', ['PNS', 'CPNS', 'PTT', 'CPT'])->default('PNS');
            $table->date('tmt_kerja')->nullable();
            $table->date('batas_usia_pensiun')->nullable();
            $table->string('cluster_sertifikasi')->nullable();
            $table->decimal('angka_kredit_kumulatif', 10, 2)->default(0);
            $table->decimal('angka_kredit_dipersyaratkan', 10, 2)->default(0);
            $table->string('foto')->nullable();
            $table->string('email')->nullable();
            $table->string('no_hp')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('pegawais'); }
};
