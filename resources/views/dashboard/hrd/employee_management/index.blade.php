@extends('dashboard.partials.layouts.master')

@section('title', 'Employee Management')

@section('title-sub', 'Employee Management')
@section('pagetitle', 'Employee Management')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection
@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Karyawan PT. Farika Riau Perkasa </h5>
                            </div>

                            @if (hasRolePermission('/employee_management', 'create'))
                                <div class="col-6 text-end">
                                    <a href="{{ route('employee_management.create') }}"
                                        class="btn btn-light-info border-info">
                                        Tambah Data
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        @php
                            $lokasis = ['Pekanbaru', 'Bangkinang', 'Teluk Kuantan', 'Dumai', 'Siak', '-'];
                        @endphp

                        <div class="row mb-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Cari</label>
                                <input type="text" id="customSearch" class="form-control" placeholder="Cari data...">
                            </div>

                            <div class="col-md-3 ms-auto">
                                <label class="form-label">Lokasi</label>
                                <select name="lokasi" class="form-select filer-lokasi" id="filterLokasi">
                                    <option value="">Semua</option>
                                    @foreach ($positions as $position)
                                        <option value="{{ $position->name }}"
                                            {{ request('lokasi') == $position->name ? 'selected' : '' }}>
                                            {{ $position->name }}
                                        </option>
                                    @endforeach
                                </select>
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
                                        <th>Jabatan From Old Server</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Telepon</th>
                                        <th>Penilai 1</th>
                                        <th>Penilai 3</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employees as $employee)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $employee->user->nik }}</td>
                                            <td>{{ $employee->user->name }}</td>
                                            <td>{{ $employee->position?->name ?? '-' }}</td>
                                            <td>{{ $employee->JABATAN ?? '-' }}</td>
                                            <td>{{ $employee->BAGIAN ?? '-' }}</td>
                                            <td>{{ $employee->STATUS }}</td>
                                            <td>{{ $employee->TELEPON }}</td>
                                            <td>{{ $employee->PENILAI_1 }}</td>
                                            <td>{{ $employee->PENILAI_3 }}</td>
                                            <td>
                                                <a href="{{ route('employee_management.show', $employee->ID) }}">
                                                    <span class="badge border border-success text-success">
                                                        <i class="ri-eye-line"></i> Detail
                                                    </span>
                                                </a>


                                                <a href="{{ route('employee_management.edit', $employee->ID) }}">
                                                    <span class="badge border border-warning text-warning">
                                                        <i class="ri-edit-2-line"></i> Edit
                                                    </span>
                                                </a>

                                                @if (hasRolePermission('/employee_management', 'update'))
                                                    <a href="{{ route('employee_management.edit', $employee->ID) }}">
                                                        <span class="badge border border-warning text-warning">
                                                            <i class="ri-edit-2-line"></i> Edit
                                                        </span>
                                                    </a>
                                                @endif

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

                table.column(3).search(
                    lokasi ? '^' + lokasi + '$' : '',
                    true,
                    false
                ).draw();

                console.log(table.column(6).data().toArray());

            });
        });
    </script>
@endsection
