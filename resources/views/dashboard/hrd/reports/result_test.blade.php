@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Hasil Test')

@section('title-sub', 'Result Test')
@section('pagetitle', 'Daftar Hasil Test')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <style>
        .custom-pills .nav-link {
            border-radius: 50px;
            padding: 10px 22px;
            margin-right: 10px;
            font-weight: 500;
            color: #555;
            background-color: #f1f3f5;
            transition: all 0.3s ease;
        }

        .custom-pills .nav-link:hover {
            background: linear-gradient(135deg, #e7f1ff, #dbe9ff);
            color: #0d6efd;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.25);
        }

        .custom-pills .nav-link.active {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: #fff;
            box-shadow: 0 10px 22px rgba(13, 110, 253, 0.4);
            transform: translateY(-1px);
        }

        .custom-pills {
            flex-wrap: wrap;
        }
    </style>

@endsection
@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <h5 class="card-title mb-0 flex-grow-1">Daftar Hasil Test</h5>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-pills custom-pills mb-4" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-home" type="button" role="tab">
                                    <i class="bi bi-bar-chart"></i> DISC
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-profile" type="button" role="tab">
                                    <i class="bi bi-person-lines-fill"></i> Hitung Cepat (Karyawan)
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-contact" type="button" role="tab">
                                    <i class="bi bi-truck"></i> Hitung Cepat (Operasional)
                                </button>
                            </li>
                        </ul>


                        <hr>
                        {{-- Tab Report DISC --}}
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab" tabindex="0">
                                <div class="tab-content" id="myTabContent">
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-6">
                                            <form method="GET" action="/dashboard/hrd/reports/hasil_tes">
                                                <input type="hidden" name="tab" value="disc">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Dari</label>
                                                        <input type="date" name="from_date" class="form-control"
                                                            value="{{ request('from_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Sampai</label>
                                                        <input type="date" name="to_date" class="form-control"
                                                            value="{{ request('to_date', \Carbon\Carbon::now()->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">&nbsp;</label>
                                                        <button class="btn btn-primary w-100">
                                                            Filter
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive" data-simplebar>
                                        <table id="table1" class="table table-hover table-bordered align-middle mb-0">
                                            <thead>
                                                <tr class="text-center">
                                                    <th width="5%">#</th>
                                                    <th>Nama</th>
                                                    <th>DISC</th>
                                                    <th>Tanggal Ujian</th>
                                                    <th width="10%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($disc as $row)
                                                    <tr class="text-center">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $row['user_id'] }}</td>
                                                        <td><strong>{{ $row['disc_order'] }}</strong></td>
                                                        <td>{{ $row['created_at'] }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-primary btn-detail"
                                                                data-user-id="{{ $row['user_id'] }}">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="12" class="text-center">Tidak ada data tes.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- Tab Report Hiting Cepat (Karyawan) --}}
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab" tabindex="0">
                                <div class="tab-content" id="myTabContent">
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-6">
                                            <form method="GET" action="/dashboard/hrd/reports/hasil_tes">
                                                <input type="hidden" name="tab" value="karyawan">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Dari</label>
                                                        <input type="date" name="from_date" class="form-control"
                                                            value="{{ request('from_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Sampai</label>
                                                        <input type="date" name="to_date" class="form-control"
                                                            value="{{ request('to_date', \Carbon\Carbon::now()->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">&nbsp;</label>
                                                        <button class="btn btn-primary w-100">
                                                            Filter
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive" data-simplebar>
                                        <table id="table2" class="table table-hover table-bordered align-middle mb-0">
                                            <thead>
                                                <tr class="text-center">
                                                    <th width="5%">#</th>
                                                    <th>Nama</th>
                                                    <th>Jumlah Benar</th>
                                                    <th>Tanggal Ujian</th>
                                                    <th width="10%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($karyawan as $k)
                                                    <tr class="text-center">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $k['user_id'] }}</td>
                                                        <td><strong>{{ $k['jumlah_benar'] }}</strong></td>
                                                        <td>{{ $k['created_at'] }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-primary btn-detail"
                                                                data-user-id="{{ $row['user_id'] }}">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="12" class="text-center">Tidak ada data tes.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- Report Hitung cepat (Operasional) --}}
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                aria-labelledby="pills-contact-tab" tabindex="0">
                                <div class="tab-content" id="myTabContent">
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-6">
                                            <form method="GET" action="/dashboard/hrd/reports/hasil_tes">
                                                <input type="hidden" name="tab" value="operasional">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Dari</label>
                                                        <input type="date" name="from_date" class="form-control"
                                                            value="{{ request('from_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Sampai</label>
                                                        <input type="date" name="to_date" class="form-control"
                                                            value="{{ request('to_date', \Carbon\Carbon::now()->format('Y-m-d')) }}">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">&nbsp;</label>
                                                        <button class="btn btn-primary w-100">
                                                            Filter
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive" data-simplebar>
                                        <table id="table3" class="table table-hover table-bordered align-middle mb-0">
                                            <thead>
                                                <tr class="text-center">
                                                    <th width="5%">#</th>
                                                    <th>Nama</th>
                                                    <th>Jumlah Soal</th>
                                                    <th>Jumlah Benar</th>
                                                    <th>Score</th>
                                                    <th>Tanggal Ujian</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($operasional as $op)
                                                    <tr class="text-center">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $op['user_id'] }}</td>
                                                        <td>{{ $op['total_questions'] }}</td>
                                                        <td><strong>{{ $op['correct_answers'] }}</strong></td>
                                                        <td><strong>{{ $op['score'] }}</strong></td>
                                                        <td>{{ $k['created_at'] }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="12" class="text-center">Tidak ada data tes.
                                                        </td>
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
    </div>
    </main>

    {{-- Modal Detail Report DISC --}}
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content shadow-sm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title mb-0">Detail Jawaban DISC</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="60">No</th>
                                <th>Statement P</th>
                                <th>Type</th>
                                <th>Statement K</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody id="disc-detail-body">
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <div class="spinner-border spinner-border-sm me-2"></div>
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    {{-- Modal Detail Report Hitung Cepat (Karyawan) --}}
    <div class="modal fade" id="detailMath" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content shadow-sm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title mb-0">Detail Jawaban Hitung Cepat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="60">No</th>
                                <th>Soal</th>
                                <th>Jawaban</th>
                                <th>Kunci</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="detail-math">
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <div class="spinner-border spinner-border-sm me-2"></div>
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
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

    <script>
        // Tab
        document.addEventListener('DOMContentLoaded', function() {
            const tab = new URLSearchParams(window.location.search).get('tab');
            if (tab === 'disc') {
                new bootstrap.Tab(
                    document.querySelector('#pills-home-tab')
                ).show();
            }
            if (tab === 'karyawan') {
                new bootstrap.Tab(
                    document.querySelector('#pills-profile-tab')
                ).show();
            }
            if (tab === 'operasional') {
                new bootstrap.Tab(
                    document.querySelector('#pills-contact-tab')
                ).show();
            }
        });

        // Modal Report Detail DISC
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('detailModal');
            if (!modalEl) return;
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const tbody = document.getElementById('disc-detail-body');
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-detail');
                if (!btn) return;
                const userId = btn.dataset.userId;
                if (!userId) return;
                tbody.innerHTML =
                    `<tr>
                    <td colspan="5" class="text-center text-muted">
                        Loading...
                    </td>
                </tr>`;
                modal.show();

                fetch(`/dashboard/hrd/reports/result_test/${userId}`)
                    .then(response => response.json())
                    .then(res => {
                        if (!res.status || !res.data.length) {
                            tbody.innerHTML =
                                `<tr>
                                <td colspan="5" class="text-center text-danger">
                                    Data kosong
                                </td>
                            </tr>`;
                            return;
                        }

                        tbody.innerHTML = res.data.map((row, i) => `
                        <tr>
                            <!-- Nomor Soal -->
                            <td class="text-center fw-bold align-middle">
                                ${i + 1}
                            </td>

                            <!-- Statement P -->
                            <td class="table-success align-middle">
                                <div class="fw-semibold mb-1">
                                    ${row.statement_A}
                                </div>
                            </td>

                            <!-- DISC P -->
                            <td class="table-success text-center align-middle">
                                <span class="badge-disc disc-${row.disc_A}">
                                    ${row.disc_A}
                                </span>
                            </td>

                            <!-- Statement K -->
                            <td class="table-danger align-middle">
                                <div class="fw-semibold mb-1">
                                    ${row.statement_B}
                                </div>
                            </td>

                            <!-- DISC K -->
                            <td class="table-danger text-center align-middle">
                                <span class="badge-disc disc-${row.disc_B}">
                                    ${row.disc_B}
                                </span>
                            </td>
                        </tr>
                        `).join('');
                    })
                    .catch(() => {
                        tbody.innerHTML =
                            `<tr>
                                <td colspan="5" class="text-center text-danger">
                                    Error mengambil data
                                </td>
                            </tr>`;
                    });
            });
        });

        // Modal Report Detail Hitung Cepat
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-detail-math').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    const tbody = document.getElementById('detail-math');
                    tbody.innerHTML =
                        `
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Memuat data...
                            </td>
                        </tr>
                    `;

                    fetch(`/dashboard/hrd/reports/math-detail/${userId}`)
                        .then(res => res.json())
                        .then(res => {
                            console.log(res);
                            tbody.innerHTML = '';
                            if (!res.data || res.data.length === 0) {
                                tbody.innerHTML =
                                    `
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Data tidak ditemukan
                                        </td>
                                    </tr>
                                `;
                                return;
                            }

                            res.data.forEach((item, index) => {
                                let statusBadge = '';
                                if (item.userAnswer === null) {
                                    statusBadge =
                                        '<span class="badge bg-secondary">Tidak Dijawab</span>';
                                } else if (item.isCorrect == 1) {
                                    statusBadge =
                                        '<span class="badge bg-success">Benar</span>';
                                } else {
                                    statusBadge =
                                        '<span class="badge bg-danger">Salah</span>';
                                }
                                tbody.innerHTML +=
                                    `
                                    <tr>
                                        <td class="text-center">${index + 1}</td>
                                        <td>${item.questionText}</td>
                                        <td class="text-center">${item.userAnswer ?? '-'}</td>
                                        <td class="text-center">${item.correctAnswer}</td>
                                        <td class="text-center">${statusBadge}</td>
                                    </tr>
                                `;
                            });
                        })
                        .catch(() => {
                            tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center text-danger py-4">
                                Gagal memuat data
                            </td>
                        </tr>
                    `;
                        });
                    const modal = new bootstrap.Modal(document.getElementById('detailMath'));
                    modal.show();
                });
            });
        });
    </script>

@endsection
