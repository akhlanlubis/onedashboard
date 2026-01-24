<?php

use App\Models\Division;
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
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->unsignedTinyInteger('level')->comment('1 = tertinggi, makin besar makin rendah');
            $table->boolean('is_structural')->default(true)->comment('false = role non-structural (teknis, staff, dll)');
            $table->timestamps();
            $table->index('level'); // Index berdasarkan level
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
