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
        Schema::create('wla_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pic_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('position_id')->nullable()->constrained('positions')->cascadeOnDelete();
            $table->foreignId('wla_task_template_id')->nullable()->constrained('wla_task_templates')->cascadeOnDelete();

            $table->date('tanggal');
            $table->string('aktivitas');

            $table->string('target')->nullable()->comment('versi user');
            $table->string('kpi')->nullable()->comment('versi user');
            $table->string('benchmark')->nullable()->comment('versi user');
            $table->string('qty')->nullable()->comment('versi user');
            $table->text('keterangan')->nullable()->comment('versi user');
            $table->string('durasi')->nullable()->comment('versi user');

            // $table->integer('realisasi')->nullable();
            // $table->integer('durasi_realisasi')->nullable();
            $table->enum('status', ['todo', 'progress', 'reject', 'done'])->default('todo');
            $table->string('dokumen_upload')->nullable();
            $table->text('catatan')->nullable();
            $table->decimal('punishment_nominal', 15, 2)->nullable();
            $table->decimal('reward_nominal', 15, 2)->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();

            $table->timestamp('submitted_at')->nullable();

            // Biar tidak dobel task
            $table->unique([
                'pic_user_id',
                'wla_task_template_id',
                'tanggal',
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wla_tasks');
    }
};
