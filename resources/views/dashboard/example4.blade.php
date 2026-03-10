@extends('dashboard.partials.layouts.master')

@section('title', 'Pengajuan Karyawan')
@section('title-sub', 'Pengajuan Karyawan')
@section('pagetitle', 'Pengajuan Karyawan')

@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #eef2ff;
            --secondary: #6c757d;
            --success: #28a745;
            --success-light: #e6ffed;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
            --border-radius: 12px;
            --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .section {
            padding: 25px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            background: #fff;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-left: 4px solid transparent;
        }

        .section:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .section-info {
            border-left-color: var(--primary);
        }

        .section-detail {
            border-left-color: var(--success);
        }

        .section-timeline {
            border-left-color: var(--warning);
        }

        .section-approval {
            border-left-color: var(--danger);
        }

        .section h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }

        .section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 15px;
        }

        .info-grid-body {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
        }

        .info-item {
            padding: 12px 15px;
            background: var(--primary-light);
            border-radius: 8px;
            transition: var(--transition);
        }

        .info-item:hover {
            background: #e0e7ff;
            transform: translateX(5px);
        }

        .info-item strong {
            color: var(--primary);
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .info-item p {
            margin: 0;
            font-size: 1rem;
            font-weight: 500;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
        }

        /* === Horizontal Timeline Mode === */
        .career-timeline {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            position: relative;
            padding: 40px 0;
            margin-top: 40px;
        }

        .career-timeline::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            /* background: linear-gradient(to right, var(--primary), var(--success)); */
            background: #28a745;
            transform: translateY(-50%);
            border-radius: 2px;
            z-index: 1;
        }

        /* Tiap step jadi horizontal */
        .career-step {
            position: relative;
            flex: 1;
            text-align: center;
            z-index: 2;
        }

        .career-step .dot {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px auto;
            position: relative;
            z-index: 3;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .career-step .content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #e9ecef;
            display: inline-block;
            min-width: 180px;
        }

        .career-step .level {
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .career-step .review {
            font-size: 13px;
            color: #495057;
            margin-top: 8px;
        }

        /* Status Warna Tetap Dipakai */
        .career-step.check .dot {
            background-color: var(--success);
        }

        .career-step.pending .dot {
            background-color: var(--warning);
        }

        .career-step.rejected .dot {
            background-color: var(--danger);
        }

        .career-step.locked .dot {
            background-color: var(--secondary);
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .career-timeline {
                flex-direction: column;
                align-items: flex-start;
                position: relative;
                padding-left: 30px;
                margin-top: 20px;
            }

            .career-timeline::before {
                content: '';
                position: absolute;
                left: 20px;
                top: 0;
                bottom: 0;
                width: 3px;
                /* background: linear-gradient(to bottom, var(--primary), var(--success)); */
                background: #28a745;
                border-radius: 3px;
                z-index: 1;
            }

            .career-step {
                position: relative;
                width: 100%;
                margin-bottom: 25px;
                padding-left: 25px;
            }

            .career-step:last-child {
                margin-bottom: 0;
            }

            .career-step .dot {
                position: absolute;
                left: -6px;
                top: 12px;
                width: 20px;
                height: 20px;
                font-size: 10px;
                background: var(--secondary);
                border: 2px solid #fff;
                box-shadow: 0 0 6px rgba(0, 0, 0, 0.15);
                z-index: 2;
            }

            .career-step .content {
                margin-left: 20px;
                background: #fff;
                border-radius: 10px;
                padding: 12px 15px;
                box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
                border: 1px solid #eee;
            }

            .career-step .level {
                font-size: 14px;
                margin-bottom: 4px;
            }

            .career-step .review {
                font-size: 13px;
                margin-top: 5px;
                color: #555;
            }

            .status-badge {
                font-size: 0.75rem;
                padding: 4px 8px;
            }
        }

        /* Status Colors */
        .approved .dot {
            background-color: var(--success);
        }

        .approved .level {
            color: var(--success);
        }

        .pending .dot {
            background-color: var(--warning);
        }

        .pending .level {
            color: var(--warning);
        }

        .rejected .dot {
            background-color: var(--danger);
        }

        .rejected .level {
            color: var(--danger);
        }

        .locked .dot {
            background-color: var(--secondary);
        }

        .locked .level {
            color: var(--secondary);
        }

        /* Card Persetujuan Terpisah */
        .approval-card {
            max-width: 450px;
            margin: 40px auto 0;
            text-align: center;
            padding: 25px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--success-light), #d4edda);
            border: 1px solid var(--success);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.15);
            transition: var(--transition);
        }

        .approval-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(40, 167, 69, 0.2);
        }

        .approval-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background-color: var(--success);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 15px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .approval-text {
            font-weight: bold;
            font-size: 20px;
            color: var(--success);
            margin-bottom: 5px;
        }

        .approval-review {
            font-size: 15px;
            color: #333;
        }

        /* Form Approval */
        .approval-form {
            background: #fff;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-top: 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            transition: var(--transition);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }

        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-secondary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-secondary:hover {
            background-color: #3a56d4;
            border-color: #3a56d4;
            transform: translateY(-2px);
        }

        .btn-light-success {
            background-color: var(--success-light);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .btn-light-success:hover {
            background-color: var(--success);
            color: white;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e9ecef;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        .page-subtitle {
            font-size: 1.1rem;
            color: var(--secondary);
            margin: 0;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-check,
        .status-approved {
            background-color: var(--success-light);
            color: var(--success);
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: var(--danger);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .career-timeline {
                padding-left: 30px;
            }

            .career-step .content {
                margin-left: 40px;
            }
        }

        @media (max-width: 768px) {
            .page-container {
                padding: 15px;
            }

            .section {
                padding: 20px;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="page-container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Pengajuan Karyawan</h1>
                <p class="page-subtitle">Detail pengajuan dan proses persetujuan</p>
            </div>
            <div>
                <span class="status-badge status-{{ $employee_request->overall_status }}">
                    {{ ucfirst($employee_request->overall_status) }}
                </span>
            </div>
        </div>

        <div class="row">
            <!-- Kiri: Detail Pemohon -->
            <div class="col-lg-12">
                <div class="section section-info">
                    <h3><i class="fas fa-user-circle me-2"></i>Informasi Pemohon</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Nomor Pengajuan</strong>
                            <p>{{ $employee_request->nomor_pengajuan }}</p>
                        </div>
                        <div class="info-item">
                            <strong>Nama Pemohon</strong>
                            <p>{{ $employee_request->nama_pemohon }}</p>
                        </div>
                        <div class="info-item">
                            <strong>Departemen</strong>
                            <p>{{ $employee_request->departemen }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="section section-detail">
                    <h3><i class="fas fa-file-alt me-2"></i>Detail Pengajuan</h3>
                    <div class="info-grid-body">
                        <div class="info-item">
                            <strong>Alasan Pengajuan</strong>
                            <p>{!! nl2br(e($employee_request->alasan)) !!}</p>
                        </div>
                        <div class="info-item">
                            <strong>Tanggal Pengajuan</strong>
                            <p>{{ \Carbon\Carbon::parse($employee_request->created_at)->format('d F Y') }}</p>

                        </div>
                        <div class="info-item">
                            <strong>Tanggal Dibutuhkan</strong>
                            <p>{{ \Carbon\Carbon::parse($employee_request->tanggal_dibutuhkan)->format('d F Y') }}</p>
                        </div>
                        <div class="info-item">
                            <strong>Pendidikan Minimal</strong>
                            <p>{{ $employee_request->pendidikan_minimal }}</p>
                        </div>

                        <div class="info-item">
                            <strong>Posisi Yang Diajukan</strong>
                            <p>{{ $employee_request->posisi }}</p>
                        </div>
                        <div class="info-item">
                            <strong>Jumlah Karyawan</strong>
                            <p>{{ $employee_request->jumlah_karyawan }} Orang</p>
                        </div>
                        <div class="info-item">
                            <strong>Lokasi Penempatan</strong>
                            <p>{{ $employee_request->lokasi }}</p>
                        </div>

                        <div class="info-item">
                            <strong>Usia Maksimal</strong>
                            <p>{{ $employee_request->usia }} Tahun</p>
                        </div>

                        @if ($employee_request->catatan_tambahan)
                            <div class="info-item full-width">
                                <strong>Catatan Tambahan</strong>
                                <p>{!! nl2br(e($employee_request->catatan_tambahan)) !!}</p>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan: Proses Persetujuan -->
        <div class="col-lg-12">
            <div class="section section-timeline">
                <h3><i class="fas fa-list-alt me-2"></i>Proses Persetujuan</h3>
                <div class="career-timeline">
                    <!-- Kadept -->
                    <div class="career-step {{ $employee_request->status_kadept }}">
                        <div class="dot">
                            @if ($employee_request->status_kadept == 'check')
                                <i class="fas fa-check"></i>
                            @elseif($employee_request->status_kadept == 'rejected')
                                <i class="fas fa-times"></i>
                            @else
                                <i class="fas fa-clock"></i>
                            @endif
                        </div>
                        <div class="content">
                            <div class="level">
                                Kepala Departemen
                                <span class="status-badge status-{{ $employee_request->status_kadept }}">
                                    {{ ucfirst($employee_request->status_kadept) }}
                                </span>
                            </div>

                            @if ($employee_request->nama_kadept)
                                <div class="date mb-2">
                                    Diperiksa oleh : {{ $employee_request->nama_kadept }}
                                </div>
                            @endif

                            @if ($employee_request->tanggal_operasi_kadept)
                                <div class="date">
                                    {{ \Carbon\Carbon::parse($employee_request->tanggal_operasi_kadept)->format('d F Y') }}
                                </div>
                            @endif

                            @if ($employee_request->catatan_kadept)
                                <div class="review">{{ $employee_request->catatan_kadept }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Kadiv -->
                    <div class="career-step {{ $employee_request->status_kadiv }}">
                        <div class="dot">
                            @if ($employee_request->status_kadiv == 'check')
                                <i class="fas fa-check"></i>
                            @elseif($employee_request->status_kadiv == 'rejected')
                                <i class="fas fa-times"></i>
                            @else
                                <i class="fas fa-clock"></i>
                            @endif
                        </div>
                        <div class="content">
                            <div class="level">
                                Kepala Divisi
                                <span class="status-badge status-{{ $employee_request->status_kadiv }}">
                                    {{ ucfirst($employee_request->status_kadiv) }}
                                </span>
                            </div>

                            @if ($employee_request->nama_kadiv)
                                <div class="date mb-2">
                                    Disetujui oleh : {{ $employee_request->nama_kadiv }}
                                </div>
                            @endif

                            @if ($employee_request->tanggal_operasi_kadiv)
                                <div class="date">
                                    {{ \Carbon\Carbon::parse($employee_request->tanggal_operasi_kadiv)->format('d F Y') }}
                                </div>
                            @endif

                            @if ($employee_request->catatan_kadiv)
                                <div class="review">{{ $employee_request->catatan_kadiv }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Kadiv HR -->
                    <div class="career-step {{ $employee_request->status_kadiv_hr }}">
                        <div class="dot">
                            @if ($employee_request->status_kadiv_hr == 'check')
                                <i class="fas fa-check"></i>
                            @elseif($employee_request->status_kadiv_hr == 'rejected')
                                <i class="fas fa-times"></i>
                            @else
                                <i class="fas fa-clock"></i>
                            @endif
                        </div>
                        <div class="content">
                            <div class="level">
                                Kepala Divisi HR
                                <span class="status-badge status-{{ $employee_request->status_kadiv_hr }}">
                                    {{ ucfirst($employee_request->status_kadiv_hr) }}
                                </span>
                            </div>

                            @if ($employee_request->nama_kadiv_hr)
                                <div class="date mb-2">
                                    Diterima oleh : {{ $employee_request->nama_kadiv_hr }}
                                </div>
                            @endif

                            @if ($employee_request->tanggal_operasi_kadiv_hr)
                                <div class="date">
                                    {{ \Carbon\Carbon::parse($employee_request->tanggal_operasi_kadiv_hr)->format('d F Y') }}
                                </div>
                            @endif

                            @if ($employee_request->catatan_kadiv_hr)
                                <div class="review">{{ $employee_request->catatan_kadiv_hr }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Direktur Utama -->
                    <div class="career-step {{ $employee_request->status_dirut }}">
                        <div class="dot">
                            @if ($employee_request->status_dirut == 'approved')
                                <i class="fas fa-check"></i>
                            @elseif($employee_request->status_dirut == 'rejected')
                                <i class="fas fa-times"></i>
                            @else
                                <i class="fas fa-clock"></i>
                            @endif
                        </div>
                        <div class="content">
                            <div class="level">
                                Direktur Utama
                                <span class="status-badge status-{{ $employee_request->status_dirut }}">
                                    {{ ucfirst($employee_request->status_dirut) }}
                                </span>
                            </div>

                            @if ($employee_request->nama_dirut)
                                <div class="date mb-2">
                                    Diperiksa oleh : {{ $employee_request->nama_dirut }}
                                </div>
                            @endif

                            @if ($employee_request->tanggal_operasi_dirut)
                                <div class="date">
                                    {{ \Carbon\Carbon::parse($employee_request->tanggal_operasi_dirut)->format('d F Y') }}
                                </div>
                            @endif

                            @if ($employee_request->catatan_dirut)
                                <div class="review">{{ $employee_request->catatan_dirut }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card persetujuan terpisah -->
            @if ($employee_request->overall_status == 'approved')
                <div class="approval-card mb-5">
                    <div class="approval-icon"><i class="fas fa-check"></i></div>
                    <div class="approval-text">Pengajuan Diterima</div>
                    <div class="approval-review">Disetujui oleh Direktur Utama pada {{ $employee_request->updated_at }}
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-12">
            @if ($employee_request->wla)
                <div class="section section-detail">
                    <h3><i class="fas fa-file-pdf me-2"></i>WLA (Work Load Analysis)</h3>
                    <div class="text-center">
                        <iframe src="{{ asset('storage/' . $employee_request->wla) }}" width="100%" height="600px"
                            style="border-radius: 12px; border: 1px solid #ccc;">
                        </iframe>

                        <div class="mt-3">
                            <a href="{{ asset('storage/' . $employee_request->wla) }}" target="_blank"
                                class="btn btn-light-success">
                                <i class="fas fa-eye me-2"></i>Lihat di Tab Baru
                            </a>
                            <a href="{{ asset('storage/' . $employee_request->wla) }}" download
                                class="btn btn-secondary ms-2">
                                <i class="fas fa-download me-2"></i>Download PDF
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-circle me-2"></i>Tidak ada file pengajuan yang diupload.
                </div>
            @endif
        </div>

        <!-- Form Approval -->
        @auth
            @php
                $role = strtolower(Auth::user()->role->name);
            @endphp

            {{-- Approval Kadept --}}
            @if (Str::contains($role, 'kadept') && $employee_request->status_kadept !== 'rejected')
                @include('dashboard.employee_requests.approval._kadept_form')
            @endif

            {{-- Approval Kadiv HR --}}
            @if ($role === 'kadiv hr' && ($employee_request->status_kadiv_hr != 'rejected' || $employee_request->status_kadiv_hr != 'check'))
                @include('dashboard.employee_requests.approval._kadiv_hr_form')
            @endif

            {{-- Approval Kadiv selain HR (kadiv IT, Finance, GA, dll) --}}
            @if (Str::startsWith($role, 'kadiv') && $role !== 'kadiv hr' && $employee_request->status_kadiv !== 'rejected')
                @include('dashboard.employee_requests.approval._kadiv_form')
            @endif

            {{-- Approval Direktur Utama --}}
            @if ($role === 'direktur utama' && $employee_request->status_dirut !== 'rejected')
                @include('dashboard.employee_requests.approval._dirut_form')
            @endif
        @endauth


        @if ($employee_request->overall_status == 'pending' && Auth::user()->role->name == 'Kasi IT')
            <div class="row mb-3">
                <div class="col-12">
                    <a href="/dashboard/employee_requests/{{ $employee_request->id }}/edit"
                        class="btn btn-light-success">
                        <i class="fas fa-edit me-2"></i>Edit Data
                    </a>
                </div>
            </div>
        @endif
    </div>
    </main>
@endsection

@section('js')
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script>
        // Menambahkan efek interaktif pada elemen
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi untuk timeline steps
            const steps = document.querySelectorAll('.career-step');
            steps.forEach((step, index) => {
                step.style.opacity = '0';
                step.style.transform = 'translateX(-20px)';

                setTimeout(() => {
                    step.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    step.style.opacity = '1';
                    step.style.transform = 'translateX(0)';
                }, index * 200);
            });

            // Animasi untuk info items
            const infoItems = document.querySelectorAll('.info-item');
            infoItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(10px)';

                setTimeout(() => {
                    item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
@endsection
