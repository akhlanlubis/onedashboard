@extends('dashboard.partials.layouts.master')

@section('title', 'Attendance Management')

@section('title-sub', 'List')
@section('pagetitle', 'HRD')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">

@endsection
@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-none">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Absensi PT. Farika Riau Perkasa </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="mb-6 d-none">
                            <ul class="nav nav-pills" id="myTab" role="tablist">
                                <li class="nav-item d-none" role="presentation">
                                    <button class="nav-link {{ ($activeTab ?? 'hadir') == 'hadir' ? 'active' : '' }}"
                                        id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                                        type="button" role="tab" aria-controls="profile-tab-pane"
                                        aria-selected="false">Karyawan hadir</button>
                                </li>
                                <li class="nav-item d-none" role="presentation">
                                    <button class="nav-link" id="tidakhadir-tab" data-bs-toggle="tab"
                                        data-bs-target="#tidakhadir-tab-pane" type="button" role="tab">
                                        Tidak Hadir
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade {{ ($activeTab ?? 'hadir') == 'hadir' ? 'show active' : '' }}"
                                id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                <div>
                                    <h5 class="card-title mb-3 mt-3"> Daftar Karyawan Hadir </h5>
                                    <hr>
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label">Cari</label>
                                            <input type="text" id="customSearch1" class="form-control"
                                                placeholder="Cari data...">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Lokasi</label>
                                            <select name="lokasi" class="form-select filer-lokasi" id="filterLokasi1">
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
                                        <table id="table1" class="table table-nowrap table-striped table-bordered w-100">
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
                                                    {{-- <th>Jarak ke Kantor</th> --}}
                                                    <th>Jam Pulang</th>
                                                    {{-- <th>Lokasi Pulang</th> --}}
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

                            {{-- <div class="tab-pane fade {{ ($activeTab ?? '') == 'tidakhadir' ? 'show active' : '' }}"
                                id="information-tab-pane" role="tabpanel" aria-labelledby="information-tab" tabindex="0"> --}}
                            <div class="tab-pane fade {{ ($activeTab ?? '') == 'tidakhadir' ? 'show active' : '' }}"
                                id="tidakhadir-tab-pane" role="tabpanel" aria-labelledby="tidakhadir-tab">
                                <div>
                                    <h5 class="card-title mb-3 mt-3"> Daftar Karyawan Tidak Hadir </h5>
                                    <hr>
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label">Cari</label>
                                            <input type="text" id="customSearch2" class="form-control"
                                                placeholder="Cari data...">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Lokasi</label>
                                            <select name="lokasi" class="form-select filer-lokasi" id="filterLokasi2">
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
                                        <table id="table2"
                                            class="table table-nowrap table-striped table-bordered w-100">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>NIK</th>
                                                    <th>Nama Karyawan</th>
                                                    <th>Jabatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($tidakHadir  as $th)
                                                    <tr>
                                                        <td class="fw-medium">{{ $loop->iteration }}</td>
                                                        <td>{{ $th->nik }}</td>
                                                        <td>{{ $th->name }}</td>
                                                        <td>{{ $th->JABATAN }}</td>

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
                    </div>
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

    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>

    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {

            const table1 = $('#table1').DataTable({
                dom: 'rtip',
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

            $('#customSearch1').on('keyup', function() {
                table1.search(this.value).draw();
            });

            $('#filterLokasi1').on('change', function() {
                const lokasi = this.value;

                table1.column(6).search(
                    lokasi ? '^' + lokasi + '$' : '',
                    true,
                    false
                ).draw();
            });

        });
    </script>
    <script>
        $(document).ready(function() {

            const table2 = $('#table2').DataTable({
                dom: 'rtip',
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

            $('#customSearch2').on('keyup', function() {
                table2.search(this.value).draw();
            });

            $('#filterLokasi2').on('change', function() {
                const lokasi = this.value;

                table2.column(6).search(
                    lokasi ? '^' + lokasi + '$' : '',
                    true,
                    false
                ).draw();
            });

        });
    </script>
    <script>
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function() {
            $.fn.dataTable.tables({
                visible: true,
                api: true
            }).columns.adjust();
        });
    </script>


@endsection
