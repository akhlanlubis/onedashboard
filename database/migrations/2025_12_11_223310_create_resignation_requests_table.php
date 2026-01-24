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
        Schema::create('resignation_requests', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id'); // Karyawan yang mengajukan resign
            $table->date('resign_date'); // Tanggal resign efektif
            $table->text('reason'); // alasan resign
            $table->string('status')->default('pending');
            // pending, reviewed, approved, rejected

            $table->unsignedBigInteger('reviewed_by')->nullable(); // atasan pertama
            $table->timestamp('reviewed_at')->nullable();

            $table->unsignedBigInteger('approved_by')->nullable(); // final approval HRD / manajer
            $table->timestamp('approved_at')->nullable();

            $table->string('attachment')->nullable(); // Lampiran surat resign (opsional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resignation_requests');
    }
};
