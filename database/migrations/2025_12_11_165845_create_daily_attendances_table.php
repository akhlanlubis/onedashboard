<?php

use App\Models\User;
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
        Schema::create('daily_attendances', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 20);
            $table->string('nama', 200)->nullable();
            $table->date('tanggal');

            $table->string('statuskerja', 200)->nullable();
            $table->decimal('jumlah', 18, 2)->nullable();

            $table->longText('keterangan')->nullable();

            $table->string('lokasi', 200)->nullable();
            $table->string('operat', 200)->nullable();
            $table->string('beritaacara', 20)->default('n');
            $table->string('nopolisi', 255)->nullable();

            $table->time('jammasuk')->nullable();
            $table->string('alamatmasuk', 255)->nullable();
            $table->time('jampulang')->nullable();
            $table->string('alamatpulang', 255)->nullable();

            $table->decimal('pemotongan', 18, 2)->default(0);
            $table->integer('keterlambatan')->default(0);

            $table->string('fotomasuk', 255)->nullable();
            $table->string('latmasuk', 255)->nullable();
            $table->string('longmasuk', 255)->nullable();

            $table->string('fotopulang', 255)->nullable();
            $table->string('latpulang', 255)->nullable();
            $table->string('longpulang', 255)->nullable();

            $table->string('lokasipulang', 255)->nullable();

            $table->integer('acc')->default(1);
            $table->integer('statusbebaspotongan')->default(0);
            $table->string('ketbebaspotongan', 255)->nullable();

            $table->integer('lembur')->default(0);
            $table->integer('dinasluar')->default(0);
            $table->integer('statusabsen')->default(0);

            $table->string('siftkerja', 255)->nullable();

            $table->longText('fotobukti')->nullable();

            $table->string('namalokasi', 255)->nullable();
            $table->string('deviceinfo', 255)->nullable();
            $table->string('jarak', 20)->nullable();
            $table->string('golongan', 255)->nullable();
            $table->string('jabatan', 255)->nullable();
            $table->string('akunlkpm', 255)->nullable();

            $table->date('tanggalpulang')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_attendances');
    }
};
