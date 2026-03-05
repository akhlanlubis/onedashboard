@extends('dashboard.partials.layouts.master')

@section('title', 'PT. Farika Riau Perkasa')
@section('title-sub', 'PT. Farika Riau Perkasa')
@section('pagetitle', 'PT. Farika Riau Perkasa')

@section('css')
    <style>
        .score-legend {
            background: #ffffff;
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
            max-width: 850px;
            margin: 0 auto;
        }

        .legend-title {
            font-weight: 600;
            font-size: 16px;
            color: #333;
            margin-bottom: 18px;
            text-align: center;
        }

        .legend-layout {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .legend-layout-penilaian {
            display: flex;
            flex-direction: row;
            /* Biar menjadi horizontal */
            justify-content: center;
            flex-wrap: wrap;
            /* tetap responsif bila layar kecil */
            gap: 14px;
        }

        .legend-row {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .legend-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px 14px;
            transition: all 0.3s ease;
            border-left: 5px solid transparent;
            flex: 1 1 200px;
            max-width: 260px;
        }

        .legend-card-penilaian {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px 14px;
            transition: all 0.3s ease;
            border-left: 5px solid transparent;
            flex: 1 1 200px;
            max-width: 500px;
        }

        .legend-card:hover {
            transform: translateY(-3px);
            background: #fdfdfd;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .legend-card-penilaian:hover {
            transform: translateY(-3px);
            background: #fdfdfd;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .legend-card .grade {
            font-weight: 700;
            font-size: 20px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .legend-card-penilaian .grade {
            font-weight: 700;
            font-size: 20px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .legend-card .info {
            line-height: 1.3;
            font-size: 13px;
            color: #555;
        }

        .legend-card-penilaian .info {
            line-height: 1.3;
            font-size: 13px;
            color: #555;
        }

        /* Warna tiap grade */
        .grade-a {
            border-left-color: #0d6efd;
        }

        .grade-a .grade {
            background: linear-gradient(135deg, #007bff, #00bfff);
        }

        .grade-b {
            border-left-color: #20c997;
        }

        .grade-b .grade {
            background: linear-gradient(135deg, #20c997, #66d9a3);
        }

        .grade-c {
            border-left-color: #ffc107;
        }

        .grade-c .grade {
            background: linear-gradient(135deg, #ffc107, #ffda6a);
            color: #333;
        }

        .grade-d {
            border-left-color: #fd7e14;
        }

        .grade-d .grade {
            background: linear-gradient(135deg, #fd7e14, #ffb84d);
        }

        .grade-e {
            border-left-color: #dc3545;
        }

        .grade-e .grade {
            background: linear-gradient(135deg, #dc3545, #ff6b81);
        }

        /* Modal Selamat Datang*/
        .modal.fade .modal-dialog {
            transform: scale(0.9);
            transition: transform 0.3s ease-out;
        }

        .modal.show .modal-dialog {
            transform: scale(1);
        }

        /* Responsif */
        @media (max-width: 768px) {
            .legend-card {
                flex: 1 1 45%;
                max-width: none;
            }

            .legend-card-penilaian {
                flex: 1 1 45%;
                max-width: none;
            }
        }

        @media (max-width: 480px) {
            .legend-card {
                flex: 1 1 100%;
            }

            .legend-card-penilaian {
                flex: 1 1 100%;
            }
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">

        {{-- CCTV --}}
        @if (Str::contains(Auth::user()->employee->position, 'HRD') ||
                Str::contains(Auth::user()->employee->position, ' IT') ||
                Str::contains(Auth::user()->employee->position, 'PROGRAMMER') ||
                Str::contains(Auth::user()->employee->position, 'DIREKTUR'))
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">🎥 LIVE CCTV Kubang</h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-success">LIVE</span>
                                <a href="{{ route('dashboard.cctv') }}" class="badge bg-primary badge-outline-primary">
                                    See All
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6 col-12">
                                    <h3>CCTV Bagian Precast</h3>
                                    <video id="cctv" autoplay muted controls
                                        style="width:100%; height:300px; border-radius:12px; background:#000">
                                    </video>
                                </div>

                                <div class="col-md-6 col-12">
                                    <h3>CCTV Bagian Timbangan</h3>
                                    <video id="cctv2" autoplay muted controls
                                        style="width:100%; height:300px; border-radius:12px; background:#000">
                                    </video>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endif

        {{-- Penilaian --}}
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div id="SimpleGaugeChart0" class="h-320px"></div>

                        <h4 class="fw-semibold text-center mt-4">Penilaian Bulan {{ $currentMonth }}</h4>

                        <!-- Keterangan Nilai -->
                        <div class="score-legend mt-4">
                            <h5 class="legend-title">📊 Detail Penilaian</h5>
                            <div class="legend-layout">
                                <div class="legend-row">
                                    <div class="legend-card grade-a">
                                        <div class="grade">A</div>
                                        <div class="info">
                                            <strong>{{ intval($currentUserData->P1) ?? '-' }}</strong><br>
                                            <span><b>Penilai 1</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-b">
                                        <div class="grade">B</div>
                                        <div class="info">
                                            <strong>{{ intval($currentUserData->P2) ?? '-' }}</strong><br>
                                            <span><b>Penilai 2</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-c">
                                        <div class="grade">C</div>
                                        <div class="info">
                                            <strong>{{ intval($currentUserData->P3) ?? '-' }}</strong><br>
                                            <span><b>Penilai 3</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div id="column_with_label" class="apexcharts-container mb-3"></div>

                        <!-- Keterangan Nilai -->
                        <div class="score-legend mt-5">
                            <h5 class="legend-title">📊 Keterangan Penilaian</h5>
                            <div class="legend-layout">
                                <div class="legend-row">
                                    <div class="legend-card grade-a">
                                        <div class="grade">A</div>
                                        <div class="info">
                                            <strong>90–100</strong><br>
                                            <span>Istimewa · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-b">
                                        <div class="grade">B</div>
                                        <div class="info">
                                            <strong>80–89</strong><br>
                                            <span>Baik · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-c">
                                        <div class="grade">C</div>
                                        <div class="info">
                                            <strong>70–79</strong><br>
                                            <span>Cukup</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="legend-row">
                                    <div class="legend-card grade-d">
                                        <div class="grade">D</div>
                                        <div class="info">
                                            <strong>60–69</strong><br>
                                            <span>Kurang · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card grade-e">
                                        <div class="grade">E</div>
                                        <div class="info">
                                            <strong>&lt; 60</strong><br>
                                            <span>Buruk · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card courses-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Surat Perintah Kerja</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-box table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th width="5%">No</th>
                                        <th>Pengirim</th>
                                        <th>Disetujui</th>
                                        <th>Nomor</th>
                                        <th>Subjek</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($spks as $spk)
                                        <tr class="text-center">
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-medium">{{ $spk->sender->name ?? '-' }}</td>
                                            <td class="fw-medium">{{ $spk->approver->name ?? '-' }}</td>
                                            <td>{{ $spk->number }}</td>
                                            <td>{{ $spk->subject }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-light-info btn-view-spk"
                                                    data-spk-id="{{ $spk->id }}"
                                                    data-receiver-id="{{ $spk->receivers->first()->id }}">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="modal fade" id="viewSpkModal" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary bg-opacity-10">
                                            <h5 class="modal-title fw-bold">Detail Surat Perintah Kerja</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="border p-4 rounded bg-white">
                                                <div class="text-center mb-4">
                                                    <h4 class="fw-bold mb-1">SURAT PERINTAH KERJA</h4>
                                                    <div>Nomor: <span id="view-number"></span></div>
                                                    <hr>
                                                </div>
                                                <div class="mb-3">
                                                    <p class="mb-1"><strong>Yang Bertanda tangan dibawah ini:</strong></p>
                                                    <div class="row mb-2">
                                                        <div class="col-2 fw-bold">Nama</div>
                                                        <div class="col-8" id="view-sender"></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-2 fw-bold">Divisi</div>
                                                        <div class="col-8" id="view-idvsender"></div>
                                                    </div>
                                                    <hr>
                                                    <div class="mb-3">
                                                        <p class="mb-1"><strong>Dengan ini diperintahkan kepada:</strong>
                                                        </p>
                                                        <div class="row mb-2">
                                                            <div class="col-2 fw-bold">Nama</div>
                                                            <div class="col-8" id="view-receiver"></div>
                                                        </div>
                                                        <div class="row mb-2">
                                                            <div class="col-2 fw-bold">NIK</div>
                                                            <div class="col-8" id="view-idreceiver"></div>
                                                        </div>
                                                        <div class="row mb-2">
                                                            <div class="col-2 fw-bold">Divisi</div>
                                                            <div class="col-8" id="view-idvreceiver"></div>
                                                        </div>
                                                        <hr>
                                                        <div class="mb-3">
                                                            <p class="mb-1"><strong>Untuk melaksanakan
                                                                    pekerjaan:</strong>
                                                            </p>
                                                            <p id="view-subject" class="mb-0"></p>
                                                            <div class="mb-4">
                                                                <p class="mb-1"><strong>Deskripsi</strong></p>
                                                                <p id="view-description" style="text-align: justify;"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card courses-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Test Beton</h5>
                            <a href="{{ route('tesbeton.index') }}"
                                class="link link-primary fs-13 text-muted text-decoration-underline">See All<i
                                    class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                        <div class="card-body">
                            <div class="table-box table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr class="text-center">
                                            <th width="5%">No</th>
                                            <th>TANGGAL</th>
                                            <th>KODE JADWAL</th>
                                            <th>PELANGGAN</th>
                                            <th>CABANG</th>
                                            <th>MUTU</th>
                                            <th>PRINT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tesbeton as $ts)
                                            @php
                                                $mutubeton1 = $ts->MUTUBETON1;
                                                if ($ts->MUTUBETON1 == 'BP') {
                                                    $mutubeton1 = 'BATU PECAH';
                                                } elseif ($ts->MUTUBETON1 == 'BK') {
                                                    $mutubeton1 = 'BATU KERIKIL';
                                                } elseif ($ts->MUTUBETON1 == 'BSCREANING') {
                                                    $mutubeton1 = 'BATU SCREANING';
                                                } elseif ($ts->MUTUBETON1 == 'MORTAR') {
                                                    $mutubeton1 = 'MORTAR';
                                                }
                                            @endphp
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                {{-- <td class="text-center">
                                                    <p class="text-muted mb-0 font-size-12">
                                                        Jadwal :
                                                        {{ \Carbon\Carbon::parse($ts->TANGGALJADWAL)->format('d M, Y') }}
                                                    </p>
                                                    <p class="text-muted mb-0 font-size-12">
                                                        Tiket :
                                                        {{ \Carbon\Carbon::parse($ts->TANGGALTIKET)->format('d M, Y') }}
                                                    </p>
                                                </td> --}}
                                                <td class="text-center">
                                                    <p class="text-muted mb-0 font-size-12">
                                                        Jadwal :
                                                        {{ \Carbon\Carbon::parse($ts->TANGGALJADWAL)->locale('id')->translatedFormat('d M, Y') }}
                                                    </p>
                                                    <p class="text-muted mb-0 font-size-12">
                                                        Tiket :
                                                        {{ \Carbon\Carbon::parse($ts->TANGGALTIKET)->locale('id')->translatedFormat('d M, Y') }}
                                                    </p>
                                                </td>
                                                <td>{{ $ts->KODEJADWAL }}</td>
                                                <td>{{ $ts->PELANGGAN }}</td>
                                                <td>{{ $ts->CABANG }}</td>
                                                <td class="text-center">
                                                    <p class="text-muted mb-0 font-size-12">
                                                        {{ $ts->KELAS }} / {{ $ts->MUTUBETON2 }} / SLUMP
                                                        {{ intval($ts->SLUMP) }}
                                                    </p>
                                                    <p class="text-muted mb-0 font-size-12">
                                                        {{ $mutubeton1 }}
                                                    </p>
                                                </td>
                                                <td>
                                                    <a href="{{ route('tesbeton.detail', encrypt($ts->KODEJADWAL)) }}"
                                                        class="btn btn-info btn-sm">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-xl-12">
                    <div class="card courses-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">All Tasks</h5>
                            <a href="{{ route('task.index', encrypt(Auth::id())) }}"
                                class="link link-primary fs-13 text-muted text-decoration-underline">See All<i
                                    class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" data-simplebar>
                                <table id="alternative-pagination"
                                    class="table table-nowrap table-striped table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Uraian Tugas</th>
                                            <th>Jenis</th>
                                            <th>Punishment</th>
                                            <th>Atasan</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($wla_tasks as $wla_task)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ implode(' ', array_slice(explode(' ', trim($wla_task->aktivitas)), 0, 3)) }}
                                                </td>
                                                <td>
                                                    @if ($wla_task->wlaTaskTemplate?->jenis == 'H')
                                                        <span class="badge bg-success-subtle text-success">Harian</span>
                                                    @elseif ($wla_task->wlaTaskTemplate?->jenis == 'M')
                                                        <span class="badge bg-success-subtle text-success">Mingguan</span>
                                                    @elseif ($wla_task->wlaTaskTemplate?->jenis == 'B')
                                                        <span class="badge bg-success-subtle text-success">Bulanan</span>
                                                    @endif
                                                </td>
                                                <td>{{ $wla_task->punishment_nominal ?? '-' }}
                                                </td>
                                                <td>{{ $wla_task->wlaTaskTemplate?->superiorPosition?->name }}</td>
                                                <td>
                                                    @if ($wla_task->status == 'todo')
                                                        <span class="badge bg-warning">To Do</span>
                                                    @elseif($wla_task->status == 'progress')
                                                        <span class="badge bg-warning text-dark">In Progress</span>
                                                    @elseif($wla_task->status == 'done')
                                                        <span class="badge bg-success">Done</span>
                                                    @elseif($wla_task->status == 'reject')
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-secondary">Unknown</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="hstack gap-3">
                                                        <a
                                                            href="{{ route('performance_management.task.show', $wla_task->id) }}">
                                                            <span class="badge bg-success-subtle text-success"><i
                                                                    class="bi bi-eye"></i> Lihat Tugas</span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($teamMembers->count() > 0)
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 text-center mb-2">
                        <h3 class="border border-primary rounded-pill px-3 py-1">Penilaian Bulan {{ $currentMonth }}</h3>
                    </div>

                    <div class="col-12 col-lg-12">
                        <div class="card card-h-100">
                            <div class="card-body">
                                <div id="column_with_label_all_evaluations" class="apexcharts-container mb-3"></div>

                                <!-- Keterangan Nilai -->
                                <h5 class="legend-title">📊 Keterangan Penilaian</h5>
                                <div class="legend-row">
                                    <div class="legend-card-penilaian grade-a">
                                        <div class="grade">A</div>
                                        <div class="info">
                                            <strong>90–100</strong><br>
                                            <span>Istimewa · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card-penilaian grade-b">
                                        <div class="grade">B</div>
                                        <div class="info">
                                            <strong>80–89</strong><br>
                                            <span>Baik · <b>Berpeluang Bonus</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card-penilaian grade-c">
                                        <div class="grade">C</div>
                                        <div class="info">
                                            <strong>70–79</strong><br>
                                            <span>Cukup</span>
                                        </div>
                                    </div>
                                    <div class="legend-card-penilaian grade-d">
                                        <div class="grade">D</div>
                                        <div class="info">
                                            <strong>60–69</strong><br>
                                            <span>Kurang · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                    <div class="legend-card-penilaian grade-e">
                                        <div class="grade">E</div>
                                        <div class="info">
                                            <strong>&lt; 60</strong><br>
                                            <span>Buruk · <b>Punishment</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Modal Welcome -->
        <div class="modal fade" id="welcomeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content border-0 rounded-5 shadow-lg overflow-hidden">

                    <!-- Header Gradient -->
                    <div class="modal-header border-0 text-white text-center bg-primary"
                        style="background: linear-gradient(135deg, #4f46e5, #3b82f6);">
                        <div class="w-100">
                            <div class="fs-1 mb-2">🎉</div>
                            <h4 class="modal-title fw-bold text-white">Haloooo {{ Auth::user()->name }}👋</h4>
                            <p class="small opacity-75 mb-0">Selamat datang kembali</p>
                        </div>
                        <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body text-center px-4 py-5">

                        <h5 class="fw-semibold mb-3">
                            Yuk isi tugas dulu ✍️
                        </h5>

                        <p class="text-muted mb-4">
                            Biar gak numpuk 😜 <br>
                            Sedikit sekarang, aman nanti 🚀
                        </p>

                        {{-- 🔔 Delegasi --}}
                        @if ($delegationTasks->count())
                            <div class="text-start mb-4">

                                <div class="fw-semibold text-warning mb-2">
                                    📌 Ada delegasi tugas untukmu nih
                                </div>

                                @foreach ($delegationTasks as $task)
                                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                                        <div class="card-body">

                                            {{-- Header --}}
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <h6 class="fw-semibold mb-0">
                                                    {{ $task->task_title }}
                                                </h6>
                                            </div>

                                            {{-- Deskripsi --}}
                                            <p class="text-muted small mb-2">
                                                {{ $task->task_description }}
                                            </p>

                                            {{-- Delegator --}}
                                            <div class="d-flex align-items-center gap-2 small text-muted mb-3">
                                                <span class="badge rounded-circle bg-light text-dark px-2">
                                                    👤
                                                </span>
                                                <span>
                                                    Didelegasikan oleh
                                                    <b>{{ ucwords(strtolower($task->leaveRequest->user->name)) ?? 'Admin' }}</b>
                                                </span>
                                            </div>

                                            {{-- CTA --}}
                                            {{-- <a href="#"
                                            class="btn btn-sm rounded-pill text-white"
                                            style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                                            👉 Kerjakan Sekarang
                                        </a> --}}

                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        @endif

                        {{-- Tombol Utama --}}
                        <a href="{{ route('task.index', encrypt(Auth::id())) }}"
                            class="btn btn-lg rounded-pill px-5 text-white shadow-sm"
                            style="background: linear-gradient(135deg, #4f46e5, #3b82f6);">
                            🚀 Isi Tugas Sekarang
                        </a>

                    </div>



                </div>
            </div>
        </div>


        </main>

        @php
            $barColors = [];
            foreach ($chartValues as $val) {
                if ($val < 60) {
                    $barColors[] = '#dc3545';
                } elseif ($val < 70) {
                    $barColors[] = '#fd7e14';
                } elseif ($val < 80) {
                    $barColors[] = '#ffc107';
                } elseif ($val < 90) {
                    $barColors[] = '#20c997';
                } else {
                    $barColors[] = '#0d6efd';
                }
            }

            $chartValuesUser = $alldata->pluck('rata_rata')->map(fn($v) => floatval($v))->toArray();
            $barColorsTeamMembers = [];
            foreach ($chartValuesUser as $val) {
                if ($val < 60) {
                    $barColorsTeamMembers[] = '#dc3545';
                } elseif ($val < 70) {
                    $barColorsTeamMembers[] = '#fd7e14';
                } elseif ($val < 80) {
                    $barColorsTeamMembers[] = '#ffc107';
                } elseif ($val < 90) {
                    $barColorsTeamMembers[] = '#20c997';
                } else {
                    $barColorsTeamMembers[] = '#0d6efd';
                }
            }
        @endphp
    @endsection

    @section('js')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

        <!--datatable js-->
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

        <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>

        <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/js/dashboard/academy.init.js') }}"></script>

        <script src="{{ asset('assets/libs/echarts/echarts.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>

        <script>
            // SPK
            // detail
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.btn-view-spk').forEach(button => {
                    button.addEventListener('click', function() {
                        let spkId = this.dataset.spkId;
                        let receiverId = this.dataset.receiverId;

                        fetch(`/dashboard/spk/${spkId}?receiver_id=${receiverId}`)

                            .then(res => res.json())
                            .then(data => {
                                const spk = data.workorder;
                                const receiver = data.receiver;

                                document.getElementById('view-sender').textContent = ": " + spk
                                    .sender.name;
                                document.getElementById('view-idvsender').textContent = ": " + spk
                                    .sender.employee.division.name;
                                document.getElementById('view-number').textContent = spk.number;
                                document.getElementById('view-subject').textContent = spk.subject;
                                document.getElementById('view-description').textContent = spk
                                    .description;

                                // Receiver
                                document.getElementById('view-receiver').textContent = ": " +
                                    receiver.user.name;
                                document.getElementById('view-idreceiver').textContent = ": " +
                                    receiver.user.nik;
                                document.getElementById('view-idvreceiver').textContent = ": " +
                                    receiver.user.employee.division.name;

                                // Tampilkan modal
                                let modal = new bootstrap.Modal(document.getElementById(
                                    'viewSpkModal'));
                                modal.show();
                            });
                    });
                });
            });




            // CCTV
            const cctv1 = document.getElementById('cctv');
            const cctv2 = document.getElementById('cctv2');

            if (Hls.isSupported()) {
                // CCTV CHANNEL 16
                const hls = new Hls({
                    liveSyncDuration: 1,
                    lowLatencyMode: true
                });
                hls.loadSource('/hls/live.m3u8');
                hls.attachMedia(cctv1);

                // CCTV CHANNEL 8
                const hls2 = new Hls({
                    liveSyncDuration: 1,
                    lowLatencyMode: true
                });
                hls2.loadSource('/hls/live2.m3u8');
                hls2.attachMedia(cctv2);
            }

            document.addEventListener('DOMContentLoaded', function() {
                const charts = [{
                    id: 'SimpleGaugeChart0',
                    value: {{ $currentUserData->rata_rata ?? 0 }}
                }, ];

                const instances = {};

                charts.forEach(c => {
                    const el = document.getElementById(c.id);
                    if (!el) return;

                    const chart = echarts.init(el);

                    const option = {
                        series: [{
                            type: 'gauge',
                            progress: {
                                show: false,
                            },
                            axisLine: {
                                lineStyle: {
                                    width: 15,
                                    color: [
                                        [0.59, '#dc3545'],
                                        [0.69, '#fd7e14'],
                                        [0.79, '#ffc107'],
                                        [0.89, '#20c997'],
                                        [1, '#0d6efd']
                                    ]
                                }
                            },
                            detail: {
                                valueAnimation: true,
                                formatter: '{value}',
                                fontSize: Math.max(12, Math.min(chart.getWidth() / 10, 30))
                            },
                            data: [{
                                value: c.value,
                                name: 'Penilaian'
                            }]
                        }],
                    };

                    chart.setOption(option);
                    instances[c.id] = chart;
                });

                // 🎚️ Event listener untuk semua select dropdown
                document.querySelectorAll('.gauge-select').forEach(select => {
                    select.addEventListener('change', function() {
                        const chartId = this.getAttribute('data-chart');
                        const chart = instances[chartId];
                        if (!chart) return;

                        const newValue = parseInt(this.value);
                        const option = chart.getOption();
                        option.series[0].data[0].value = newValue;
                        chart.setOption(option);
                    });
                });

                // ✅ Resize semua chart + sesuaikan font size lagi
                window.addEventListener('resize', () => {
                    Object.values(instances).forEach(chart => {
                        const option = chart.getOption();
                        option.series[0].detail.fontSize = Math.max(12, Math.min(chart.getWidth() / 10,
                            30));
                        chart.setOption(option);
                        chart.resize();
                    });
                });

                // Apex Chart
                const chartMonths = @json($chartMonths);
                const chartValues = @json($chartValues);
                const chartColors = @json($barColors);

                // Render Column Chart
                const columnChartEl = document.getElementById('column_with_label');
                if (columnChartEl) {
                    const columnChart = new ApexCharts(columnChartEl, {
                        chart: {
                            type: 'bar',
                            height: 350,
                            toolbar: {
                                show: false
                            },
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 800,
                                animateGradually: {
                                    enabled: true,
                                    delay: 150
                                },
                                dynamicAnimation: {
                                    enabled: true,
                                    speed: 500
                                }
                            },
                            dropShadow: {
                                enabled: true,
                                top: 4,
                                left: 2,
                                blur: 4,
                                opacity: 0.15
                            }
                        },
                        series: [{
                            name: 'Rata-Rata Nilai',
                            data: chartValues
                        }],
                        xaxis: {
                            categories: chartMonths,
                            title: {
                                text: 'Bulan',
                                style: {
                                    fontSize: '13px',
                                    fontWeight: 500
                                }
                            },
                            labels: {
                                style: {
                                    colors: '#6c757d',
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            min: 0,
                            max: 100,
                            title: {
                                text: 'Nilai',
                                style: {
                                    fontSize: '13px',
                                    fontWeight: 500
                                }
                            },
                            labels: {
                                formatter: val => val.toFixed(0),
                                style: {
                                    colors: '#6c757d',
                                    fontSize: '12px'
                                }
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            style: {
                                colors: ['#333']
                            },
                            offsetY: -6,
                            formatter: val => val.toFixed(1)
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 8,
                                columnWidth: '45%',
                                distributed: true,
                                endingShape: 'rounded',
                                dataLabels: {
                                    position: 'top'
                                }
                            }
                        },
                        colors: chartColors,
                        tooltip: {
                            theme: 'light',
                            y: {
                                formatter: val => val.toFixed(2) + ' / 100'
                            },
                            style: {
                                fontSize: '13px'
                            }
                        },
                        grid: {
                            borderColor: '#e9ecef',
                            strokeDashArray: 4
                        },
                        title: {
                            text: 'Rata-Rata Nilai Per Bulan',
                            align: 'center',
                            style: {
                                fontSize: '16px',
                                fontWeight: 600,
                                color: '#495057'
                            }
                        },
                        legend: {
                            show: false
                        }
                    });

                    columnChart.render();
                }

                // Render Column Chart All Evaluations
                // let chartValuesUser = {!! json_encode($alldata->pluck('rata_rata')->map(fn($v) => floatval($v))) !!};
                // let chartLabelsUser = {!! json_encode($alldata->pluck('NAMA')) !!};

                const currentUserNik = "{{ Auth::user()->nik }}";
                let rawData = {!! json_encode($alldata) !!};
                // Filter: buang data milik user login
                let filteredData = rawData.filter(item => item.NIK !== currentUserNik);

                // Ambil data yang sudah bersih
                let chartValuesUser = filteredData.map(item => parseFloat(item.rata_rata));
                let chartLabelsUser = filteredData.map(item => item.NAMA);


                const chartColorsUser = {!! json_encode($barColorsTeamMembers) !!};

                const columnChartElEvaluations = document.getElementById('column_with_label_all_evaluations');
                if (columnChartElEvaluations) {
                    const columnChart = new ApexCharts(columnChartElEvaluations, {
                        chart: {
                            type: 'bar',
                            height: 350,
                            toolbar: {
                                show: false
                            },
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 800,
                                animateGradually: {
                                    enabled: true,
                                    delay: 150
                                },
                                dynamicAnimation: {
                                    enabled: true,
                                    speed: 500
                                }
                            },
                            dropShadow: {
                                enabled: true,
                                top: 4,
                                left: 2,
                                blur: 4,
                                opacity: 0.15
                            }
                        },
                        series: [{
                            name: 'Rata-Rata Nilai',
                            data: chartValuesUser
                        }],
                        xaxis: {
                            categories: chartLabelsUser,
                            title: {
                                text: 'Bulan',
                                style: {
                                    fontSize: '13px',
                                    fontWeight: 500
                                }
                            },
                            labels: {
                                style: {
                                    colors: '#6c757d',
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            min: 0,
                            max: 100,
                            title: {
                                text: 'Nilai',
                                style: {
                                    fontSize: '13px',
                                    fontWeight: 500
                                }
                            },
                            labels: {
                                formatter: val => val.toFixed(0),
                                style: {
                                    colors: '#6c757d',
                                    fontSize: '12px'
                                }
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            style: {
                                colors: ['#333']
                            },
                            offsetY: -6,
                            formatter: val => val.toFixed(1)
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 8,
                                columnWidth: '45%',
                                distributed: true,
                                endingShape: 'rounded',
                                dataLabels: {
                                    position: 'top'
                                }
                            }
                        },
                        colors: chartColorsUser,
                        tooltip: {
                            theme: 'light',
                            y: {
                                formatter: val => val.toFixed(2) + ' / 100'
                            },
                            style: {
                                fontSize: '13px'
                            }
                        },
                        grid: {
                            borderColor: '#e9ecef',
                            strokeDashArray: 4
                        },
                        title: {
                            align: 'center',
                            style: {
                                fontSize: '16px',
                                fontWeight: 600,
                                color: '#495057'
                            }
                        },
                        legend: {
                            show: false
                        }
                    });

                    columnChart.render();
                }

                // Render Modal Pop Up
                // const today = new Date().toDateString();

                // if (localStorage.getItem('welcome_modal_date') !== today) {
                //     const welcomeModal = new bootstrap.Modal(
                //         document.getElementById('welcomeModal')
                //     );
                //     welcomeModal.show();
                //     localStorage.setItem('welcome_modal_date', today);
                // }

                const welcomeModal = new bootstrap.Modal(
                    document.getElementById('welcomeModal')
                );
                welcomeModal.show();
            });
        </script>

        <!-- App js -->
        <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    @endsection
