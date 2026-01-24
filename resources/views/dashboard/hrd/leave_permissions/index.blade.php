@extends('dashboard.partials.layouts.master')

@section('title', 'Leave Management')
@section('title-sub', 'Leave Management')
@section('pagetitle', 'Leave')

@section('css')
    <style>
        .stat-card {
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .feature-card {
            border-radius: 15px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            transition: transform 0.2s ease;
        }

        .icon-wrapper {
            transition: transform 0.3s ease;
        }

        .feature-card:hover .icon-wrapper {
            transform: scale(1.1);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .avatar {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-xs {
            width: 24px;
            height: 24px;
            margin-left: -8px;
        }

        .avatar-xs:first-child {
            margin-left: 0;
        }

        .timeline {
            position: relative;
            padding-left: 20px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 10px;
        }

        .timeline-badge {
            position: absolute;
            left: -20px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .progress {
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }
    </style>
@endsection

@section('content')

    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold text-gradient text-primary mb-1">Leave Management</h1>
                        <p class="text-muted mb-0">Kelola semua aspek pengelolaan karyawan</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-users me-1"></i>
                            Total Karyawan: {{ $employees->count() }} Orang
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <a href="{{ route('employee_management.index') }}">
                    <div class="card stat-card border-0 bg-gradient-info shadow-lg">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white opacity-8 mb-1">Karyawan Aktif</h6>
                                    <h3 class="text-white mb-0">{{ $employees->count() }}</h3>
                                    <span class="text-white opacity-8 small">Seluruh Bagian</span>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-user-check text-white fs-4"></i>
                                </div>
                            </div>
                            {{-- <div class="mt-3">
                                <span class="badge bg-white text-info">95% kehadiran</span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3 mb-3">
                <a href="{{ route('leave.index', ['tab' => 'cuti']) }}">
                    <div class="card stat-card border-0 bg-gradient-success shadow-lg">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white opacity-8 mb-1">Daftar Pengajuan Cuti</h6>
                                    <h3 class="text-white mb-0">{{ $leaveRequests->count() }}</h3>
                                    <span class="text-white opacity-8 small">Menunggu approval</span>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-umbrella-beach text-white fs-4"></i>
                                </div>
                            </div>
                            {{-- <div class="mt-3">
                                <span class="badge bg-white text-success">Dalam proses</span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3 mb-3">
                <a href="{{ route('leave.index', ['tab' => 'resignation']) }}">
                    <div class="card stat-card border-0 bg-gradient-warning shadow-lg">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white opacity-8 mb-1">Daftar Pengajuan Resign</h6>
                                    <h3 class="text-white mb-0">{{ $resignationRequests->count() }}</h3>
                                    <span class="text-white opacity-8 small">Menunggu approval</span>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-sign-out-alt text-white fs-4"></i>
                                </div>
                            </div>
                            {{-- <div class="mt-3">
                                <span class="badge bg-white text-warning">Perlu perhatian</span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3 mb-3">
                <a href="">
                    <div class="card stat-card border-0 bg-danger shadow-lg">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white opacity-8 mb-1">Total Karyawan Resign</h6>
                                    <h3 class="text-white mb-0">{{ $resignationRequestsIsApproved->count() }}</h3>
                                    <span class="text-white opacity-8 small">Bulan ini</span>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-clipboard-check text-white fs-4"></i>
                                </div>
                            </div>
                            {{-- <div class="mt-3">
                                <span class="badge bg-white text-danger">+12% dari bulan lalu</span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <hr>
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold text-gradient text-primary mb-1">Daftar Pengajuan Cuti</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($leaveByLocation as $item)
                <a href="{{ route('leave.index', ['tab' => 'cuti', 'location' => $item->bagian]) }}">
                    <div class="col-md-2 mb-3">
                        <div class="card stat-card border-0 bg-gradient-success shadow-lg">
                            <div class="card-body p-4">
                                <h6 class="text-white opacity-8 mb-1">
                                    Data Pengajuan Cuti untuk <strong>{{ ucwords(strtolower($item->bagian)) }}</strong>
                                </h6>

                                <h3 class="text-white mb-0">
                                    {{ $item->total }} Orang
                                </h3>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <hr>
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 fw-bold text-gradient text-primary mb-1">Daftar Pengajuan Resign</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($resignationRequestByLocation as $item)
                <a href="{{ route('leave.index', ['tab' => 'resignation', 'location' => $item->bagian]) }}">
                    <div class="col-md-2 mb-3">
                        <div class="card stat-card border-0 bg-gradient-warning shadow-lg">
                            <div class="card-body p-4">
                                <h6 class="text-white opacity-8 mb-1">
                                    Data Pengajuan Resign untuk <strong>{{ ucwords(strtolower($item->bagian)) }}</strong>
                                </h6>

                                <h3 class="text-white mb-0">
                                    {{ $item->total }} Orang
                                </h3>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    <hr>

    <!-- Recent Activity & Quick Actions -->
    <div class="row mt-4">
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Aktivitas Terbaru</h5>
                    <a href="{{ route('leave.index', ['tab' => 'cuti']) }}"><span
                            class="badge border border-primary text-primary">See All</span></a>
                </div>

                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach ($leaveRequests as $leaveRequest)
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-clipboard-check text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Permintaan izin baru</h6>
                                        <p class="text-muted small mb-0">
                                            {{ ucwords(strtolower($leaveRequest->user->name)) }} mengajukan izin
                                            {{ $leaveRequest->created_at->locale('id')->diffForHumans() }}</p>
                                    </div>
                                    <span
                                        class="badge bg-warning bg-opacity-10 text-warning">{{ $leaveRequest->status }}</span>
                                </div>
                            </div>
                        @endforeach

                        @foreach ($resignationRequests as $resignationRequest)
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-door-open text-warning"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Pengajuan resign</h6>
                                        <p class="text-muted small mb-0">
                                            {{ ucwords(strtolower($resignationRequest->user->name)) }} mengajukan resign
                                            efektif bulan depan -
                                            {{ $resignationRequest->created_at->locale('id')->diffForHumans() }}</p>
                                    </div>
                                    <span
                                        class="badge bg-warning bg-opacity-10 text-warning">{{ $resignationRequest->status }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    </main>
@endsection
