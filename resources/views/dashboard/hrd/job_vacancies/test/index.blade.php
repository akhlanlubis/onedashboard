@extends('dashboard.partials.layouts.master')

@section('title', 'Hasil Wawancara')

@section('title-sub', 'Hasil Wawancara')
@section('pagetitle', 'Hasil Wawancara')
@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Hasil Wawancara PT. Farika Riau Perkasa </h5>
                            </div>
                            {{-- <div class="col-6 text-end">
                                <a href="{{ url('dashboard/roles/create') }}" class="btn btn-light-info border-info">
                                    Tambah Data
                                </a>
                            </div> --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" data-simplebar>
                            <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>Nomor</th>
                                        <th>NIK</th>
                                        <th>Jabatan</th>
                                        <th>Lokasi</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tanggal Wawancara</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data as $d)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $d->nik }}</td>
                                            <td>{{ $d->untuk_jabatan }}</td>
                                            <td>{{ $d->untuk_lokasi }}</td>
                                            <td>{{ $d->jenis_kelamin }}</td>
                                            <td>{{ $d->tgl_wawancara }}</td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href=""
                                                        class="btn btn-light-success border-success icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>

                                                    <a href=""
                                                        class="btn btn-light-info border-info icon-btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                        data-bs-placement="top" data-bs-title="Lihat Detail">
                                                        <i class="ri-edit-2-line"></i>
                                                    </a>

                                                    <form action="" method="post"
                                                        class="d-inline">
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
