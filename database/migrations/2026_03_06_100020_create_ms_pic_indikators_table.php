<?php

use App\Models\MsIndikator;
use App\Models\MsPic;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ms_pic_indikators', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(MsPic::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(MsIndikator::class)->constrained()->cascadeOnDelete();
            $table->date('bulan');
            $table->integer('target')->default('25');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_pic_indikators');
    }
};
