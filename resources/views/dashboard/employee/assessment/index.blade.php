@extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian Karyawan')
@section('title-sub', 'Penilaian Karyawan')
@section('pagetitle', 'Penilaian Karyawan')

@section('content')
    <style>
        /* ===== TAB CUSTOM ===== */
        .custom-tabs .nav-link {
            padding: 12px 20px;
            margin-right: 4px;
            border-radius: 10px 10px 0 0;
            background: #f1f1f1;
            color: #555;
            font-weight: 600;
            transition: 0.25s;
        }

        .custom-tabs .nav-link:hover {
            background: #e2e8f0;
            color: #000;
        }

        .custom-tabs .nav-link.active {
            background: linear-gradient(45deg, #4e73df, #1cc88a);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* ===== CARD MODERN ===== */
        .modern-card {
            border: none !important;
            border-radius: 16px !important;
            background: #ffffff;
            padding: 25px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            transition: 0.25s;
        }

        /* ===== LIST ITEM ===== */
        .employee-item {
            padding: 14px 18px;
            background: #f8fafc;
            border-radius: 10px;
            /* display: block; */
            text-decoration: none;
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
            transition: 0.25s;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .employee-info {
            line-height: 1.3;
        }

        /* BADGE */
        .status-badge {
            white-space: nowrap;
        }

        .employee-item:hover {
            background: #e6fffa;
            transform: translateX(6px);
            border-color: #0d9488;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
        }

        /* TITLE STYLE */
        .page-title {
            font-weight: 700;
            font-size: 26px;
            background: linear-gradient(45deg, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ================= MOBILE FIX ================= */
        @media (max-width: 768px) {

            /* Container jangan bikin scroll samping */
            .container {
                padding-left: 12px;
                padding-right: 12px;
            }

            /* TAB jadi scroll horizontal tapi rapi */
            .custom-tabs {
                flex-wrap: nowrap;
                overflow-x: auto;
                overflow-y: hidden;
                white-space: nowrap;
            }

            .custom-tabs .nav-item {
                flex: 0 0 auto;
            }

            .custom-tabs .nav-link {
                font-size: 14px;
                padding: 10px 14px;
                border-radius: 8px;
            }

            /* Card lebih rapat */
            .modern-card {
                padding: 16px;
                border-radius: 14px;
            }

            /* Employee item jadi vertical */
            .employee-item {
                display: flex;
                flex-direction: column;
                gap: 8px;
                font-size: 14px;

                /* flex-direction: column; */
                align-items: flex-start;
                gap: 8px;
            }

            .status-badge {
                align-self: flex-start;
            }

            /* Badge jangan float */
            .employee-item .badge {
                align-self: flex-start;
                float: none !important;
            }

            /* Matikan efek hover geser di HP */
            .employee-item:hover {
                transform: none;
            }

            /* Judul diperkecil */
            .page-title {
                font-size: 20px;
                text-align: center;
            }

            /* Modal full layar di HP */
            .modal-dialog {
                max-width: 100%;
                margin: 0;
            }

            .modal-content {
                border-radius: 0;
                min-height: 100vh;
            }
        }
    </style>

    <div class="container mt-4">

        <h3 class="mb-4 page-title">📋 Daftar Assessment</h3>

        {{-- Tabs --}}
        <ul class="nav nav-tabs custom-tabs" id="penilaiTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="penilai1-tab" data-bs-toggle="tab" data-bs-target="#penilai1"
                    type="button" role="tab">
                    Penilai 1
                </button>
            </li>

            {{-- <li class="nav-item" role="presentation">
                <button class="nav-link" id="penilai2-tab" data-bs-toggle="tab" data-bs-target="#penilai2" type="button"
                    role="tab">
                    Penilai 2
                </button>
            </li> --}}

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="penilai3-tab" data-bs-toggle="tab" data-bs-target="#penilai3" type="button"
                    role="tab">
                    Penilai 3
                </button>
            </li>
        </ul>

        <div class="tab-content mt-4 mb-4">

            {{-- PENILAI 1 --}}
            <div class="tab-pane fade show active" id="penilai1" role="tabpanel">
                <div class="modern-card">
                    <h5 class="fw-bold mb-3">👤 Karyawan Dinilai oleh Anda</h5>

                    @forelse($penilai1 as $item)
                        <div class="employee-item">
                            <div>
                                <b>{{ $item->user->nik }}</b><br>
                                <small class="text-muted">{{ $item->user->name }}</small>
                            </div>


                            @if ($penilaian->where('NIK', $item->user->nik)->where('TIPEPENILAI', 'P1')->isEmpty())
                                <a href="javascript:void(0)" class="open-assessment"
                                    data-url="{{ route('assessment.show', ['nik' => encrypt($item->user->nik), 'tipe' => 'P1']) }}">
                                    <span class="badge bg-primary-subtle text-primary">
                                        <i class="bi bi-eye"></i> Belum Dinilai, mau dinilai?
                                    </span>
                                </a>
                            @elseif ($penilaian->where('NIK', $item->user->nik)->where('TIPEPENILAI', 'P1')->isNotEmpty())
                                <a href="javascript:void(0)" class="open-assessment"
                                    data-url="{{ route('assessment.result', ['nik' => encrypt($item->user->nik), 'tipe' => 'P1']) }}">
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        <i class="bi bi-eye"></i> Sudah Dinilai, mau lihat?
                                    </span>
                                </a>
                            @else
                                <p class="text-muted">Tidak ada karyawan pada penilai 1.</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">Tidak ada karyawan pada penilai 1.</p>
                    @endforelse
                </div>
            </div>

            {{-- PENILAI 2 --}}
            <div class="tab-pane fade" id="penilai2" role="tabpanel">
                <div class="modern-card">
                    <h5 class="fw-bold mb-3">👤 Karyawan Dinilai oleh Anda</h5>

                    @forelse($penilai2 as $item)
                        <p class="employee-item">
                            <b>{{ $item->user->nik }}</b> — {{ $item->user->name }}

                            @if ($penilaian->where('NIK', $item->user->nik)->where('TIPEPENILAI', 'P2')->isEmpty())
                                <a href="javascript:void(0)" class="open-assessment"
                                    data-url="{{ route('assessment.show', ['nik' => encrypt($item->user->nik), 'tipe' => 'P2']) }}">
                                    <span class="badge bg-primary-subtle text-primary float-end">
                                        <i class="bi bi-eye"></i> Belum Dinilai, mau dinilai?
                                    </span>
                                </a>
                            @elseif ($penilaian->where('NIK', $item->user->nik)->where('TIPEPENILAI', 'P2')->isNotEmpty())
                                <a href="javascript:void(0)" class="open-assessment"
                                    data-url="{{ route('assessment.result', ['nik' => encrypt($item->user->nik), 'tipe' => 'P2']) }}">
                                    <span class="badge bg-secondary-subtle text-secondary float-end">
                                        <i class="bi bi-eye"></i> Sudah Dinilai, mau lihat?
                                    </span>
                                </a>
                            @else
                                <p class="text-muted">Tidak ada karyawan pada penilai 2.</p>
                            @endif
                        </p>
                    @empty
                        <p class="text-muted">Tidak ada karyawan pada penilai 2.</p>
                    @endforelse
                </div>
            </div> 

            {{-- PENILAI 3 --}}
            <div class="tab-pane fade" id="penilai3" role="tabpanel">
                <div class="modern-card">
                    <h5 class="fw-bold mb-3">👤 Karyawan Dinilai oleh Anda</h5>

                    @forelse($penilai3 as $item)
                        <div class="employee-item">
                            <div>
                                <b>{{ $item->user->nik }}</b><br>
                                <small class="text-muted">{{ $item->user->name }}</small>
                            </div>

                            @if ($penilaian->where('NIK', $item->user->nik)->where('TIPEPENILAI', 'P3')->isEmpty())
                                <a href="javascript:void(0)" class="open-assessment"
                                    data-url="{{ route('assessment.show', ['nik' => encrypt($item->user->nik), 'tipe' => 'P3']) }}">
                                    <span class="badge bg-primary-subtle text-primary">
                                        <i class="bi bi-eye"></i> Belum Dinilai, mau dinilai?
                                    </span>
                                </a>
                            @elseif ($penilaian->where('NIK', $item->user->nik)->where('TIPEPENILAI', 'P3')->isNotEmpty())
                                <a href="javascript:void(0)" class="open-assessment"
                                    data-url="{{ route('assessment.result', ['nik' => encrypt($item->user->nik), 'tipe' => 'P3']) }}">
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        <i class="bi bi-eye"></i> Sudah Dinilai, mau lihat?
                                    </span>
                                </a>
                            @else
                                <p class="text-muted">Tidak ada karyawan pada penilai 3.</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">Tidak ada karyawan pada penilai 3.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="assessmentModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        {{-- <div class="modal-dialog modal-xl modal-dialog-scrollable"> --}}
        <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-sm-down modal-xl">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Assessment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="assessmentContent">
                    <div class="text-center py-5">
                        <div class="spinner-border"></div>
                        <p class="mt-2">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
    <script>
        $(document).on("click", ".open-assessment", function() {
            let url = $(this).data("url");

            $("#assessmentContent").html(`
                <div class="text-center py-5">
                    <div class="spinner-border"></div>
                    <p class="mt-2">Loading...</p>
                </div>
            `);

            $("#assessmentModal").modal("show");

            $.get(url, function(res) {
                $("#assessmentContent").html(res);
            }).fail(function() {
                $("#assessmentContent").html("<p class='text-danger'>Gagal memuat data.</p>");
            });
        });
    </script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
