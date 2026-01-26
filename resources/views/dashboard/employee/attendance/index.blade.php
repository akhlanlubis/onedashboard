@extends('dashboard.partials.layouts.master')

@section('title', 'Employee Management')

@section('title-sub', 'Employee Management')
@section('pagetitle', 'Employee Management')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        .text-gradient {
            background: linear-gradient(90deg, #4f46e5, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-card {
            border-radius: 16px;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .15), transparent);
            opacity: 0;
            transition: 0.3s;
        }

        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #16a34a, #22c55e);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, #dc3545, #f87171);
        }

        .icon-shape {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
        }
    </style>

@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="container-fluid py-4">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 fw-bold text-gradient mb-1">
                                Attendance Management
                            </h1>
                            <p class="text-muted mb-0">Kelola semua aspek kehadiran karyawan</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-users me-1"></i>
                                Total Karyawan: {{ $totalKaryawanAktif }} Orang
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <a href="{{ route('attendance.detailattendance', ['tab' => 'hadir']) }}" class="text-decoration-none">
                        <div class="card stat-card border-0 bg-gradient-success">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-white opacity-90 mb-1">Hadir</h6>
                                        <h2 class="text-white fw-bold mb-0">{{ $jumlahHadir }}</h2>
                                        <p class="text-white mb-0">Karyawan Masuk</p>
                                        <small class="text-white mb-0 fw-semibold text">
                                            <i class="bi bi-eye me-1"></i> Lihat Detail
                                        </small>
                                    </div>
                                    <div class="icon-shape bg-white bg-opacity-25 rounded-circle">
                                        <i class="bi bi-person-check text-success fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 mb-3">
                    <a href="{{ route('attendance.detailattendance', ['tab' => 'tidakhadir']) }}"
                        class="text-decoration-none">
                        <div class="card stat-card border-0 bg-gradient-danger">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-white opacity-90 mb-1">Tidak Hadir</h6>
                                        <h2 class="text-white fw-bold mb-0">{{ $jumlahTidakHadir }}</h2>
                                        <p class="text-white mb-0">Karyawan Tidak Masuk</p>
                                        <small class="text-white mb-0 fw-semibold">
                                            <i class="bi bi-eye me-1"></i> Lihat Detail
                                        </small>
                                    </div>
                                    <div class="icon-shape bg-white bg-opacity-25 rounded-circle">
                                        <i class="bi bi-person-x text-danger fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
@endsection
