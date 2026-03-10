@extends('dashboard.partials.layouts.master')

@section('title', 'Divisi')

@section('title-sub', 'Divisi')
@section('pagetitle', 'Divisi')
@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Divisi PT. Farika Riau Perkasa </h5>
                            </div>
                            <div class="col-6 text-end">
                                <a href="{{ route('division.create') }}" class="btn btn-light-info border-info ajax-link">
                                    Tambah Data
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Berikut adalah daftar Divisi PT. Farika Riau Perkasa.
                        </p>
                        <div class="table-responsive" data-simplebar>
                            <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Divisi</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($divisions as $division)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $division->name }}</td>
                                            <td>
                                                {!! $division->status
                                                    ? '<span class="badge bg-success">Aktif</span>'
                                                    : '<span class="badge bg-danger">Tidak Aktif</span>' !!}
                                            </td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="{{ route('division.show', $division->id) }}"
                                                        class="btn btn-light-success border-success icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>

                                                    <a href="{{ route('division.edit', $division->id) }}"
                                                        class="btn btn-light-info border-info icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-edit-2-line"></i>
                                                    </a>

                                                    <form action="{{ route('division.destroy', $division->id) }}"
                                                        method="post" class="d-inline">
                                                        @method('delete')
                                                        @csrf

                                                        <button type="button"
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
