<?php

use App\Models\User;
use App\Models\Company;
use App\Models\Division;
use App\Models\Position;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id('ID'); 

            $table->foreignIdFor(Company::class);
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Division::class)->nullable();
            $table->foreignIdFor(Position::class)->nullable();
            
            $table->string('NIK', 50)->unique();
            $table->string('BAGIAN', 150)->nullable();
            $table->string('JABATAN', 100)->nullable();
            $table->string('GOLONGAN', 50)->nullable();
            $table->string('STATUS', 150)->nullable();
            $table->string('ALAMAT', 200)->nullable();
            $table->string('TELEPON', 50)->nullable();
            $table->decimal('GAJIPOKOK', 18, 2)->nullable();
            $table->decimal('TJNATURA', 18, 2)->nullable();
            $table->decimal('TJLEMBUR', 18, 2)->nullable();
            $table->decimal('UANGMAKAN', 18, 2)->nullable();
            $table->decimal('BONUSPRODUKSI', 18, 2)->nullable();
            $table->decimal('PTKP', 18, 2)->nullable();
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

            $table->string('FOTO')->nullable();
            $table->string('KTP')->nullable();
            $table->string('SIM')->nullable();
            $table->string('JAMSOSTEK')->nullable()->comment('Foto JAMSOSTEK');
            $table->date('TGLMASUKKARYAWAN')->nullable();
            $table->string('AKTIF', 20)->nullable();
            $table->decimal('TJJABATAN', 18, 2)->nullable();
            $table->decimal('GAJIJAMSOSTEK', 18, 2)->nullable();
            $table->string('KELOMPOK', 100)->nullable();
            $table->decimal('NILAIJAMSOSTEK', 18, 5)->nullable();
            $table->string('NOREKENING', 50)->nullable();
            $table->string('NONPWP', 50)->nullable()->comment('Foto NPWP');
            $table->decimal('JKS', 18, 2)->nullable();
            $table->string('TANPAJHT', 20)->nullable();
            $table->decimal('ASURANSI', 18, 2)->nullable();
            $table->string('BKNKARYAWAN')->nullable();
            $table->string('BPJS')->nullable()->comment('Foto BPJS');
            $table->decimal('INSENTIFHARIAN', 18, 2)->nullable();
            $table->string('KETERANGAN', 255)->nullable();
            $table->decimal('POTJKS', 18, 2)->nullable();
            $table->string('BANK', 255)->nullable();
            $table->string('ATASNAMA', 70)->nullable();
            $table->decimal('JKM', 9, 2)->default(0);
            $table->decimal('JKK', 9, 2)->default(0);
            $table->string('NOSIM', 30)->nullable();
            $table->string('SIO', 40)->nullable();
            $table->string('STATUSKERJA', 20)->nullable();
            $table->string('NOMORBPJS', 40)->nullable();
            $table->string('NOMORJAMSOSTEK', 40)->nullable();
            $table->string('KELOMPOKPAJAK', 50)->nullable();
            $table->string('CLEARINGCODE', 50)->nullable();
            $table->decimal('TJTRANSPORT', 18, 2)->nullable();
            $table->string('OPERAT', 100)->nullable();
            $table->decimal('GAJIJP', 18, 2)->default(0);
            $table->decimal('GAJIBULANAN', 18, 2)->nullable();
            $table->string('KATEGORIJABATAN', 100)->nullable();
            $table->decimal('NILAIKONTRAK', 18, 2)->default(0);
            $table->string('STATUSUPDATE', 20)->default('N');
            $table->string('NOODNER', 20)->nullable();
            $table->string('STATUSKONTRAK', 200)->nullable();
            $table->string('GAJIUMR', 20)->default('N');
            $table->decimal('GAJIHARIAN', 18, 2)->default(0);
            $table->string('IDCARD')->nullable();
            $table->string('LEVELMANAJERIAL', 20)->nullable();
            $table->string('GOLONGANGAJI', 20)->nullable();
            $table->string('KLASIFIKASIKERJA', 20)->nullable();
            $table->string('KK')->nullable();
            $table->string('STATUSFULLHK', 20)->default('N');
            $table->string('PASSWORD', 20)->nullable();
            $table->string('DEVICEID', 255)->nullable();
            $table->string('VAKSIN1')->nullable();
            $table->string('VAKSIN2')->nullable();
            $table->string('VAKSIN3')->nullable();
            $table->string('NPWP')->nullable();
            $table->string('SURATSEHAT')->nullable();
            $table->string('SKCK')->nullable();
            $table->decimal('TJKEAHLIAN', 18, 2)->nullable();
            $table->string('FASKES', 255)->nullable();
            $table->string('INISIAL', 255)->nullable();
            $table->string('PENJAMIN', 255)->nullable();
            $table->string('NOKK', 25)->nullable();
            $table->string('SKILL', 255)->nullable();
            $table->integer('IDJABATAN')->nullable();
            $table->string('LOKASIGAJI', 255)->nullable();
            $table->date('EXPSIM')->nullable();
            $table->string('SKBN')->nullable();
            $table->string('PENILAI_3', 255)->nullable();
            $table->string('TOKEN_FCM', 255)->nullable();
            $table->date('EXPSIO')->nullable();
            $table->string('PENILAI_1', 255)->nullable();
            $table->string('PENILAI_2', 255)->nullable();
            $table->string('NOKTA', 100)->nullable();
            $table->date('MASABERLAKUKTA')->nullable();
            $table->string('LOKASI', 255)->nullable();

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
