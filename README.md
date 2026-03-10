Bisa di akses di hp lain :
    1. php artisan serve --host=0.0.0.0 --port=8000
    2. akses di hp nya pakai ipv4

- Buat WLA di spreadset tarok di file sharing = done
- Cek flutter 

Pengiriman Email Otomatis Ketika di Approved atau Decline :
    1. Buat akun sandi di https://myaccount.google.com/apppasswords
    2. atur di .env :
        code :

                MAIL_MAILER=smtp
                MAIL_SCHEME=null
                MAIL_HOST=smtp.gmail.com
                MAIL_PORT=587
                MAIL_USERNAME=riwanda1910@gmail.com
                MAIL_PASSWORD=iulhvvxnghhqqwll
                MAIL_FROM_ADDRESS="riwanda1910@gmail.com"
                MAIL_FROM_NAME="HRD PT. Farika Riau Perkasa"

    3. Buat method untuk pengirimannya 
    
        artisan : 
        
            php artisan make:mail ApplicantAcceptedMail

    4. Panggil di controller :

        code :

            public function decline (EmployeeApplicant $employee_applicant) {
                $employee_applicant->update([
                    'status' => 'rejected'
                ]);

                \Illuminate\Support\Facades\Mail::to($employee_applicant->email)->send(new \App\Mail\ApplicantAcceptedMail($employee_applicant));

                return redirect()->back()->with('success', 'Pelamar telah ditandai sebagai Tidak Lolos Verifikasi Berkas.');
            }

Instalasi One Dashboard :
    
    1. composer install
    2. php artisan key:generate
    3. php artisan jwt:secret

Hanya content saja yang reload pada ajax dan laravel :

    1. master.blade.php

        code :

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                <script>
                    $(document).ready(function() {
                        // ✅ Setup agar Laravel tahu request ini AJAX
                        $.ajaxSetup({
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        // ✅ Klik menu AJAX
                        $(document).on('click', '.ajax-link', function(e) {
                            e.preventDefault();
                            let url = $(this).attr('href');

                            // 🔹 Hapus class active dari semua link di sidebar
                            $('.ajax-link').removeClass('active');
                            $('.pe-slide').removeClass('menu-open');

                            // 🔹 Tambahkan class active ke link yang diklik
                            $(this).addClass('active');
                            $(this).closest('.pe-slide').addClass('menu-open'); // kalau punya parent

                            // 🔹 Muat hanya konten utama via AJAX
                            $.ajax({
                                url: url,
                                type: 'GET',
                                success: function(data) {
                                    $('#content').html(data); // Ganti isi konten
                                    history.pushState(null, '', url); // Ubah URL tanpa reload
                                },
                                error: function(xhr) {
                                    console.error(xhr.responseText);
                                    alert('Gagal memuat konten.');
                                }
                            });
                        });

                        // ✅ Saat halaman di-refresh, tandai menu sesuai URL aktif
                        function setActiveMenu() {
                            let currentUrl = window.location.pathname;
                            $('.ajax-link').each(function() {
                                let linkUrl = $(this).attr('href');
                                if (linkUrl === currentUrl) {
                                    $('.ajax-link').removeClass('active');
                                    $(this).addClass('active');
                                    $(this).closest('.pe-slide').addClass('menu-open'); // buka parent kalau ada
                                }
                            });
                        }

                        // Jalankan saat pertama kali
                        setActiveMenu();

                        // ✅ Tangani navigasi browser (Back/Forward)
                        window.onpopstate = function() {
                            $.ajax({
                                url: window.location.href,
                                type: 'GET',
                                success: function(data) {
                                    $('#content').html(data);
                                    setActiveMenu(); // update menu active
                                }
                            });
                        };
                    });
                </script>

    2. Di menu tambahkan class ajax-link

        code :

                <li class="pe-slide pe-has-sub">
                    <a href="{{ route('section.index') }}" class="pe-nav-link {{ Request::routeIs('section.index') ? 'active' : '' }} ajax-link">
                        <i class="bi bi-building-fill pe-nav-icon"></i>
                        <span class="pe-nav-content">Section</span>
                    </a>
                </li>

    3. Di controller

        code :

                public function index(Request $request)
                {
                    LogHelper::add('Index Button', 'Menampilkan data position');

                    if ($request->ajax()) {
                        return view('dashboard.position.partials.data', [
                            'positions' => Position::latest()->get()
                        ]);
                    }

                    return view('dashboard.position.index', [
                        'positions' => Position::latest()->get()
                    ]);
                }

Fetch data from API eksternal :

    code :

            $url = 'http://113.212.117.252:8081/farikamobile/didi/jobapi.php?modul=getPenilaianOneDashboard';
            // $url = 'http://10.10.1.203:8081/farikamobile/didi/jobapi.php?modul=getPenilaianOneDashboard';

            try {
                $response = Http::retry(3, 5000)->timeout(120)->get($url);

                ini_set('memory_limit', '-1'); // bebaskan limit memori
                set_time_limit(0);

                // Cek apakah berhasil
                if ($response->successful()) {
                    // Ambil data JSON
                    $data = $response->json();

                    // Ambil array data karyawan
                    $employees = collect($data['data']);

                    // Hitung rata-rata tiap orang
                    $employees = $employees->map(function ($item) {
                        $p1 = floatval($item['P1'] ?? 0);
                        $p2 = floatval($item['P2'] ?? 0);
                        $p3 = floatval($item['P3'] ?? 0);
                        $absensi = floatval($item['ABSENSI'] ?? 0);

                        // Hitung rata-rata berbobot
                        $weightedAvg = ($p1 * 0.3) + ($p2 * 0.3) + ($p3 * 0.3) + ($absensi * 0.1);

                        $item['rata_rata'] = round($weightedAvg, 2);
                        
                        return $item;
                    });

                    // Urutkan dari rata-rata tertinggi dan ambil 4 teratas
                    $top4 = $employees->sortByDesc('rata_rata')->take(4)->values();

                    // Return sebagai JSON
                    // return response()->json([
                    //     'status' => 'success',
                    //     'top4' => $top4
                    // ]);

                    return view('dashboard.index', [
                        'top4' => $top4,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Failed to fetch data from API',
                        'code' => $response->status()
                    ], $response->status());
                }
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ], 500);
            }

Master Data :

    1. Company = Daftar Perusahaan
    2. Division = Daftar Divisi
    3. Department = Daftar Departemen
    4. Section = Daftar Seksi
    5. Position = Daftar Posisi

Modul HRD : 
    
    1. 

Noted : 

    1. Backup Database dari Docker 
            code :
                docker exec CONTAINER /usr/bin/mysqldump -u root --password=root DATABASE > backup.sql

    2. Import Data :
            code :  
                    docker exec -i laravel_db mysql -u root -proot testing < hrdfrp.sql

            Kalau di windows :
            
                    Get-Content .\spndb_farika_gps.sql | docker exec -i mysql_container mysql -u root -prootpassword spndb_farika_gps

    3. Cara akses docker mysql di laptop tapi masih satu jaringan :
            code .env :

                    DB_CONNECTION=mysql
                    DB_HOST=10.10.1.166
                    DB_PORT=3307
                    DB_DATABASE=test
                    DB_USERNAME=root
                    DB_PASSWORD=root

            Code cek di terminal :

                    - Masuk dulu ke bash container docker
                    - code :
                            mysql -h 10.10.1.166 -P 3307 -u root -p


    4. Cara cek ip in linux :

            - ip addr show
            - hostname -I
        

Yang wajib di pastikan sebelum present :

    - Employee & Employee Management ambil dari model yang sama
    - Menu Employee bisa CRUD, pastikan lagi
    - Penilaian bisa lihat detail dan export = done

Catatan : 
    - Tampilkan seluruh data karyawan dan bisa di preview
    - Buat gauge chart di dashboard
    - form pengajuan karyawan
    - penilaian
    - Optimalisasi master data
    - diagram batang di hapus

Noted :

    1. Rentang indikator nilai : 
    
        - hijau = 90 - 100
        - kuning = 80 - 89
        - biru = 70 - 79
        - merah = 60 - 69
        - merah tua < 60

    2. Proposional Nilai

| Warna     | Rentang | Proporsi (dari 1) |
| --------- | ------- | ----------------- |
| Merah tua | 0–59    | 0.59              |
| Merah     | 60–69   | 0.69              |
| Biru      | 70–79   | 0.79              |
| Kuning    | 80–89   | 0.89              |
| Hijau     | 90–100  | 1.00              |


Noted :
    1. Form Calon Rekruter 

        - kk
        - cv
        - surat lamarna
        - ktp
        - foto
        - ijazah
        - ttanskiprnilai
        - surat pengalman kreja - opsional *

        - nama di form compro


Ketika calon rekrutmen pertama kali melakukan pendaftaran di lowongan yang tersedia, berkas yang diberikan adalah :

	1. KTP	
	2. SIM (opsional)
	3. Pas Photo (4x6)
	4. Surat Lamaran
	5. Daftar Riwayat Hidup
	6. Ijazah Terakhir
	7. Transkrip Nilai
	8. Fotocopy KK
	9. NPWP
	10. SKCK
	11. Surat Sehat (Optional)
	12. Surat Bebas Narkoba (Optional)
	13. Surat Keterangan Vaksin (Optional)
	14. Pengalaman Kerja
	15. Sertifikat Keahlian
	16. Surat Rekomendasi


- loader di compro ganti dengan icon farika = done
- Ketika register user dapat nik random = done
- Tapi ketika udah di approved oleh direktur atau kadiv hr, di update nik nya dan di buat dengan nik yang blm prnah ada di database, dn statusnya di buat jdi 1
- di profile bisa melengkapi berkas sendiri oleh setiap user
- test dan wawancara udah tampil cantik = done
- employee management bisa crud
- di dsahboard user ada read more utk liat lowongan ygg lebih lenkgapa, dn pas udh slesi isi berkas di arahkan keDASHBOARDNYA LGI = done

Kalau user yang login role nya adalah kadept% (cth kadept it) maka dia bisa liat data pengajuan yang jabatan pengaju nya adalah kasi%(cth kasi it)

kalau ada 3 user yangg lolos, pihak hr bsa pilih salah satu atas permintaan kadiv utk di ajukan ke direktur


dari dirut abis acc, balikkan lgli ke hr, input 

bapak approve ga usah terkirim email, dan ga prlu di buat nik, di balikin lagi ke hrd, 
di hrd ada send emai utk ttd kontrak

berubah lagi, penawaran test dan kontrak sebeleum ke kamin

kalau nadya yang wawancara di periksa desri
kalau desri yang waancara ga ada di periksa


- Kasi hanya menampilkan penilaian berjenjang kebawah
- Start month dan end month = done
- persen di hapus aja = done
- read more di hapusp aja kalu datanya cma satu = done
- Nama Pemohon di hidden = done
- tanggal di terima atua di approved di buat
- kalau kadiv nolak lansgung balik ke kasi
- tampilan di buah
- lihat detail lamaran arahkan ke login = done
 

Rabu, 12 November 2025 21:00 :

    - diagram tentang rentang nilai = done
    - abcde = done
    - nomor -> # = done
    - pengajuan pakai wla = done
    - pakai span utk status = done
    - session habis lansung muncul form login = done
    - nama, jabatan, jam, status, catata, dan di buat di ke samping. Jika belum approved warnanya abu abu, pas udah approved baru warna lain = done
    - user untuk test bisa di buat di one dahsbaord
    - employee create

Senin, 17 November 2025 :
    1. Show detail pengajuan
    2. alur test, hrus test dlu bru wawancara
    3. employee management
    4. Gaji ga perlu di tampilkan di halaman career
    5. Pengalaman kerja dan organisasi boleh kosong
    6. Form pengisian penilaian

Noted :
    1. Pengajuan rekrutmen dan daftar pengajuan di jadikan satu
    2. Test dlu baru inteview = done
    3. Update users
    4. Buat user name utk lakukan tes dan tersambung ke CI
    5. Menu di foreach

pengiriman notifikasi email masih errro tdi


Nma kamin di hapus dari penilaian


- Tanggal Tes
- Tempat Tes

QUERY TEST :

    QUERY :

        1. 
            SELECT 
                cbt_tes_user.*,
                cbt_user_grup.grup_nama, 
                cbt_tes.*, 
                cbt_user.*, 
                SUM(cbt_tes_soal.tessoal_nilai) AS nilai 
            FROM cbt_tes_user
            JOIN cbt_user 
                ON cbt_tes_user.tesuser_user_id = cbt_user.user_id
            JOIN cbt_user_grup 
                ON cbt_user.user_grup_id = cbt_user_grup.grup_id
            JOIN cbt_tes 
                ON cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id
            JOIN cbt_tes_soal 
                ON cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id
            WHERE DATE(cbt_tes_user.tesuser_creation_time) = CURDATE() - INTERVAL 1 DAY
            GROUP BY cbt_tes_user.tesuser_id

        2. 
            SELECT 
                cbt_tes_user.*,
                cbt_user_grup.grup_nama, 
                cbt_tes.*, 
                cbt_user.*, 
                SUM(cbt_tes_soal.tessoal_nilai) AS nilai 
            FROM cbt_tes_user
            JOIN cbt_user 
                ON cbt_tes_user.tesuser_user_id = cbt_user.user_id
            JOIN cbt_user_grup 
                ON cbt_user.user_grup_id = cbt_user_grup.grup_id
            JOIN cbt_tes 
                ON cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id
            JOIN cbt_tes_soal 
                ON cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id
            WHERE DATE(cbt_tes_user.tesuser_creation_time) = (
                SELECT DATE(tesuser_creation_time)
                FROM cbt_tes_user
                ORDER BY tesuser_creation_time DESC
                LIMIT 1
            )
            GROUP BY cbt_tes_user.tesuser_id

Revisi penilaian :
    1. Penilaian Staff
    2. Penilaian Tugas
        - Yang bisa mapping tugas adalah atasan tertinggi atau HR
        - File wla yang di upload oleh atasan tersebut di pecah oleh system dan di sebarkan ke setiap staff,
        - setiap staff atau atasan akan submit data tugas yang diberikan oleh system untuk di nilai oleh satu tingkat di atasnya
        - di bagian atasan tertinggi dari suatu divisi (kadiv akan mendapatkan report sesuai dengan task yang disubmit oleh staff)


Noted :
    1. Penilaian baru sampai show 

Query Grup : SELECT * FROM cbt_user_grup WHERE grup_nama = 'SUPIR' OR grup_nama = 'KEPALA' OR grup_nama = 'UMUM'

Problem upload WLA :
    1. Ketika selesai melakukan pengumpulan tugas, itu di redirect ke http://localhost:8002/dashboard/wla_tasks/5. Untuk sementara di arahkan else nya ke bagian yang sama dengan berkas yang di upload
    2. Penilaian ketepatan waktu, itu di diskusikan dengan bu runa
    3. Lihat lagi if else utk pic dan penilainya
    4. Recruitment wajib bisa terintegrasi dengan hasil interview dan wawancara
    5. Kalau present jangan ada nama kamin = done
    6. Responsif di penilaian di HP

========================================================================================================================================================================================================================
IP Database :
    1. root
        host : 10.10.1.202
        port : 3308
        user : root
        password : rootpassword

    2. under root
        host : 10.10.1.202
        port : 3308
        user : api_user
        password : api_user_123


Problem :
    1. Route untuk permintaan karyawan tolong di perbaiki



FRP - 4474

Cross-site request forgery (CSRF)


========================================================================================================================================================================================================================

# Leave Request


========================================================================================================================================================================================================================

# Applicant Tracking
    1. http://localhost:8002/lihat_hasil_wawancara/456 masih error
    2. Di dashboard masih 3 yang tampil bawahannya, padahal kalau banyak harusnya tampil semua
    3. Ketika jam pulang muncul pop up bahwa dia harus menghentingkna peekrjaan nya

========================================================================================================================================================================================================================
# Menggunakan API

        $url = 'http://113.212.117.252:8081/farikamobile/didi/jobapi.php?modul=getPenilaianOneDashboard';

        try {
            $response = Http::get($url);

            // Cek apakah berhasil
            if ($response->successful()) {
                // Ambil data JSON
                $data = $response->json();

                // Tampilkan data (bisa di-return langsung atau kirim ke view)
                // return response()->json([
                //     'status' => 'success',
                //     'data' => $data['data'][0]
                // ]);

                return view('dashboard.hrd.attendance.index', [
                    'attendances' => $data['data']
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to fetch data from API',
                    'code' => $response->status()
                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }

========================================================================================================================================================================================================================

Laravel Command :
    1. php artisan make:command GenerateDailyTasks
    2. code GenerateDailyTasks :

            <?php

                namespace App\Console\Commands;

                use Carbon\Carbon;
                use App\Models\WlaTask;
                use App\Models\WlaTaskTemplate;
                use Illuminate\Console\Command;

                class GenerateDailyTasks extends Command
                {
                    /**
                    * The name and signature of the console command.
                    *
                    * @var string
                    */
                    protected $signature = 'app:generate-daily-tasks {date?}';


                    /**
                    * The console command description.
                    *
                    * @var string
                    */
                    protected $description = 'Generate daily tasks from templates';

                    /**
                    * Execute the console command.
                    */
                    public function handle()
                    {
                        $date = $this->argument('date') ?? Carbon::today()->toDateString();

                        $templates = WlaTaskTemplate::all();
                        $createdCount = 0;

                        foreach ($templates as $template) {
                            // Cek apakah task untuk tanggal itu sudah ada
                            $exists = WlaTask::where('template_id', $template->id)
                                ->where('tanggal_mulai', $date)
                                ->exists();

                            if (!$exists) {
                                WlaTask::create([
                                    'template_id' => $template->id,
                                    'wla_file_id' => $template->wla_file_id,
                                    'uraian_tugas' => $template->uraian_tugas,
                                    'jenis' => $template->jenis,
                                    'pic_user_id' => $template->pic_user_id,
                                    'tanggal_mulai' => $date,
                                    'target' => $template->default_target,
                                    'kpi' => $template->default_kpi,
                                    'benchmark' => $template->benchmark,
                                    'description' => $template->description,
                                    'status' => 'todo',
                                ]);
                                $createdCount++;
                            }
                        }

                        $this->info("Generated $createdCount tasks for date $date");
                    }
                }

    3. Daftarkan di routes/console.php

            code :

                 Schedule::command('app:generate-daily-tasks')->everyMinute()->withoutOverlapping()->sendOutputTo(storage_path('logs/daily-tasks.log'));

    4. Menjalankan nya adalah 
        - php artisan schedule:run
        - php artisan schedule:list

Password mysql : ReadyMixBetton2025

noted :
    Di dashboard belum looping bawahan satu tingkat
    master WLA juga lagi double utk testing sekarang


# Agar kembali ke tab yang bersangkutan

    code :

        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link {{ request('tab') != 'tab2' ? 'active' : '' }}" 
                data-bs-toggle="tab" href="#tab1">Tab 1</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') == 'tab2' ? 'active' : '' }}" 
                data-bs-toggle="tab" href="#tab2">Tab 2</a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade {{ request('tab') != 'tab2' ? 'show active' : '' }}" id="tab1">
                ...
            </div>

            <div class="tab-pane fade {{ request('tab') == 'tab2' ? 'show active' : '' }}" id="tab2">
                ...
            </div>
        </div>


        return redirect()->route('halaman.index', [
            'tab' => $request->tab
        ]);

========================================================================================================================================================================================================================

# Embed CCTV
    1. Testing di VLC
        - Media
        - Open Media Stream
            paste = rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/{channel}{stream}
                    - contoh : rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1602
                    - 01 = Main Stream (resolusi lebih tinggi)
                    - 02 = Sub Stream (resolusi lebih tinggi)

    2. install ffmpeg di windwos atau linux dan masukkan ke environment variable agar bisa di akses global
    3. Jalan di terminal, masuk ke public/hls:

        paste : ffmpeg -rtsp_transport tcp -fflags nobuffer -flags low_delay -analyzeduration 0 -probesize 32 -i "rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1602" -c:v libx264 -preset ultrafast -tune zerolatency -g 25 -sc_threshold 0 -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments+append_list+omit_endlist live.m3u8

    4. Buat route di web.php
    5. Buat view :
        code :

            <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>

            <video id="cctv" autoplay muted controls style="width:600px"></video>

            <script>
                const video = document.getElementById('cctv');

                if (Hls.isSupported()) {
                    const hls = new Hls({
                        liveSyncDuration: 1,
                        lowLatencyMode: true
                    });
                    hls.loadSource('/hls/live.m3u8');
                    hls.attachMedia(video);
                }
            </script>

        noted : 
            1. Untuk kubang yang hidup :
                - 1602 
                - 802
                - 902
                - 1002 

            2. Dokumentasi :    
                https://docs.google.com/document/d/15bI85RZzaOnGqBbeEmm60-iV06jmn5tkhtI9noDsKZY/edit?usp=sharing

        perintah :

            1. ffmpeg -rtsp_transport tcp -fflags nobuffer -flags low_delay -analyzeduration 0 -probesize 32 -i "rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1602" -c:v libx264 -preset ultrafast -tune zerolatency -g 25 -sc_threshold 0 -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments+append_list+omit_endlist live.m3u8
            2. ffmpeg -rtsp_transport tcp -fflags nobuffer -flags low_delay -analyzeduration 0 -probesize 32 -i "rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/802" -c:v libx264 -preset ultrafast -tune zerolatency -g 25 -sc_threshold 0 -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments+append_list+omit_endlist live2.m3u8
            3. ffmpeg -rtsp_transport tcp -fflags nobuffer -flags low_delay -analyzeduration 0 -probesize 32 -i "rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/902" -c:v libx264 -preset ultrafast -tune zerolatency -g 25 -sc_threshold 0 -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments+append_list+omit_endlist live3.m3u8
            4. ffmpeg -rtsp_transport tcp -fflags nobuffer -flags low_delay -analyzeduration 0 -probesize 32 -i "rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1002" -c:v libx264 -preset ultrafast -tune zerolatency -g 25 -sc_threshold 0 -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments+append_list+omit_endlist live4.m3u8
========================================================================================================================================================================================================================
Noted :
    1. Button pervious dan next ga jalan di dashboard attendance = done
    2. Bisa login dengan email atau frp = done
    3. Di http://localhost:8002/dashboard/leave?tab=cuti&location=KANTOR masih error, 
        location :
            1. D:\didiriwanda\All_Apps\Web\PT. Farika Riau Perkasa\one_dashboard\resources\views\dashboard\hrd\leave_permissions\index.blade.php
            2. D:\didiriwanda\All_Apps\Web\PT. Farika Riau Perkasa\one_dashboard\app\Http\Controllers\DashboardController.php method indexLeaveList
            3. D:\didiriwanda\All_Apps\Web\PT. Farika Riau Perkasa\one_dashboard\resources\views\dashboard\hrd\leave_permissions\leave\index.blade.php

Udah naik ke server di marketing, tpi blm bisa generate pesan, Cstomer udh bsia checkbout, tpi blm bisa smpai admin, tpi 

- embed cctv hkvision di dashboad
- aproved dan rejected leave reqeusts msh berantakan frontend nya, tapi backendnya udah selsai

Ekin :
    1. Bisain dia full payroll, 
    2. Bisa merge dari dia


WLA ini bukan ke nama, tapi ke jabatan
bawahan lansungn satu tingkat di cek lagi yaa, krna blm tampil semua soalnya di chart di dashbaord
wla lapangan tetap bias isi qty dia, selain bsai kumpulin tugadss
peniali utk wla hanay p1, p2 (lekat ke jabatan sampai resign)
jika ada tugas tambahan baru merujuk ke user bukan jabatan, dan ini penilai nya baru ada 3 (p1, p2, p3)
http://localhost:8002/dashboard/wla belum tampil hasil dari wal yang di upload = done
lihat tugas dari adshbaord juga belum bisa, harusnay samakan dengan di see all = done
atasan bisa rejected dan dapat pengurangan pooint = done
leave paperless, bisa upload surat cuti dan approval atasan
http://localhost:8002/dashboard/task_assessment/8/show = cek di atasan ketika nilai, masih ada tampianl yang kurang rapi
siapa yang mengerjakan dari nilai yang diberikan belum ada = done

noted :
    1. Di file Wla yang di kasih itu ga ada start date, jadi ga bisa nentukan gimana nilai A itu, kalau ada bisa di tentukan misal jika mulai dari jam 8, 40 menit kemudian sesuai target dapat nilai A.
    2. 



Di dashboard belum looping bawahan satu tingkat = done
    master WLA juga lagi double utk testing sekarang


    update karyawan di sisi employee manatemetn blm bisa yaa, bsk di kerjain setelah cctv tampil
    pendelegasi tugas blm dibuatin
    wla itu tiap jabatan satu wla, tapi ada case juga kek nya yang di cek perjabatan dan nama

- indicator udah di nonaktifkan tapi msh tetap muncul di indicator penilaian
- di detail penilaian p2 dan p3 mash error, cek lagi. Di dashboard
- Seteah button submit perubahan role, itu back ke halaman sebleumny harusnya
- ada button alll ccttv = done
- indicator perjabatan, pemberian penialain itu di buat kek buku aja atau memanjang kebawah, bukan next next lagi
- wla templates itu per jabatan dan nama
- untuk lapangan mereka kasih isi sendiri qty, durasi, foto sbm dan sesudah,


noted :

    Rabu, 24 Desember 2025 :
	1. Perminggu nilai P2 di rekap (Di halaman performance management bisa di pilih rentang nilai P2 yg mau di tmpilkan)
	2. Bilang ke ibuk apakah udah di ksih indikatornya
	3. Buku log, mobil log jalan di android
	4. Utk pekerjaan yg mengandung durasi menit, jam, detik (cth 40 menit) itu di buat semacam stopwatch aja
	5. Clone detail karyawan dari Ekin kemarin = done
	6. Di index employee management bisa filter by lokasi juga = done
	7. Mobile apps farika di buat agar di arahkan ke web
	8. Attendance di buat bisa filter lokasi, dan itu discuss sekalian dengan ce melna
	9. Orang bisa tambah kerjaan nya sendiri, durasi versi mereka, qty, dsb nya
	10. wla itu tampilkan pernama, jabatan, dan lokasi, spesifik per nama = uda di tambah field nya di situ, tinggal di tampilkan aja lagi yaa baik di dashboard maupun di see all
	11. Tugas dah muncl di ashboard itu di filter lagi, utk yang jenis nya adalah H maka tiap hari berubah, yang agak tricky adalah mingguan dan bulanan
	12. Ketka staf input tugas, bisa jgu dia input keterangan
    13. Ketika buka tugas lain malah stopwatch nya ngelanjti yang tugas yg lain
    14. Cek role di sidebar nanti yaa

    
Urutan Seeder :
    1. DatabaseSeeder = done
    2. RoleSeeder = done
    3. UserSeeder = done
    4. EmployeeExcelSeeder = done
    5. IndicatorSeeder
    6. DivisionIndicatorSeeder
    7. MsAttendanceLocationSeeder


========================================================================================================================================================================================================================
    1. Connect ke DB server

        mysql -u root -p -h 10.10.1.146 -P3310 atau mysql -u root -p -P3310

KPI yang belum :
TM, MEKANIK, BAN, 


Upload WLA terahir di : Admin BP (Nur Isma), Admin BP (Dumai)

1. waktunay harus berjaln terus kalau di refresh atau kluar web atau ganti akun
2. kalau udah stop stopwatch nya bakla ilang
3. Kalau kluar dari web atau pindah ke url lain jdi stop dia = done

========================================================================================================================================================================================================================

Noted :
    1. Setiap kepala bisa lihat wla dan penilaian di bawahnya, tapi ga bisa liat yang setingkat dan di atasnya, dan setiap HRD bisa liat semua wla yang udah di kerjain perhari itu
    2. Redesign penilaian
    3. Bisa hapus wla yang di input oleh orang itu sendiri perhari itu 
    4. cek lagi stopwatch nya, ketika di pause dia ga berhenti, tapi lanjut terus = done
    5. Ketika login, cek nik nya = done




    - BISA UPDATE KETIKA REJECTED
- ATASAN BISA LIAT TANGGAL PENGERJAAN
- KETIKA SEDANG PENGERJAAN MUNCUL STATUS NYA BAHWA LAGI RUNNING


Ketika di start stopwatchnya harusnya button kirimnya disable dlu, pas udh stop baru enabled

========================================================================================================================================================================================================================

# Voting

    CREATE TABLE voting_categories (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        nik JSON NOT NULL,
        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


    CREATE TABLE votes (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

        user_id BIGINT UNSIGNED NOT NULL,
        employee_id BIGINT UNSIGNED NOT NULL,
        voting_category_id BIGINT UNSIGNED NOT NULL,

        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL,

        CONSTRAINT fk_votes_user
            FOREIGN KEY (user_id)
            REFERENCES users(id)
            ON DELETE CASCADE,

        CONSTRAINT fk_votes_employee
            FOREIGN KEY (employee_id)
            REFERENCES employees(id)
            ON DELETE CASCADE,

        CONSTRAINT fk_votes_voting_category
            FOREIGN KEY (voting_category_id)
            REFERENCES voting_categories(id)
            ON DELETE CASCADE,

        UNIQUE KEY unique_user_category (user_id, voting_category_id)
    ) ENGINE=InnoDB;

========================================================================================================================================================================================================================

# Firebird Laravel

    1. composer require danidoble/laravel-firebird
    2. config/database.php

        code :

            // HRDFRP
            'mysql_xampp' => [
                'driver' => 'mysql',
                'host' => env('DB2_HOST', '127.0.0.1'),
                'port' => env('DB2_PORT', '3307'),
                'database' => env('DB2_DATABASE', 'db_xampp'),
                'username' => env('DB2_USERNAME', 'root'),
                'password' => env('DB2_PASSWORD', ''),
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
            ],

            // Firebird
            'firebird' => [
                'driver'   => 'firebird',
                'host'     => env('DB3_HOST', 'localhost'),
                'port'     => env('DB3_PORT', '3050'),
                'database' => env('DB3_DATABASE', 'D:/didiriwanda/database/FARIKA2020.TCS'),
                'username' => env('DB3_USERNAME', 'SYSDBA'),
                'password' => env('DB3_PASSWORD', 'mixer_center'),
                'charset'  => env('DB3_CHARSET', 'UTF8'),
                'role'     => null,
                'legacy_limit_and_offset' => true, // for Firebird 3.0 and above set to false
            ],

    3. .env

        code :

            DB2_HOST=127.0.0.1
            DB2_PORT=3307
            DB2_DATABASE=hrd
            DB2_USERNAME=root
            DB2_PASSWORD=

            DB3_HOST=127.0.0.1
            DB3_PORT=3050
            DB3_DATABASE=D:/didiriwanda/database/FARIKA2020.TCS
            DB3_USERNAME=SYSDBA
            DB3_PASSWORD=mixer_center

========================================================================================================================================================================================================================

Jenis :
    1. Hari
    2. Mingguan => Hari + Jam
    3. Bulanan => Tanggal + Jam


Noted : Pengecekan wajib isi tugas dari durasi aja dlu, baru wla task times, kalau durasi ada dan wla task times ada ambil yang durasi, 

    1. Edit pengisian WLA di mobile = done
    2. Total Durasi di WLA mobile = done
    3. Total durasi di cek, kalau ada keduanya ambil yang durasi aja = done

    Ketika up ke play store :
        1. Ubah api service ke yang lama
        2. Ketika sudah di approved ubah api nya