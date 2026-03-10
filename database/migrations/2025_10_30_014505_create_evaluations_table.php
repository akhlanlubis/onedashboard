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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('NIK')->nullable();
            $table->string('NIKPENILAI')->nullable();
            $table->string('JENIS')->nullable();
            $table->integer('NILAI')->nullable();
            $table->date('BULAN')->nullable();
            $table->text('CATATAN')->nullable();
            $table->string('TIPEPENILAI')->nullable();
            $table->text('OPERAT')->nullable();
            $table->timestamp('TGLOPERAT')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
