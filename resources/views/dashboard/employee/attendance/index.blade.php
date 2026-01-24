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
            <!-- Header Section -->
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









    {{-- <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Absensi PT. Farika Riau Perkasa </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="row mb-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Cari</label>
                                <input type="text" id="customSearch" class="form-control" placeholder="Cari data...">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Lokasi</label>
                                <select name="lokasi" class="form-select filer-lokasi" id="filterLokasi">
                                    <option value="">Semua</option>
                                    @foreach ($ms_attendance_locations as $ms_attendance_location)
                                        <option value="{{ $ms_attendance_location->location_name }}"
                                            {{ request('lokasi') == $ms_attendance_location->location_name ? 'selected' : '' }}>
                                            {{ $ms_attendance_location->location_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <form method="GET" action="{{ route('attendance.index') }}">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label">Dari</label>
                                            <input type="date" name="from_date" class="form-control"
                                                value="{{ request('from_date') }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Sampai</label>
                                            <input type="date" name="to_date" class="form-control"
                                                value="{{ request('to_date') }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">&nbsp;</label>
                                            <button class="btn btn-primary w-100">
                                                Filter
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive" data-simplebar>
                            <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>NIK</th>
                                        <th>Nama Karyawan</th>
                                        <th>Jabatan</th>
                                        <th>Tanggal</th>
                                        <th>Dinas Luar</th>
                                        <th>Lokasi</th>
                                        <th>Jam Masuk</th>
                                        <th>Jarak ke Kantor</th>
                                        <th>Jam Pulang</th>
                                        <th>Lokasi Pulang</th>
                                        <th>Keterlambatan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($attendances as $attendance)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $attendance->nik }}</td>
                                            <td>{{ $attendance->nama }}</td>
                                            <td>{{ $attendance->jabatan }}</td>
                                            <td>{{ $attendance->tanggal }}</td>
                                            <td>
                                                <span
                                                    class="badge border border-success text-success">{{ $attendance->dinasluar ? 'Ya' : 'Tidak' }}
                                                </span>
                                            </td>
                                            <td>{{ $attendance->namalokasi ?? '-' }}</td>
                                            <td>{{ $attendance->jammasuk }}</td>
                                            <td>{{ $attendance?->jampulang ?? '-' }}</td>
                                            <td>{{ $attendance->keterlambatan }}</td>
                                            <td>
                                                <a
                                                    href="{{ route('attendance_management.show', encrypt($attendance->id)) }}">
                                                    <span class="badge border border-success text-success">Lihat
                                                        Detail</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>

    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>

    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {
            const table = $('#alternative-pagination').DataTable({
                dom: 'rtip', // hilangkan search bawaan,
                pagingType: 'full_numbers',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                responsive: true,
                language: {
                    paginate: {
                        first: "<i class='bi bi-skip-backward'></i>",
                        last: "<i class='bi bi-skip-forward'></i>",
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                }

            });

            // Search custom
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Filter Lokasi (column search)
            $('#filterLokasi').on('change', function() {
                const lokasi = this.value;

                table.column(6).search(
                    lokasi ? '^' + lokasi + '$' : '',
                    true,
                    false
                ).draw();

                console.log(table.column(6).data().toArray());

            });
        });
    </script>
@endsection
