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
        Schema::create('managerial_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // KADIV, KADEPT, KASI, STAFF
            $table->string('name', 50);            // Kepala Divisi, dll
            $table->integer('level_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('managerial_levels');
    }
};
