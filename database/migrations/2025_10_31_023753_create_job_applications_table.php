<?php

use App\Models\Company;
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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            // Relasi ke perusahaan
            $table->foreignIdFor(Company::class)->constrained('companies')->onDelete('cascade');
            $table->integer('employee_requests')->nullable();

            // Informasi dasar lowongan
            $table->string('title');
            // $table->longText('description')->nullable();
            // $table->longText('requirements')->nullable();
            $table->string('poster')->nullable();

            // Jenis pekerjaan dan detail lainnya
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship', 'freelance'])->default('full_time');
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'manager'])->default('entry');
            $table->string('education_level')->nullable();
            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();
            $table->string('currency', 10)->default('IDR');
            $table->string('location')->nullable();
            // $table->enum('work_mode', ['onsite', 'remote', 'hybrid'])->default('onsite');

            // Status dan waktu
            $table->enum('vacancy_status', ['open', 'closed', 'draft'])->default('open');
            $table->timestamp('posted_at')->nullable();
            $table->timestamp('expired_at')->nullable();

            // Fitur tambahan
            $table->json('skills')->nullable();
            $table->string('apply_url')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('applicants_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
