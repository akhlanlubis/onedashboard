<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ViolationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $violations = [
            [
                'violation' => 'Tidak mematuhi aturan, arahan, atau perintah pengusaha serta tidak bekerja sesuai metode atau prosedur kerja.',
                'type' => 'SP1'
            ],

            [
                'violation' => 'Tidak melaksanakan ketentuan K3L (Ketentuan, Keselamatan & Kesehatan Kerja dan Lingkungan) sehingga menikbulkan kecelakaan baik terhadap pekerja maupun orang lain',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak menanggung segala sanksi dan denda atas pelanggaran yang dilakukan, baik terhadap ketentuan dan tata tertib kerja yang telah ditetapkan Pengusaha.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Pekerja tidak memakai tanda pengenal yang telah diberikan oleh perusahaan pada saat memasuki pintu gerbang perusahaan dan selama berada di dalam wilayah/lingkungan Perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'MMenyalahgunakan KTP seperti menempel, mencoret-coret, meminjamkan dan atau menggunakan KTP pekerja lain.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Pada saat masuk kerja dan pulang kerja pekerja tidak mencatatkan kartu absensi kehadirannya pada mesin absensi yang telah disediakan oleh Perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Keluar area perusahaan pada jam kerja tanpa Surat Izin Keluar.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak melaporkan kepada bagian personalia segala perubahan status diri Pekerja (bujangan, kawin atau cerai) atau susunan keluarga, juga perubahan alamat tempat tinggal selambat-lambatnya 1 (Satu) bulan setelah perubahan tersebut terjadi dan dilengkapi dengan surat-surat keterangan resmi yang diperlukan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak bersedia dimutasikan ke seluruh lokasi kerja Pengusaha dalam upaya memaksimalkan kinerja.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Berpakaian seragam yang tidak rapi dan sopan, serta bersikap dan bertingkah laku yang tidak sopan terhadap masyarakat dan sesama pekerja. Seperti memakai baju kaos, cela pendek dan sendal saat bekerja.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak memakai sepatu ke dalam lokasi pabrik atau menggunakan sandal atau sepatu sandal.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak berada dilokasi kerja serta meninggalkan lokasi kerja untuk mengurus urusan pribadi atau kelompok sebelum jam pulang kerja yang ditentukan, demikian pula pada saat waktu istirahat',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak meminta izin tertulis atasan/pimpinan bila keluar lingkungan perusahaan pada waktu jam kerja.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak Masuk kerja pada saat pelaksaaan proses pengerjaan baik didalam maupun diluar jam kerja.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak Membersihkan dan merapikan tempat kerja masing-masing sebelum jam kerja selesai, mencoret/mengotori dinding, mesin dan instalasi lainnya  yang diterpakan diperusahaan. Atau membuang sampah sembarangan dan tidak membersihkan area kerja masing masing.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak Melakukan semua tugas yang diperintahkan oleh atasan/pimpinan, yang berhubungan dengan pekerjaanya.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak saling menghargai dan menghormati sesama pekerja.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak memberikan keterangan yang sebenarnya yang berhubungan dengan perusahaan baik mengenai diri sendiri maupun pekerjaanya kepada Perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak memelihara dan menjaga alat/barang milik perusahaan termasuk alat-alat keselamatan yang dipercayakan kepada pekerja dan atau yang digunakan oleh Pekerja yang bersangkutan dan tidak melaporkan kepada pimpinan bila terjadi kerusakan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Menimbulkan hal-hal yang dapat membahayakan mengganggu kesehatan Pekerja itu sendiri, orang lain dan lingkungan. Seperti merokok diarea kerja dan selama jam kerja.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak menjaga keselamatan dirinya dan pekerja lainnya serta tidak memakai alat-alat keselamatan dan kesehatan kerja yang telah disediakan Perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak melaporkan segala tindakan yang melanggar ketentuan perusahaan atau PKB yang dapat mengganggu keamanan, ketertiban serta membahayakan keselamatan Perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak mengikuti dan melaksanakan pelatihan/seminar yang diinstruksikan atasan sesuai bidang pekerjaanya atau pelatihan/seminar lain yang berhubungan dengan peningkatan etos, kerja, K3L dan atau pelatihan/seminar bersifat khusus yang dibutuhkan perusahaan serta membuat laporan jika mengikuti training diluar Perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak menjaga ketertiban dan kelancaran absensi serta berada/menunggu di areal mesin absensi sebelum waktunya tiba pada saat jam absensi pulang.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak menjaga dan memelihara kebersihan mess dan mengguanakan alat pemanas celup dan pemanas lainnya, atau mengubah instalasi listrik tanpa sepengetahuan atasan yang bertanggung jawab mengawasi mess.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Menggunakan perlengkapan K3L tidak sesuai lokasi yang ditentukan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak mendeklarasikan data penting yang diwajibkan perusahaan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak membuat laporan setelah mengikuti pendidikan atau pelatihan.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak membagikan hasil pelatihan kepada pekerja lain.',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak melakukan serah terima pekerjaan dan inventaris perusahaan saat meninggalkan tugas karena berhenti, cuti, izin, dimutasikan, dirotasikan ke bagian atau ke lokasi',
                'type' => 'SP1'
            ],
            [
                'violation' => 'Tidak bersedia bekerja di luar waktu kerja bila dibutuhkan oleh perusahaan; terutama dalam keadaan force-majeur.',
                'type' => 'SP2'
            ],
            [
                'violation' => 'Tidak melakukan sikap tanggap darurat apabila melihat peristiwa kecelakaan, kebakaran dan bencana alam yang terjadi di lingkungan Perusahaan.',
                'type' => 'SP2'
            ],
            [
                'violation' => 'Dalam masa 6 (enam) bulan berjalan, apabila pekerja yang sudah mendapat SP-1, masih melanggar pasal kewajiban.',
                'type' => 'SP2'
            ],
            [
                'violation' => 'Tidak menjaga/memelihara ketertiban, keamanan dan kenyamanan mess serta tidak menyewakan/meminjamkan mess kepada orang lain.',
                'type' => 'SP3'
            ],
            [
                'violation' => 'Dalam masa 6 (enam) bulan berjalan, apabila Pekerja yang sudah melanggar SP-2, masih melanggar pasal kewajiban.',
                'type' => 'SP3'
            ],
        ];
        DB::table('violations_tabel')->insert($violations);
    }
}
