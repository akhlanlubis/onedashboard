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
                        <h5 class="card-title mb-0 flex-grow-1">Daftar Penilaian Karyawan PT. Farika Riau Perkasa Bulan
                            {{ $bulan }}</h5>

                        <div class="flex-shrink-0">
                            <a href="#" class="btn btn-primary">Export PDF</a>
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
                                                <th scope="col">NIK</th>
                                                <th scope="col">Penilai 1</th>
                                                <th scope="col">Penilai 2</th>
                                                <th scope="col">Penilai 3</th>
                                                <th scope="col">Rata Rata</th>
                                            </tr>
                                        </thead>
                                        @forelse ($grouped as $nik => $penilai)
                                            <tr>
                                                <td class="fw-medium">{{ $loop->iteration }}</td>
                                                <td>{{ $nik }}</td>
                                                <td>
                                                    {{ isset($penilai['P1']) ? number_format($rataPerPenilai[$nik]['P1'], 2) : '-' }}
                                                </td>
                                                <td>
                                                    {{ isset($penilai['P2']) ? number_format($rataPerPenilai[$nik]['P2'], 2) : '-' }}
                                                </td>
                                                <td>
                                                    {{ isset($penilai['P3']) ? number_format($rataPerPenilai[$nik]['P3'], 2) : '-' }}
                                                </td>
                                                <td>
                                                    <span class="badge bg-success">
                                                        {{ number_format($rataRataPerUser[$nik], 2) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" class="text-center">Tidak ada data.</td>
                                            </tr>
                                        @endforelse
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
