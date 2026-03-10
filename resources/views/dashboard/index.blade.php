@extends('dashboard.partials.layouts.master')

@section('title', 'PT. Farika Riau Perkasa')
@section('title-sub', 'PT. Farika Riau Perkasa')
@section('pagetitle', 'PT. Farika Riau Perkasa')

@section('css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;700;800&display=swap');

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

        /* Voting */
        .fw-black {
            font-weight: 800;
        }

        /* Efek Hover Tombol yang "Wah" */
        .hover-wah:hover {
            transform: translateY(-5px) scale(1.02);
            background: #3b82f6 !important;
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.4) !important;
        }

        /* Animasi Masuk */
        .animate-in-up {
            animation: slideUpFade 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom Shadow Blue */
        #anniversaryBento .card {
            box-shadow: 0 25px 50px -12px rgba(79, 70, 229, 0.15) !important;
        }

        /* End of Voting */
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        {{-- Voting --}}
        {{-- <div class="row mb-4 animate-in-up" id="anniversaryBento">
            <div class="col-12">
                <div class="card border-0 shadow-lg overflow-hidden"
                    style="border-radius: 35px; background: #ffffff; border: 1px solid rgba(79, 70, 229, 0.1) !important;">
                    <div class="card-body p-3">
                        <div class="row g-3">

                            <div class="col-lg-8">
                                <div class="h-100 p-4 p-md-5 position-relative overflow-hidden"
                                    style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); border-radius: 28px;">

                                    <div class="position-absolute"
                                        style="width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); top: -100px; left: -100px;">
                                    </div>
                                    <div class="position-absolute bottom-0 end-0 p-4 opacity-25">
                                        <svg width="120" height="120" viewBox="0 0 24 24" fill="white">
                                            <path
                                                d="M12 2l2.4 7.2h7.6l-6.1 4.5 2.3 7.3-6.2-4.5-6.2 4.5 2.3-7.3-6.1-4.5h7.6z" />
                                        </svg>
                                    </div>

                                    <div class="position-relative" style="z-index: 2;">
                                        <div class="d-inline-flex align-items-center px-3 py-2 mb-4 shadow-sm"
                                            style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 100px; border: 1px solid rgba(255,255,255,0.2);">
                                            <span class="me-2">🎉</span>
                                            <span
                                                style="font-size: 0.7rem; font-weight: 800; color: #fff; letter-spacing: 2px; text-transform: uppercase;">
                                                16th Year Milestone
                                            </span>
                                        </div>

                                        <h1 class="display-5 fw-black text-white mb-3"
                                            style="font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.1;">
                                            PT Farika Riau Perkasa <br> <span
                                                style="opacity: 0.8; font-weight: 300;">Anniversary.</span>
                                        </h1>

                                        <p class="fs-5 text-white opacity-90 mb-0"
                                            style="max-width: 500px; line-height: 1.6;">
                                            Rayakan momen ini dengan memilih <span class="fw-bold"
                                                style="color: #bfdbfe; text-decoration: underline;">Karyawan Terbaik</span>.
                                            Suara Anda adalah bentuk apresiasi nyata!
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="h-100 p-4 p-md-5 d-flex flex-column align-items-center justify-content-center text-center position-relative"
                                    style="background: #f8fafc; border-radius: 28px; border: 2px dashed #e2e8f0;">

                                    <button type="button"
                                        class="btn-close position-absolute top-0 end-0 m-4 shadow-none opacity-25"
                                        onclick="document.getElementById('anniversaryBento').remove();">
                                    </button>

                                    <div class="mb-4">
                                        <div class="d-inline-flex align-items-center justify-content-center mb-3 shadow-sm shadow-indigo-200"
                                            style="width: 80px; height: 80px; background: #ffffff; border-radius: 25px;">
                                            <i class="bi bi-rocket-takeoff-fill"
                                                style="color: #4f46e5; font-size: 1.5rem;"></i>
                                        </div>
                                        <h4 class="fw-bold text-dark mb-1">Siap Memilih?</h4>
                                        <p class="text-muted small">Berikan vote terbaikmu sekarang.</p>
                                    </div>

                                    <a href="{{ url('/dashboard/vote') }}" class="btn w-100 py-3 shadow-lg hover-wah"
                                        style="background: #4f46e5; color: white; border-radius: 20px; font-weight: 800; border: none; font-size: 1.1rem; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                                        VOTE SEKARANG <i class="bi bi-stars ms-2"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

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

        {{-- Ticketing --}}
        @if ($teamMembers->count() > 0)
            <div class="row">
                <div class="col-xl-12">
                    <div class="card courses-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">All Ticket</h5>
                            <a href="{{ route('ticketing.inbox.index') }}"
                                class="link link-primary fs-13 text-muted text-decoration-underline">See All<i
                                    class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" data-simplebar>
                                <table id="alternative-pagination_task"
                                    class="table table-nowrap table-striped table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th>Nama Pengirim</th>
                                            <th>NIK Pengirim</th>
                                            <th>Divisi Pengirim</th>
                                            <th>Divisi Tujuan</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($ticketings as $ticketing)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="fw-medium">{{ $ticketing->user->name }}</td>
                                                <td class="fw-medium">{{ $ticketing->user->nik }}</td>
                                                <td class="fw-medium">
                                                    {{ $ticketing->user->employee->division->name }}
                                                </td>
                                                <td class="fw-medium">{{ $ticketing->division->name }}</td>
                                                <td>{{ $ticketing->category ? str_replace('_', ' ', ucfirst($ticketing->category)) : '-' }}
                                                </td>
                                                <td>
                                                    @if ($ticketing->status == 'OPEN')
                                                        <span class="badge bg-primary">OPEN</span>
                                                    @elseif($ticketing->status == 'IN_PROGRESS')
                                                        <span class="badge bg-warning text-dark">IN PROGRESS</span>
                                                    @elseif($ticketing->status == 'DONE')
                                                        <span class="badge bg-success">DONE</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">
                                                    Tidak ada data ticket
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Task --}}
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
                                        <th>Status Tugas</th>
                                        <th>Status Pelaksanaan</th>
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
                                                @else
                                                    <span class="badge bg-success-subtle text-success">Harian</span>
                                                @endif
                                            </td>
                                            <td>{{ $wla_task->punishment_nominal ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $wla_task->wlaTaskTemplate?->superiorPosition?->name ?? ($wla_task->wlaTaskTemplate?->supervisorUser?->name ?? 'Atasan Langsung') }}
                                            </td>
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
                                                @if ($wla_task->wlaTaskTime?->status == 'running')
                                                    <span class="badge bg-warning">Running</span>
                                                @elseif($wla_task->wlaTaskTime?->status == 'finished')
                                                    <span class="badge bg-success">Finished</span>
                                                @else
                                                    @if ($wla_task->status == 'progress')
                                                        <span class="badge bg-success">Finished</span>
                                                    @else
                                                        <span class="badge bg-secondary">Not Started</span>
                                                    @endif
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

                <div class="modal-header border-0 text-white text-center"
                    style="background: linear-gradient(135deg, #4f46e5, #3b82f6);">
                    <div class="w-100 py-2">
                        <div class="fs-1 mb-2">🎉</div>
                        <h4 class="modal-title fw-bold text-white">Haloooo {{ Auth::user()->name }}👋</h4>
                        <p class="small opacity-75 mb-0">Selamat datang kembali</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center px-4 py-4">

                    {{-- VOTING (Special Anniversary) --}}
                    {{-- <div class="card border-0 rounded-4 mb-4 overflow-hidden shadow-sm"
                        style="background: linear-gradient(135deg, #fffcf0 0%, #fff8e1 100%); border: 1px solid #ffe082 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="flex-shrink-0 fs-1">🏆</div>
                                <div class="text-start">
                                    <h6 class="fw-bold mb-1 text-dark">16th Anniversary of PT Farika Riau Perkasa</h6>
                                    <p class="small text-muted mb-0">Suaramu menentukan siapa karyawan terbaik tahun ini!
                                    </p>
                                </div>
                            </div>
                            <a href="{{ url('/dashboard/vote') }}"
                                class="btn btn-warning w-100 rounded-pill fw-bold py-2 shadow-sm text-white">
                                <i class="bi bi-box2-heart-fill me-2"></i> Ambil Suara Sekarang
                            </a>
                        </div>
                    </div> --}}

                    <div class="mb-4">
                        <h5 class="fw-bold mb-1 text-dark">Cek Tugas Harian ✍️</h5>
                        <p class="text-muted small">Selesaikan tugasmu agar progres tetap aman 🚀</p>
                    </div>

                    {{-- Delegasi --}}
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

    <div class="modal fade" id="previewAttachmentModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-flex justify-content-center align-items-center">
                    <img id="preview-attachment-image" class="img-fluid" alt="Preview Lampiran">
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
        // CCTV
        const cctv1 = document.getElementById('cctv');
        const cctv2 = document.getElementById('cctv2');

        if (Hls.isSupported()) {
            // CCTV CHANNEL 16
            const hls = new Hls({
                liveSyncDuration: 1,
                lowLatencyMode: true
            });
            hls.loadSource('/hls/live16.m3u8');
            hls.attachMedia(cctv1);

            // CCTV CHANNEL 8
            const hls2 = new Hls({
                liveSyncDuration: 1,
                lowLatencyMode: true
            });
            hls2.loadSource('/hls/live4.m3u8');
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

            const welcomeModal = new bootstrap.Modal(
                document.getElementById('welcomeModal')
            );
            welcomeModal.show();
        });
    </script>

    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
