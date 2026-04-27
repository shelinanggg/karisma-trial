<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('template_surats', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['kgb', 'kenaikan_pangkat', 'surat_tugas', 'sk_jabatan', 'lainnya'])
                  ->default('lainnya');
            $table->string('nama_file');
            $table->string('path_file');
            $table->unsignedBigInteger('ukuran')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('template_surats'); }
};
