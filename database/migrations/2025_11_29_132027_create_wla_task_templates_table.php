<?php

use App\Models\WlaFile;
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
        Schema::create('wla_task_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(WlaFile::class)->constrained('wla_files')->onDelete('cascade');
            $table->string('uraian_tugas');
            $table->enum('jenis', ['H', 'M', 'B', 'T']);

            // Target, KPI, Benchmark (isi bisa jam / menit / tanggal / jam WIB)
            $table->string('target')->nullable();
            $table->string('kpi')->nullable();
            $table->string('benchmark')->nullable();

            $table->string('dokumen_hasil')->nullable();

            // Durasi WLA
            $table->integer('durasi_waktu')->nullable();
            $table->string('satuan_durasi')->default('Menit');

            // Frekuensi & total
            $table->integer('frekuensi')->nullable();
            $table->integer('total_durasi')->nullable();

            // Reward & Punishment
            $table->decimal('punishment_nominal', 15, 2)->nullable();
            $table->decimal('reward_nominal', 15, 2)->nullable();

            // Struktur organisasi
            $table->unsignedBigInteger('jabatan_id')->nullable();
            $table->unsignedBigInteger('pic_user_id')->nullable();
            $table->string('departemen')->nullable();
            $table->unsignedBigInteger('jabatan_atasan_id')->nullable();
            $table->unsignedBigInteger('atasan_id')->nullable();
            $table->string('jabatan_bawahan')->nullable();

            // Untuk scheduling
            $table->string('hari')->nullable();      // senin, sabtu (M)
            $table->integer('tanggal')->nullable();  // 1–31 (B)
            
            $table->text('ketentuan')->nullable();
            $table->string('p_r')->nullable();
            $table->enum('type', ['kantor', 'lapangan'])->default('kantor');

            $table->boolean('aktif')->default(true);

            $table->boolean('status_penilaian')->default(false);
            $table->enum('indikator_penilaian', ['waktu', 'waktu_kuantitas', 'kuantitas'])->default('waktu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wla_task_templates');
    }
};
