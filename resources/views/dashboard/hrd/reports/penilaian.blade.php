@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Penilaian Karyawan')

@section('title-sub', 'List')
@section('pagetitle', 'HRD')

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
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daftar Penilaian Karyawan PT. Farika Riau Perkasa Bulan
                            {{ $bulan }}</h5>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex gap-1">
                                <a href="#" class="btn btn-success">Export Excel</a>
                                <a href="#" class="btn btn-danger">Export PDF</a>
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
                                    <tr>
                                        <td rowspan="3" class="text-center">1</td>
                                        <td rowspan="3">123</td>
                                        <td rowspan="3">JULIADI SAPUTRA</td>
                                        <td rowspan="3">Kubang</td>
                                        <td>% ritasi</td>
                                        <td class="text-center">28.875%</td>
                                        <td class="text-center">27.08%</td>
                                        <td>Realisasi/target</td>
                                        <td class="text-center">97.78%</td>
                                        <td class="text-center">90%</td>
                                        <td class="text-center">84.41%</td>
                                        <td>Laporan ritasi</td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Hari Masuk</td>
                                        <td class="text-center">25</td>
                                        <td class="text-center">26</td>
                                        <td>Realisasi/target</td>
                                        <td class="text-center">104.00%</td>
                                        <td class="text-center">10%</td>
                                        <td class="text-center">10.40%</td>
                                        <td>Absensi</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td colspan="4" class="bg-total"></td>
                                        <td class="bg-total">Total</td>
                                        <td class="bg-total text-center">100.00%</td>
                                        <td class="bg-total text-center">94.81%</td>
                                        <td class="bg-total text-center">A</td>
                                    </tr>

                                    <tr>
                                        <td rowspan="3" class="text-center">2</td>
                                        <td rowspan="3">456</td>
                                        <td rowspan="3">SAPUTRA BAHAR</td>
                                        <td rowspan="3">Kubang</td>
                                        <td>% ritasi</td>
                                        <td class="text-center">28.875%</td>
                                        <td class="text-center">25.96%</td>
                                        <td>Realisasi/target</td>
                                        <td class="text-center">89.90%</td>
                                        <td class="text-center">90%</td>
                                        <td class="text-center">80.91%</td>
                                        <td>Laporan ritasi</td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Hari Masuk</td>
                                        <td class="text-center">25</td>
                                        <td class="text-center">30</td>
                                        <td>Realisasi/target</td>
                                        <td class="text-center">118.00%</td>
                                        <td class="text-center">10%</td>
                                        <td class="text-center">12.00%</td>
                                        <td>Absensi</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td colspan="4" class="bg-total"></td>
                                        <td class="bg-total">Total</td>
                                        <td class="bg-total text-center">100.00%</td>
                                        <td class="bg-total text-center">92.91%</td>
                                        <td class="bg-total text-center">A</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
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
    <script>
        // Dummy variable agar datatable.init.js tidak error
        var namaUser = "{{ auth()->user()->name ?? 'Admin' }}";

        // Fitur Search Manual sederhana
        document.getElementById('tableSearch').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#manualTable tbody tr');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
