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
        Schema::create('wla_task_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wla_task_id')->constrained('wla_tasks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('file')->nullable();$
            $table->string('filename')->nullable();
            $table->timestamp('submitted_at')->useCurrent();

            $table->string('before_photo')->nullable();
            $table->string('process_photo')->nullable();
            $table->string('after_photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wla_task_submissions');
    }
};
