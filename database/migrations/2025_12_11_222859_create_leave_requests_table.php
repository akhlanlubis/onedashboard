<?php

use App\Models\User;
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
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('type')->comment('annual, sick, important, maternity dll');
            $table->text('reason')->nullable()->comment('alasan cuti');
            $table->string('status')->default('pending');
            $table->text('barcode_text')->nullable();

            // Approval Atasan
            $table->unsignedBigInteger('approved_by_supervisor')->nullable();
            $table->string('status_supervisor')->nullable();
            $table->timestamp('approved_at_supervisor')->nullable();
            $table->text('barcode_text_supervisor')->nullable();

            // Approval HR
            $table->unsignedBigInteger('approved_by_hr')->nullable();
            $table->string('status_hr')->nullable();
            $table->timestamp('approved_at_hr')->nullable();
            $table->text('barcode_text_hr')->nullable();

            $table->string('attachment')->nullable(); // surat dokter, bukti darurat, dll
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
