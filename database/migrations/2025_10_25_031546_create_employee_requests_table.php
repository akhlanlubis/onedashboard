<?php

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
        Schema::create('employee_requests', function (Blueprint $table) {
            $table->id();
            // $table->uuid('id')->primary();
            $table->string('nomor_pengajuan')->unique();
            $table->string('nama_pemohon');
            $table->string('jabatan_pemohon')->nullable();
            $table->string('departemen');
            $table->string('posisi');
            $table->integer('jumlah_karyawan');
            $table->string('lokasi')->nullable();
            $table->date('tanggal_dibutuhkan')->nullable();
            $table->text('alasan')->nullable();
            $table->string('pendidikan_minimal')->nullable();
            $table->json('jurusan')->nullable();
            $table->string('usia');
            $table->string('catatan_tambahan')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship', 'freelance'])->default('full_time');
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'manager'])->default('entry');

            $table->string('nama_kadept')->nullable();
            $table->string('status_kadept')->default('pending');
            $table->text('catatan_kadept')->nullable();
            $table->timestamp('tanggal_operasi_kadept')->nullable();

            $table->string('nama_kadiv')->nullable();
            $table->string('status_kadiv')->default('pending');
            $table->text('catatan_kadiv')->nullable();
            $table->timestamp('tanggal_operasi_kadiv')->nullable();

            $table->string('nama_kadiv_hr')->nullable();
            $table->string('status_kadiv_hr')->default('pending');
            $table->text('catatan_kadiv_hr')->nullable();
            $table->timestamp('tanggal_operasi_kadiv_hr')->nullable();

            $table->string('nama_dirut')->nullable();
            $table->string('status_dirut')->default('pending');
            $table->text('catatan_dirut')->nullable();
            $table->timestamp('tanggal_operasi_dirut')->nullable();

            $table->string('wla')->nullable()->comment('This is file WLA');
            $table->enum('overall_status', ['pending', 'in_progress', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_requests');
    }
};
