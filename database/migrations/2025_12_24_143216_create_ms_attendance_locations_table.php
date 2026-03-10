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
        Schema::create('ms_attendance_locations', function (Blueprint $table) {
            $table->id();
            $table->string('location_code', 100);
            $table->string('location_name', 100);
            $table->string('lat_long', 100);
            $table->string('status', 20)->nullable();
            $table->string('outstation_status', 20)->nullable();
            $table->boolean('is_outstation_active')->default(true);
            $table->string('lkpm_account', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_attendance_locations');
    }
};
