<?php

use App\Models\Division;
use App\Models\Indicator;
use App\Models\Position;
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
        Schema::create('division_indicators', function (Blueprint $table) {
            $table->id();
            // $table->foreignIdFor(Division::class);
            $table->foreignIdFor(Indicator::class);
            $table->foreignIdFor(Position::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('division_indicators');
    }
};
