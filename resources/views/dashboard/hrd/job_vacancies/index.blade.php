@extends('dashboard.partials.layouts.master')

@section('title', 'Posting Lowongan')

@section('title-sub', 'Posting Lowongan')
@section('pagetitle', 'Posting Lowongan')
@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Lowongan PT. Farika Riau Perkasa </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" data-simplebar>
                            {{-- <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>Nomor</th>
                                        <th>Nama Perusahaan</th>
                                        <th>Tipe Pekerjaan</th>
                                        <th>Level Pengalaman</th>
                                        <th>Lokasi</th>
                                        <th>Mode Pekerjaan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $job_applications = DB::table('job_applications')
                                            ->join('companies', 'job_applications.company_id', '=', 'companies.id')
                                            ->select('job_applications.*', 'companies.nama_company as company_name')
                                            ->get();
                                    @endphp

                                    @forelse ($job_applications as $job_application)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $job_application->company_name  }}</td>
                                            <td>{{ $job_application->employment_type }}</td>
                                            <td>{{ $job_application->experience_level }}</td>
                                            <td>{{ $job_application->location }}</td>
                                            <td>{{ $job_application->work_mode }}</td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="/dashboard/job_applications/{{ $job_application->id }}"
                                                        class="btn btn-light-success border-success icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>

                                                    <a href="/dashboard/job_applications/{{ $job_application->id }}/edit"
                                                        class="btn btn-light-info border-info icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-edit-2-line"></i>
                                                    </a>

                                                    <form action="/dashboard/job_applications/{{ $job_application->id }}"
                                                        method="post" class="d-inline">
                                                        @method('delete')
                                                        @csrf

                                                        <button type="submit"
                                                            class="btn btn-light-danger border-danger icon-btn-sm"
                                                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                            data-bs-placement="top" data-bs-title="Delete"
                                                            onclick="return confirm('Are you sure?')">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table> --}}

                            <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Posisi Yang Dibutuhkan</th>
                                        <th>Departemen</th>
                                        <th>Lokasi Penempatan</th>
                                        <th>Jumlah Yang Dibutuhkan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($employeeRequests as $employeeRequest)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $employeeRequest->posisi  }}</td>
                                            <td>{{ $employeeRequest->departemen }}</td>
                                            <td>{{ $employeeRequest->lokasi }}</td>
                                            <td>{{ $employeeRequest->jumlah_karyawan }}</td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="{{ route('jobs.show', encrypt($employeeRequest->id)) }}"
                                                        class="btn btn-light-success border-success icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>

                                                    {{-- <a href=""
                                                        class="btn btn-light-info border-info icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-edit-2-line"></i>
                                                    </a> --}}

                                                    <a href="{{ route('jobs.create', ['employee_request_id' => encrypt($employeeRequest->id)]) }}"
                                                        class="btn btn-light-primary border-primary icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Buat Postingan Loker">
                                                            <i class="ri-add-line"></i>
                                                    </a>

                                                    {{-- <form action=""
                                                        method="post" class="d-inline">
                                                        @method('delete')
                                                        @csrf

                                                        <button type="submit"
                                                            class="btn btn-light-danger border-danger icon-btn-sm"
                                                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                            data-bs-placement="top" data-bs-title="Delete"
                                                            onclick="return confirm('Are you sure?')">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </form> --}}

                                                    <a href="{{ route('jobs.detail', encrypt($employeeRequest->id)) }}"
                                                        class="btn btn-light-secondary border-secondary icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail Postingan">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                </div>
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

    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
