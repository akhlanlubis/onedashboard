@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Calon Pegawai')

@section('title-sub', 'List')
@section('pagetitle', 'HRD')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
@endsection
@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <h5 class="card-title mb-0 flex-grow-1">Daftar Pegawai Resign PT. Farika Riau Perkasa</h5>

                        <div class="flex-shrink-0">
                            {{-- <a href="#" class="btn btn-primary">Export</a> --}}
                            <span class="badge bg-warning">{{ $resigns->count() }} Orang</span>

                        </div>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                                aria-labelledby="profile-tab" tabindex="0">
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0" id="alternative-pagination">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Jabatan</th>
                                                <th scope="col">Telepon</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($resigns as $resign)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ $resign->user_name }}</td>
                                                    <td>{{ $resign->JABATAN }}</td>
                                                    <td>{{ $resign->TELEPON }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">Tidak ada data pelamar.</td>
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
    </main>
@endsection

@section('js')

    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/sortablejs/Sortable.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/ui/modal.init.js') }}"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <!--App js-->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
