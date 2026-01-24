<?php

use App\Models\Company;
use App\Models\Organization;
use App\Models\User;
use App\Models\WorkExperience;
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
        Schema::create('employee_applicants', function (Blueprint $table) {
            $table->id();
            
            $table->foreignIdFor(Company::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            
            $table->string('NIK', 50);
            $table->string('BAGIAN', 150)->nullable();
            $table->string('JABATAN', 100)->nullable();
            $table->string('ALAMAT', 200)->nullable();

            $table->string('jenjang')->nullable();
            $table->string('institusi')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('ipk')->nullable();
            $table->string('tahun_masuk')->nullable();
            $table->string('tahun_lulus')->nullable();

            $table->string('FOTO')->nullable()->comment('File FOTO');
            $table->string('KTP')->nullable()->comment('File KTP');
            $table->string('SIM')->nullable()->comment('File SIM');
            $table->string('TELEPON', 50)->nullable();
            $table->string('TEMPATLAHIR', 100)->nullable();
            $table->date('TGLLAHIR')->nullable();
            $table->string('NOKTP', 50)->nullable();
            $table->string('JENISKELAMIN', 50)->nullable();
            $table->string('AGAMA', 50)->nullable();
            $table->string('KEBANGSAAN', 100)->nullable();
            $table->string('SUKU', 100)->nullable();
            $table->string('ALAMATKTP', 200)->nullable();
            $table->string('TELEPONRUMAH', 50)->nullable();
            $table->string('CITA', 100)->nullable();
            $table->string('HOBI', 100)->nullable();
            $table->string('NAMAAYAH', 200)->nullable();
            $table->string('TEMPATLAHIRAYAH', 200)->nullable();
            $table->date('TGLLAHIRAYAH')->nullable();
            $table->string('PDDKAYAH', 100)->nullable();
            $table->string('PEKERJAANAYAH', 100)->nullable();
            $table->string('ALAMATAYAH', 200)->nullable();
            $table->decimal('PENGHASILANAYAH', 18, 2)->nullable();
            $table->string('NAMAIBU', 200)->nullable();
            $table->string('TEMPATLAHIRIBU', 200)->nullable();
            $table->date('TGLLAHIRIBU')->nullable();
            $table->string('PDDKIBU', 100)->nullable();
            $table->string('PEKERJAANIBU', 100)->nullable();
            $table->string('ALAMATIBU', 200)->nullable();
            $table->decimal('PENGHASILANIBU', 18, 2)->nullable();
            $table->string('JAMSOSTEK')->nullable()->comment('Foto JAMSOSTEK');
            $table->string('NOREKENING', 50)->nullable();
            $table->string('NONPWP', 50)->nullable();
            $table->string('BPJS')->nullable()->comment('Foto BPJS');
            $table->string('NOSIM', 30)->nullable();
            $table->string('KK')->nullable()->comment('Foto KK');
            $table->string('VAKSIN1')->nullable()->comment('Foto Vaksin 1');
            $table->string('VAKSIN2')->nullable()->comment('Foto Vaksin 2');
            $table->string('VAKSIN3')->nullable()->comment('Foto Vaksin 3');
            $table->string('NPWP')->nullable()->comment('Foto NPWP');
            $table->string('SURATSEHAT')->nullable()->comment('Foto Surat Sehat');
            $table->string('SKCK')->nullable()->comment('Foto SKCK');
            $table->string('SKBN')->nullable()->comment('Foto SKBN');
            $table->string('SIO')->nullable()->comment('Foto SIO');
            $table->string('SERTIFIKAT')->nullable()->comment('Sertifikat');
            $table->string('NOKTA', 100)->nullable();
            $table->date('MASABERLAKUKTA')->nullable();

            $table->string('CV')->nullable()->comment('File CV');
            $table->string('SURATLAMARAN')->nullable()->comment('File SURATLAMARAN');
            $table->string('PASPHOTO')->nullable()->comment('File PASPHOTO 4*6');
            $table->string('IJAZAH')->nullable()->comment('File IJAZAH');
            $table->string('TRANSKRIPNILAI')->nullable()->comment('File TRANSKRIPNILAI');
            $table->string('SURATPENGALAMANKERJA')->nullable()->comment('File SURATPENGALAMANKERJA, OPTIONAL');
            $table->string('SURATREKOMENDASI')->nullable()->comment('Surat Rekomendasi, optional');

            // $table->enum('status', ['pending', 'lolos_verifikasi_berkas', 'pending_test_kelayakan', 'lolos_test_kelayakan', 'lolos_test_wawancara', 'approved', 'rejected', 'ajukan_ke_direktur_utama', 'test_kerja_or_ttd_kontrak'])->default('pending');
            $table->string('status')->default('pending');
            $table->boolean('eligible')->default(0);

            $table->string('interview_type')->nullable(); // online / offline
            $table->string('zoom_link')->nullable(); // untuk online
            $table->string('interview_location')->nullable(); // untuk offline
            $table->dateTime('interview_schedule')->nullable(); // waktu interview

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_applicants');
    }
};
