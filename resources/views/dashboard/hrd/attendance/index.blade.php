@extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian Karyawan')

@section('title-sub', 'Penilaian Karyawan')
@section('pagetitle', 'Penilaian Karyawan')

@section('css')
    <style>
        .modern-card-tabs {
            display: flex;
            gap: 18px;
        }

        .modern-card-tabs .nav-link {
            border: 2px solid #dee2e6;
            border-radius: 16px;
            background: #ffffff;
            padding: 18px 25px;
            text-align: center;
            color: #495057;
            font-weight: 500;
            min-width: 190px;
            transition: all 0.3s ease;
        }

        .modern-card-tabs .nav-link i {
            display: block;
            font-size: 24px;
            margin-bottom: 8px;
            color: #6c757d;
            transition: 0.3s;
        }

        .modern-card-tabs .nav-link:hover {
            border-color: #0d6efd;
            color: #0d6efd;
            transform: translateY(-3px);
        }

        .modern-card-tabs .nav-link:hover i {
            color: #0d6efd;
        }

        .modern-card-tabs .nav-link.active {
            background: linear-gradient(135deg, #5695f5, #237afd);
            border: none;
            color: #fff;
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.35);
        }

        .modern-card-tabs .nav-link.active i {
            color: #fff;
            transform: scale(1.1);
        }
    </style>
@endsection

@section('content')

    <ul class="nav modern-card-tabs mb-4" id="pills-tab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-home" type="button">
                <i class="bi bi-clipboard-data"></i>
                Daftar Penilaian Karyawan
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button">
                <i class="bi bi-person-check"></i>
                Daftar Penilai 1
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button">
                <i class="bi bi-person-check"></i>
                Daftar Penilai 3
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
            tabindex="0">
            <div id="layout-wrapper">

                <div class="row">
                    <div class="col-12 col-xl-12">
                        <div class="card card-h-100">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-6">
                                        <h5 class="card-title mb-0 mt-3"> Daftar Penilaian Karyawan PT. Farika Riau Perkasa
                                        </h5>
                                    </div>

                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-7">
                                                <form method="GET" class="row g-2 mb-3 float-end">
                                                    <div class="col-auto">
                                                        <input type="date" name="start_date" class="form-control"
                                                            value="{{ request('start_date') }}">
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="date" name="end_date" class="form-control"
                                                            value="{{ request('end_date') }}">
                                                    </div>
                                                    <div class="col-auto">
                                                        <button class="btn btn-primary">Filter P2</button>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="col-5">
                                                <div class="float-end">
                                                    {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#tambahPenilaianModal">
                                                Tambah Indicator Penilaian
                                            </button> --}}

                                                    <a href="{{ route('performance_management.indicators') }}"
                                                        class="btn btn-primary">Tambah Indicator Penilaian</a></a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="table-responsive" data-simplebar>
                                    <table id="buttons-datatables"
                                        class="table table-nowrap table-striped table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th>Lokasi</th>
                                                <th>NIK Penilai 1</th>
                                                <th>Nama Penilai 1</th>
                                                <th>Nilai Penilai 1</th>
                                                <th>Catatan Penilai 1</th>
                                                <th>Nilai Penilai 2</th>
                                                <th>NIK Penilai 3</th>
                                                <th>Nama Penilai 3</th>
                                                <th>Nilai Penilai 3</th>
                                                <th>Catatan Penilai 3</th>
                                                {{-- <th>Absensi</th> --}}
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($performance_indicators as $performance_indicator)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $performance_indicator['NIK'] }}</td>
                                                    <td>{{ $performance_indicator['NAMA'] }}</td>
                                                    <td>{{ $performance_indicator['JABATAN'] }}</td>
                                                    <td>{{ $performance_indicator['LOKASI'] }}</td>
                                                    <td>{{ $performance_indicator['PENILAI_1'] }}</td>
                                                    <td>{{ $performance_indicator['NAMA_PENILAI_1'] }}</td>
                                                    <td>{{ round($performance_indicator['P1'], 2) }}</td>
                                                    <td>{{ $performance_indicator['CATATANP1'] }}</td>
                                                    <td>{{ round($performance_indicator['P2'], 2) }}</td>
                                                    <td>{{ $performance_indicator['PENILAI_3'] }}</td>
                                                    <td>{{ $performance_indicator['NAMA_PENILAI_3'] }}</td>
                                                    <td>{{ round($performance_indicator['P3'], 2) }}</td>
                                                    <td>{{ $performance_indicator['CATATANP3'] }}</td>
                                                    {{-- <td>{{ round($performance_indicator['ABSENSI'], 2) }}</td> --}}
                                                    <td>
                                                        <a href="/dashboard/performance/detail/{{ $loop->index }}">
                                                            <span
                                                                class="badge border border-success text-success">Detail</span>
                                                        </a>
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
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
            <div id="layout-wrapper">
                <div class="row">
                    <div class="col-12 col-xl-12">
                        <div class="card card-h-100">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-6">
                                        <h5 class="card-title mb-0 mt-3"> Daftar Penilaian 1
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive" data-simplebar>
                                    <table id="table2" class="table table-nowrap table-striped table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th>Lokasi</th>
                                                <th>Jumlah</th>
                                                <th>Sudah di nilai</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($penilai_1 as $p1)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $p1['NIK'] }}</td>
                                                    <td>{{ $p1['NAMA'] }}</td>
                                                    <td>{{ $p1['JABATAN'] }}</td>
                                                    <td>{{ $p1['LOKASI'] }}</td>
                                                    <td>{{ $p1['total_dinilai'] }}</td>
                                                    <td>{{ $p1['sudah_dinilai'] }}</td>
                                                    <td>
                                                        <a href="javascript:void(0)"
                                                            onclick="showDetailP1('{{ $p1['NIK'] }}')">
                                                            <span class="badge border border-success text-success">
                                                                Detail
                                                            </span>
                                                        </a>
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
        </div>
        <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
            <div id="layout-wrapper">
                <div class="row">
                    <div class="col-12 col-xl-12">
                        <div class="card card-h-100">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-6">
                                        <h5 class="card-title mb-0 mt-3"> Daftar Penilaian 3
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive" data-simplebar>
                                    <table id="table3" class="table table-nowrap table-striped table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th>Lokasi</th>
                                                <th>Jumlah</th>
                                                <th>Sudah di nilai</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($penilai_3 as $p3)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $p3['NIK'] }}</td>
                                                    <td>{{ $p3['NAMA'] }}</td>
                                                    <td>{{ $p3['JABATAN'] }}</td>
                                                    <td>{{ $p3['LOKASI'] }}</td>
                                                    <td>{{ $p3['total_dinilai_p3'] }}</td>
                                                    <td>{{ $p3['sudah_dinilai_p3'] }}</td>
                                                    <td>
                                                        <a href="javascript:void(0)"
                                                            onclick="showDetailP3('{{ $p3['NIK'] }}')">
                                                            <span class="badge border border-success text-success">
                                                                Detail
                                                            </span>
                                                        </a>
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
        </div>
    </div>

    <!-- Modal Tambah Indicator Penilaian -->
    <div class="modal fade" id="tambahPenilaianModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Indicator Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="table-responsive">
                        <div class="d-flex justify-content-end mb-2 me-5">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#tambahSubjektifModal">
                                + Tambah Indicator
                            </button>
                        </div>

                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Indicator</th>
                                    <th>Jabatan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($indicator_teams as $indicator_team)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $indicator_team->indicator?->nama }}</td>
                                        <td>{{ $indicator_team->position->name }}</td>
                                        <td>
                                            <span
                                                class="badge border border-success text-success">{{ $indicator_team->indicator?->status ? 'Aktif' : 'Tidak Aktif' }}</span>
                                        </td>
                                        <td>
                                            <button
                                                class="btn btn-sm toggle-status-btn {{ $indicator_team->indicator?->status ? 'btn-danger' : 'btn-success' }}"
                                                data-id="{{ $indicator_team->indicator->id }}"
                                                data-status="{{ $indicator_team->indicator->status }}">
                                                {{ $indicator_team->indicator->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>

                                            <button class="btn btn-sm btn-danger"
                                                data-id="{{ $indicator_team->indicator->id }}" data-action="delete">
                                                Hapus
                                            </button>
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

                    <!-- Tabs -->
                    {{-- <ul class="nav nav-tabs" id="indicatorTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="objektif-tab" data-bs-toggle="tab"
                                data-bs-target="#objektif" type="button" role="tab">
                                Indicator Individu
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="subjektif-tab" data-bs-toggle="tab" data-bs-target="#subjektif"
                                type="button" role="tab">
                                Indicator Divisi
                            </button>
                        </li>
                    </ul> 

                    <!-- Tab Content -->
                    <div class="tab-content pt-3">

                        <!-- TAB 1 : OBJEKTIF -->
                        <div class="tab-pane fade show active" id="objektif" role="tabpanel">

                            <div class="table-responsive">

                                <div class="d-flex justify-content-end mb-2 me-5">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#tambahObjektifModal">
                                        + Tambah Indicator Objektif
                                    </button>
                                </div>

                                <table class="table table-nowrap table-striped table-bordered w-100"
                                    id="alternative-pagination">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Indicator</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($indicator_individuals as $indicator_individual)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $indicator_individual->nama }}</td>
                                                <td>
                                                    <span
                                                        class="badge border border-success text-success">{{ $indicator_individual->status ? 'Aktif' : 'Tidak Aktif' }}</span>
                                                </td>
                                                <td>
                                                    <button
                                                        class="btn btn-sm toggle-status-btn {{ $indicator_individual->status ? 'btn-danger' : 'btn-success' }}"
                                                        data-id="{{ $indicator_individual->id }}"
                                                        data-status="{{ $indicator_individual->status }}">
                                                        {{ $indicator_individual->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!-- TAB 2 : SUBJEKTIF -->
                        <div class="tab-pane fade" id="subjektif" role="tabpanel">

                            <div class="table-responsive">
                                <div class="d-flex justify-content-end mb-2 me-5">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#tambahSubjektifModal">
                                        + Tambah Indicator Subjektif
                                    </button>
                                </div>

                                <table class="table table-bordered table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Indicator</th>
                                            <th>Divisi</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($indicator_teams as $indicator_team)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $indicator_team->indicator->nama }}</td>
                                                <td>{{ $indicator_team->division->name }}</td>
                                                <td>
                                                    <span
                                                        class="badge border border-success text-success">{{ $indicator_team->indicator->status ? 'Aktif' : 'Tidak Aktif' }}</span>
                                                </td>
                                                <td>
                                                    <button
                                                        class="btn btn-sm toggle-status-btn {{ $indicator_team->indicator->status ? 'btn-danger' : 'btn-success' }}"
                                                        data-id="{{ $indicator_team->indicator->id }}"
                                                        data-status="{{ $indicator_team->indicator->status }}">
                                                        {{ $indicator_team->indicator->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>

                    </div>
                    --}}
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Indicator Objektif -->
    <div class="modal fade" id="tambahObjektifModal" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Indicator Objektif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="/dashboard/indicators" method="POST">
                    @csrf

                    <div class="modal-body">
                        <input type="hidden" name="type" value="individu">

                        <div class="mb-3">
                            <label class="form-label">Nama Indicator</label>
                            <input type="text" class="form-control" placeholder="Contoh: Kehadiran" name="nama">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" rows="3" name="keterangan"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Modal Tambah Indicator Subjektif -->
    <div class="modal fade" id="tambahSubjektifModal" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Indicator Subjektif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="/dashboard/performance" method="POST">
                    @csrf

                    <div class="modal-body">
                        {{-- <input type="hidden" name="type" value="team"> --}}

                        <div class="mb-3">
                            <label class="form-label">Nama Indicator</label>
                            <input type="text" class="form-control" placeholder="Contoh: Kehadiran" name="nama">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <select class="form-select" name="position_id">
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">{{ $position->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" rows="3" name="keterangan"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Detail P1 --}}
    <div class="modal fade" id="modalDetailP1" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Penilaian P1</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="detailBodyP1">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail P3 --}}
    <div class="modal fade" id="modalDetailP3" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Penilaian P3</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="detailBodyP3">
                        </tbody>
                    </table>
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

    <script>
        document.addEventListener('click', function(e) {
            // if (!e.target.classList.contains('toggle-status-btn')) return;

            // EDIT DATA 
            if (e.target.classList.contains('toggle-status-btn')) {
                const btn = e.target;
                const id = btn.dataset.id;
                const currentStatus = btn.dataset.status;

                fetch(`/dashboard/indicators/${id}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            status: currentStatus == 1 ? 0 : 1
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        btn.dataset.status = data.status ? 1 : 0;
                        btn.textContent = data.status ? 'Nonaktifkan' : 'Aktifkan';
                        btn.className = 'btn btn-sm toggle-status-btn ' +
                            (data.status ? 'btn-danger' : 'btn-success');

                        const badge = btn.closest('tr').querySelector('.badge');
                        badge.textContent = data.status ? 'Aktif' : 'Tidak Aktif';
                        badge.className = 'badge ' +
                            (data.status ? 'border border-success text-success' :
                                'border border-danger text-danger');
                    });
            }

            // DELETE DATA
            if (e.target.dataset.action === 'delete') {
                const btn = e.target;
                const id = btn.dataset.id;

                if (!confirm('Yakin mau hapus data ini?')) return;

                fetch(`/dashboard/indicators/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // hapus baris tabel
                            btn.closest('tr').remove();
                        } else {
                            alert('Gagal menghapus data');
                        }
                    })
                    .catch(() => alert('Terjadi kesalahan'));
            }
        });

        // Show Modal Detail P1
        function showDetailP1(nik) {
            let url = "{{ route('hrd.performance.detail.p1', ':nik') }}";
            url = url.replace(':nik', encodeURIComponent(nik));
            fetch(`/dashboard/performance/detail-p1/${nik}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    let html = '';
                    data.forEach(item => {
                        let badge = item.status === 'Sudah Dinilai' ?
                            '<span class="badge bg-success">Sudah</span>' :
                            '<span class="badge bg-danger">Belum</span>';
                        html += `
                    <tr>
                        <td>${item.nik}</td>
                        <td>${item.name}</td>
                        <td>${badge}</td>
                    </tr>
                `;
                    });
                    document.getElementById('detailBodyP1').innerHTML = html;
                    new bootstrap.Modal(
                        document.getElementById('modalDetailP1')
                    ).show();
                });
        }

        // Show Modal Detail P3
        function showDetailP3(nik) {
            let url = "{{ route('hrd.performance.detail.p3', ':nik') }}";
            url = url.replace(':nik', encodeURIComponent(nik));
            fetch(`/dashboard/performance/detail-p3/${nik}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    let html = '';
                    data.forEach(item => {
                        let badge = item.status === 'Sudah Dinilai' ?
                            '<span class="badge bg-success">Sudah</span>' :
                            '<span class="badge bg-danger">Belum</span>';
                        html += `
                    <tr>
                        <td>${item.nik}</td>
                        <td>${item.name}</td>
                        <td>${badge}</td>
                    </tr>
                `;
                    });
                    document.getElementById('detailBodyP3').innerHTML = html;
                    new bootstrap.Modal(
                        document.getElementById('modalDetailP3')
                    ).show();
                });
        }
    </script>
@endsection
