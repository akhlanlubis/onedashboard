@extends('dashboard.partials.layouts.master')

@section('title', $title)

@section('title-sub', 'Base UI')
@section('pagetitle', $pageTitle)
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
    <style>
        /* Mengikuti gaya UI pada gambar referensi */
        .btn-orange {
            background-color: #eb8a44;
            /* Warna oranye sesuai gambar */
            border-color: #eb8a44;
            color: #fff;
            padding: 0.25rem 0.8rem;
            font-size: 0.875rem;
        }

        .btn-orange:hover {
            background-color: #d67633;
            color: #fff;
        }

        .search-label {
            font-size: 0.875rem;
        }

        .table-custom thead th {
            background-color: #f8f9fa;
            vertical-align: middle;
            text-align: center;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .table-custom tbody td {
            font-size: 0.85rem;
        }

        .bg-total {
            background-color: #dcdcdc !important;
            /* Warna abu-abu pada baris total */
        }
    </style>
@endsection
@section('content')

    <!--begin::App-->
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daftar Penilaian Karyawan PT. Farika Riau Perkasa Bulan
                            {{ $bulan }}
                        </h5>
                    </div>

                    <div class="card-body pt-0 mt-3">
                        <form method="GET">
                            <div class="row g-2 align-items-end">

                                <div class="col-md-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                                </div>

                                <div class="col-md-2">
                                    <button class="btn btn-primary w-100">
                                        Filter
                                    </button>
                                </div>

                                <div class="col-md-2">
                                    <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                                        Reset
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            @php
                                $routeExcel = strtolower($kategori) . '.export.excel';
                                $routePdf = strtolower($kategori) . '.export.pdf';
                            @endphp

                            <div class="d-flex gap-1">
                                <a href="{{ route($routeExcel, [
        'start_date' => $startDate,
        'end_date' => $endDate
    ]) }}" class="btn btn-success">
                                    Export Excel
                                </a>

                                <a href="{{ route($routePdf, [
        'start_date' => $startDate,
        'end_date' => $endDate
    ]) }}" class="btn btn-danger">
                                    Export PDF
                                </a>
                            </div>


                            <div class="d-flex align-items-center gap-2">
                                <label class="search-label mb-0">Search:</label>
                                <input type="text" id="tableSearch" class="form-control form-control-sm"
                                    style="width: 200px;">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle table-custom mb-0" id="manualTable">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;">#</th>
                                        <th>NIK</th>
                                        <th>Nama Supir</th>
                                        <th>Lokasi</th>
                                        <th>KPI</th>
                                        <th>Target</th>
                                        <th>Realisasi</th>
                                        <th>Formula</th>
                                        <th>Score</th>
                                        <th>Bobot</th>
                                        <th>Total Score</th>
                                        <th>Verifikator</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $groupLokasi = collect($datas)->groupBy('LOKASI');

                                        $targetLokasi = [];

                                        foreach ($groupLokasi as $lokasi => $items) {
                                            $avg = $items->avg('POINRITASI');
                                            // dd($avg);
                                            $targetLokasi[$lokasi] = ($avg * 1.05) * 1.1;
                                        }
                                    @endphp
                                    @forelse ($datas as $data)

                                        @php
                                            $targetRitasi = $targetLokasi[$data->LOKASI];
                                            ;
                                            $realisasiRitasi = $data->POINRITASI;

                                            $scoreRitasi = ($realisasiRitasi / $targetRitasi) * 100;
                                            $totalScoreRitasi = $scoreRitasi * 0.9;

                                            $targetAbsensi = 25;
                                            $realisasiAbsensi = $data->ABSENSI;

                                            $scoreAbsensi = ($realisasiAbsensi / $targetAbsensi) * 100;
                                            $totalScoreAbsensi = $scoreAbsensi * 0.1;

                                            $totalScore = $totalScoreAbsensi + $totalScoreRitasi;

                                            if ($totalScore >= 100) {
                                                $grade = 'A';
                                            } elseif ($totalScore >= 85) {
                                                $grade = 'B';
                                            } elseif ($totalScore >= 70) {
                                                $grade = 'C';
                                            } elseif ($totalScore >= 60) {
                                                $grade = 'D';
                                            } else {
                                                $grade = 'E';
                                            }
                                        @endphp

                                        <tr>
                                            <td rowspan="3" class="text-center">{{ $loop->iteration }}</td>
                                            <td rowspan="3">{{$data->NIK}}</td>
                                            <td rowspan="3">{{$data->NAMA}}</td>
                                            <td rowspan="3">{{$data->LOKASI}}</td>
                                            <td>% ritasi</td>
                                            <td class="text-center">{{ number_format($targetRitasi, 2) }}%</td>
                                            <td class="text-center">{{ $data->POINRITASI }}%</td>
                                            <td>Realisasi/target</td>
                                            <td class="text-center">{{ number_format($scoreRitasi, 2) }}%</td>
                                            <td class="text-center">90%</td>
                                            <td class="text-center">{{ number_format($totalScoreRitasi, 2) }}%</td>
                                            <td>Laporan ritasi</td>
                                        </tr>
                                        <tr>
                                            <td>Jumlah Hari Masuk</td>
                                            <td class="text-center">{{$targetAbsensi}}</td>
                                            <td class="text-center">{{$data->ABSENSI}}</td>
                                            <td>Realisasi/target</td>
                                            <td class="text-center">{{ number_format($scoreAbsensi, 2) }}%</td>
                                            <td class="text-center">10%</td>
                                            <td class="text-center">{{ number_format($totalScoreAbsensi, 2) }}%</td>
                                            <td>Absensi</td>
                                        </tr>
                                        <tr class="fw-bold">
                                            <td colspan="4" class="bg-total"></td>
                                            <td class="bg-total">Total</td>
                                            <td class="bg-total text-center">100.00%</td>
                                            <td class="bg-total text-center">{{ number_format($totalScore, 2) }}%</td>
                                            <td class="bg-total text-center">{{ $grade }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Data tidak ada</td>
                                        </tr>
                                    @endforelse
                            </table>
                        </div>

                        {{-- <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted small">
                                Showing 1 to 2 of 2 records
                            </div>

                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                            <i class="ri-arrow-left-s-line"></i> Prev </a>
                                    </li>

                                    <li class="page-item active"><a class="page-link" href="#"
                                            style="background-color: #ee6c0f; border-color: #ee6c0f;">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>

                                    <li class="page-item">
                                        <a class="page-link" href="#">
                                            Next <i class="ri-arrow-right-s-line"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div> --}}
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

    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

@endsection