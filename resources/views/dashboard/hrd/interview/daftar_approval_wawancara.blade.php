@extends('dashboard.partials.layouts.master')

@section('title', 'Approval Wawancara')

@section('title-sub', 'Approval Wawancara')
@section('pagetitle', 'Approval Wawancara')
@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="card-title mb-0 mt-3"> Daftar Approval Wawancara Calon Kandidat PT. Farika Riau Perkasa </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" data-simplebar>
                            <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>ID Calon Karyawan</th>
                                        <th>Nama Calon Karyawan</th>
                                        <th>Jabatan Yang Dilamar</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($interviews as $interview)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $interview->user_name }}</td>
                                            <td>{{ ucfirst($interview->user_firstname) }}</td>
                                            <td>{{ $interview->jabatan }}</td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a
                                                        href="{{ url('dashboard/approvals/' . $interview->user_name) }}">
                                                        <span class="badge bg-success-subtle text-success"><i
                                                                class="bi bi-eye"></i> Lihat Detail dan Approval</span>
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
