{{-- <div id="layout-wrapper">

    <div class="row">
        <div class="col-12 col-xl-12">
            <div class="card card-h-100">
                <div class="card-header">
                    <div class="row">
                        <div class="col-6">
                            <h5 class="card-title mb-0 mt-3"> Daftar Karyawan PT. Farika Riau Perkasa </h5>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('employee_management.create') }}" class="btn btn-light-info border-info">
                                Tambah Data
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Daftar Karyawan PT. Farika Riau Perkasa.
                    </p>
                    <div class="table-responsive" data-simplebar>
                        <table class="table text-nowrap table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Nomor</th>
                                    <th scope="col">NIK</th>
                                    <th scope="col">Nama Karyawan</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td class="fw-medium">{{ $loop->iteration }}</td>
                                        <td>{{ $employee->employee?->nik ?? '-' }}</td>
                                        <td>{{ $employee->name }}</td>
                                        <td>
                                            {!! $employee->status
                                                ? '<span class="btn btn-light-info border-info">Aktif</span>'
                                                : '<span class="btn btn-light-danger border-danger">Tidak Aktif</span>' !!}
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-light-info border-info">
                                                Lihat
                                            </a>

                                            <a href="#" class="btn btn-light-success border-success">
                                                Ubah
                                            </a>

                                            <form action="#" method="post" class="d-inline">
                                                @method('delete')
                                                @csrf

                                                <button class="btn btn-light-danger border-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    Hapus
                                                </button>
                                            </form>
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
</div> --}}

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
                    <div class="table-responsive" data-simplebar>
                        <table id="buttons-datatables" class="table table-nowrap table-striped table-bordered w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NIK</th>
                                    <th>Nama Karyawan</th>
                                    <th>Jabatan</th>
                                    <th>Status</th>
                                    <th>Telepon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($employees as $employee)
                                    <tr>
                                        <td class="fw-medium">{{ $loop->iteration }}</td>
                                        {{-- <td>{{ $employee->employee?->nik ?? '-' }}</td> --}}
                                        {{-- <td>{{ $employee->name }}</td> --}}
                                        {{-- <td>
                                                {!! $employee->status
                                                    ? '<span class="btn btn-light-success border-success">Aktif</span>'
                                                    : '<span class="btn btn-light-danger border-danger">Tidak Aktif</span>' !!}
                                            </td> --}}
                                        <td>{{ $employee->NIK }}</td>
                                        <td>{{ $employee->user->name }}</td>
                                        <td>{{ $employee->JABATAN }}</td>
                                        <td>{{ $employee->STATUS }}</td>
                                        <td>{{ $employee->TELEPON }}</td>
                                        <td>
                                            {{-- <a href=""
                                                class="btn btn-light-success border-success icon-btn-sm"
                                                data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                data-bs-placement="top" data-bs-title="Lihat Detail">
                                                
                                            </a> --}}

                                            <a href="{{ route('employee_management.show', $employee->ID) }}">
                                                <span class="badge border border-success text-success">
                                                    <i class="ri-eye-line"></i> Detail
                                                </span>
                                            </a>

                                            @if (hasRolePermission('/employee_management', 'update'))
                                                <a href="{{ route('employee_management.edit', $employee->ID) }}"
                                                    class="btn btn-light-info border-info icon-btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                    data-bs-placement="top" data-bs-title="Ubah Data">
                                                    <i class="ri-edit-2-line"></i>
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
