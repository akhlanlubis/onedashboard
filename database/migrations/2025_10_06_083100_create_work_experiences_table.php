<?php

use App\Models\EmployeeApplicant;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('work_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(EmployeeApplicant::class)->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('position');
            $table->text('job_description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            // $table->boolean('is_current')->default(false);
            $table->string('location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_experiences');
    }
};
