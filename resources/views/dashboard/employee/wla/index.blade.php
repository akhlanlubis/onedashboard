@extends('dashboard.partials.layouts.master')

@section('title', 'Work Load Analysis')

@section('title-sub', 'Work Load Analysis')
@section('pagetitle', 'Work Load Analysis')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" task="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">

                            @if (request()->segment(2) == 'wla')
                                <div class="col-6">
                                    <h5 class="card-title mb-0 mt-3">
                                        Work Load Analysis — {{ ucwords(strtolower(Auth::user()->name)) }}
                                    </h5>
                                </div>
                                <div class="col-6">
                                    <div class="row">
                                        @if (Auth::user()->nik === 'FRP - 4548')
                                            <div class="col-9 text-end">
                                                <button class="btn btn-light-info border-info" data-bs-toggle="modal"
                                                    data-bs-target="#modalUpload">
                                                    Unggah File
                                                </button>
                                            </div>

                                            <div class="col-3">
                                                <button class="btn btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#postSingleTask">
                                                    <i class="ri-add-line align-bottom me-1"></i> Tambah Tugas
                                                </button>
                                            </div>
                                        @endif

                                        <div class="col-12 text-end">
                                            <button class="btn btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#postSingleTask">
                                                <i class="ri-add-line align-bottom me-1"></i> Tambah Tugas
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="col-6">
                                    <h5 class="card-title mb-0 mt-3"> Work Load Analysis </h5>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">

                        {{-- NAV TABS --}}
                        <ul class="nav nav-tabs nav-tabs-custom mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#tab-wla-all" role="tab">
                                    <i class="ri-file-list-3-line me-1"></i>
                                    Daftar Workload Analysis
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-wla-today" role="tab">
                                    <i class="ri-calendar-todo-line me-1"></i>
                                    Daftar WLA Hari Ini
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-wla-count" role="tab"
                                    id="tab-wla-count-link">
                                    <i class="ri-calendar-todo-line me-1"></i>
                                    Daftar Perhitungan Durasi WLA
                                </a>
                            </li>
                        </ul>

                        {{-- TAB CONTENT --}}
                        <div class="tab-content">

                            {{-- ================= TAB 1 ================= --}}
                            <div class="tab-pane fade show active" id="tab-wla-all" role="tabpanel">

                                <div class="table-responsive" data-simplebar>
                                    <table class="table table-nowrap table-striped table-bordered w-100 pagination-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Uraian Tugas</th>
                                                <th>PIC</th>
                                                <th>Status Penilaian</th>
                                                <th>Indikator Penilaian</th>
                                                <th>Jenis</th>
                                                <th>Target</th>
                                                <th>KPI</th>
                                                <th>Benchmark</th>
                                                <th>Punishment</th>
                                                <th>Tipe</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($tasks as $task)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $task->uraian_tugas ?? '-' }}</td>
                                                    <td>{{ $task->picUser?->name ?? '-' }}</td>
                                                    <td>
                                                        @if ($task->status_penilaian == 1)
                                                            <span class="badge bg-success-subtle text-success">Di
                                                                Nilai</span>
                                                        @else
                                                            <span class="badge bg-info-subtle text-info">Tidak di
                                                                nilai</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($task->indikator_penilaian == 'waktu')
                                                            <span class="badge bg-success-subtle text-success">Waktu</span>
                                                        @elseif ($task->indikator_penilaian == 'kuantitas')
                                                            <span class="badge bg-info-subtle text-info">Jumlah</span>
                                                        @else
                                                            <span class="badge bg-secondary-subtle text-secondary">Waktu dan
                                                                Jumlah</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($task->jenis == 'H')
                                                            <span class="badge bg-success-subtle text-success">Harian</span>
                                                        @elseif ($task->jenis == 'M')
                                                            <span class="badge bg-info-subtle text-info">Mingguan</span>
                                                        @elseif ($task->jenis == 'B')
                                                            <span
                                                                class="badge bg-warning-subtle text-warning">Bulanan</span>
                                                        @else
                                                            <span
                                                                class="badge bg-secondary-subtle text-secondary">Lainnya</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $task->target ?? '-' }}</td>
                                                    <td>{{ $task->kpi ?? '-' }}</td>
                                                    <td>{{ $task->benchmark ?? '-' }}</td>
                                                    <td>{{ $task->punishment_nominal ?? '-' }}</td>
                                                    <td>{{ $task->type ?? '-' }}</td>
                                                    <td>
                                                        <div class="hstack gap-2">
                                                            <a href="/dashboard/wla_task_templates/{{ $task->id }}"
                                                                class="btn btn-light-success border-success icon-btn-sm"
                                                                data-bs-toggle="tooltip" title="Lihat Detail">
                                                                <i class="ri-eye-line"></i>
                                                            </a>

                                                            <a href="javascript:void(0)"
                                                                class="btn btn-light-warning border-warning icon-btn-sm btn-edit-task"
                                                                data-bs-toggle="modal" data-bs-target="#modalEditTask"
                                                                data-id="{{ $task->id }}"
                                                                data-uraian="{{ $task->uraian_tugas }}"
                                                                data-jenis="{{ $task->jenis }}"
                                                                data-pic="{{ $task->pic_user_id }}"
                                                                data-target="{{ $task->target }}"
                                                                data-kpi="{{ $task->kpi }}"
                                                                data-benchmark="{{ $task->benchmark }}"
                                                                data-punishment="{{ $task->punishment_nominal }}"
                                                                data-type="{{ $task->type }}"
                                                                data-durasi="{{ $task->durasi_waktu }}"
                                                                data-frekuensi="{{ $task->frekuensi }}"
                                                                data-satuan_durasi="{{ $task->satuan_durasi }}"
                                                                data-ketentuan="{{ $task->ketentuan }}"
                                                                data-status-penilaian="{{ $task->status_penilaian }}"
                                                                data-indikator-penilaian="{{ $task->indikator_penilaian }}">
                                                                <i class="bi bi-pen"></i>
                                                            </a>

                                                            {{-- <form action="/dashboard/wla_task_templates/{{ $task->id }}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-light-danger border-danger icon-btn-sm"
                                                                    data-bs-toggle="tooltip" title="Hapus">
                                                                    <i class="ri-delete-bin-line"></i>
                                                                </button>
                                                            </form> --}}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center text-muted">
                                                        Tidak ada data Workload Analysis
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            {{-- ================= TAB 2 ================= --}}
                            <div class="tab-pane fade" id="tab-wla-today" role="tabpanel">

                                <div class="alert alert-info">
                                    <i class="ri-information-line me-1"></i>
                                    Menampilkan daftar WLA yang aktif <strong>hari ini</strong>
                                </div>

                                <div class="table-responsive" data-simplebar>
                                    <table class="table table-nowrap table-striped table-bordered w-100 pagination-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Uraian Tugas</th>
                                                <th>PIC</th>
                                                <th>Target</th>
                                                <th>KPI</th>
                                                <th>Benchmark</th>
                                                <th>Jenis</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($wla_task_today as $task)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $task->aktivitas }}</td>
                                                    <td>{{ $task->picUser?->name ?? '-' }}</td>
                                                    <td>{{ $task->wlaTaskTemplate?->target ?? $task->target }}</td>
                                                    <td>{{ $task->wlaTaskTemplate?->kpi ?? $task->kpi }}</td>
                                                    <td>{{ $task->wlaTaskTemplate?->benchmark ?? $task->benchmark }}</td>
                                                    <td>{{ $task->wlaTaskTemplate?->jenis ?? 'H' }}</td>
                                                    <td><span
                                                            class="badge bg-success-subtle text-success">{{ $task->status }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted">
                                                        Belum ada data WLA hari ini
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            {{-- ================= TAB 3 ================= --}}
                            <div class="tab-pane fade" id="tab-wla-count" role="tabpanel">

                                <form method="GET" action="{{ url()->current() }}" class="row g-2 mb-3">
                                    <input type="hidden" name="tab" value="wla-count">
                                    <div class="row g-2 mb-3">
                                        <!-- Filter Posisi -->
                                        <div class="col-md-3">
                                            <label class="form-label">Posisi</label>
                                            <select name="position_id" class="filer-lokasi" id="filter-position">
                                                <option value="">SEMUA POSISI</option>
                                                @foreach ($positions as $position)
                                                    <option value="{{ $position->id }}"
                                                        {{ request('position_id') == $position->id ? 'selected' : '' }}>
                                                        {{ $position->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Filter Tanggal -->
                                        <div class="col-md-3">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input type="date" id="start_date" name="start_date" class="form-control"
                                                value="{{ request('start_date', now()->format('Y-m-d')) }}">
                                        </div>

                                        <div class="col-md-3">
                                            <label for="end_date" class="form-label">End Date</label>
                                            <input type="date" id="end_date" name="end_date" class="form-control"
                                                value="{{ request('end_date', now()->format('Y-m-d')) }}">
                                        </div>

                                        <!-- Tombol -->
                                        <div class="col-md-3 d-flex gap-2">
                                            <button type="submit" id="btnShow" class="btn btn-primary">
                                                <i class="ri-filter-line me-1"></i>
                                                Tampilkan
                                            </button>
                                            <button id="btnExport" class="btn btn-success">
                                                <i class="bi bi-file-earmark-excel me-2"></i>
                                                Export Excel
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive" data-simplebar>
                                    <table id="myTable"
                                        class="table table-nowrap table-striped table-bordered w-100 pagination-table3">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 5%;">#</th>
                                                <th>Nama Karyawan</th>
                                                <th>Jabatan</th>
                                                <th>Lokasi</th>
                                                <th>Waktu yang dihabiskan</th>
                                                <th class="text-center" style="width: 10%;">Aksi</th>
                                                <th class="text-center" style="width: 10%;">
                                                    <input type="checkbox" id="select-all" class="form-check-input">
                                                    <label for="select-all">
                                                        Select All
                                                    </label>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($durasiPerUser as $userId => $totalMenit)
                                                <tr>
                                                    <td class="text-center" style="width: 5%;">{{ $loop->iteration }}
                                                    </td>
                                                    <td>{{ $users[$userId]->name ?? 'Unknown' }}</td>
                                                    <td>{{ $users[$userId]->employee?->JABATAN ?? 'Unknown' }}</td>
                                                    <td>{{ $users[$userId]->employee->BAGIAN ?? 'Unknown' }}</td>

                                                    <td>{{ number_format($totalMenit, 2) ?? '-' }} menit</td>
                                                    <td class="text-center" style="width: 10%;">
                                                        <a href="{{ route('wla.task.detail', [
                                                            'userId' => $userId,
                                                            'start_date' => request('start_date'),
                                                            'end_date' => request('end_date'),
                                                        ]) }}"
                                                            class="btn btn-sm btn-primary">
                                                            Detail
                                                        </a>
                                                    </td>

                                                    <td class="text-center" style="width: 10%;">
                                                        <input class="form-check-input row-check" type="checkbox"
                                                            data-user-id="{{ $userId }}"
                                                            data-nik="{{ $users[$userId]->nik ?? '' }}"
                                                            data-name="{{ $users[$userId]->name ?? '' }}">
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">
                                                        Belum ada data
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <div id="task-detail-container" style="display:none;"></div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Modal Upload -->
        <div class="modal fade" id="modalUpload" tabindex="-1" aria-labelledby="modalUploadLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-light" id="modalUploadLabel">Unggah File Work Load Analysis</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('wla.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Pilih File</label>
                                <input type="file" name="file" class="form-control" required
                                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                                <small class="text-muted">Tipe file yang diperbolehkan: Excel atau CSV.</small>

                                <small class="text-muted">Unduh contoh <a
                                        href="{{ asset('assets/files/templates_wla.xlsx') }}">disini!</a></small>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary text-white">Unggah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Post Single Post -->
        <div class="modal fade" id="postSingleTask" tabindex="-1" aria-labelledby="postSingleTaskLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-light" id="postSingleTaskLabel">Tambah Tugas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="/dashboard/wla_tasks" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">

                                <!-- Uraian Tugas -->
                                <div class="col-md-12">
                                    <label for="uraian_tugas" class="form-label">Uraian Tugas</label>
                                    <input type="text" class="form-control" id="uraian_tugas" name="uraian_tugas"
                                        required>
                                </div>

                                <!-- Jenis -->
                                <div class="col-md-6">
                                    <label for="jenis" class="form-label">Jenis Tugas</label>
                                    <select class="form-select" name="jenis" id="jenis">
                                        <option value="">Pilih</option>
                                        <option value="H">Harian</option>
                                        <option value="M">Mingguan</option>
                                        <option value="B">Bulanan</option>
                                        <option value="T">Tambahan</option>
                                    </select>
                                </div>

                                <!-- PIC -->
                                <div class="col-md-6">
                                    <label for="pic_user_id" class="form-label">PIC</label>
                                    <select class="form-select" name="pic_user_id" id="pic_user_id">
                                        <option value="">Pilih</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->user->id }}">
                                                {{ $employee->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Tanggal Mulai -->
                                <div class="col-md-6">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                    <input type="datetime-local" class="form-control" id="tanggal_mulai"
                                        name="tanggal_mulai">
                                </div>

                                <!-- Target -->
                                <div class="col-md-6">
                                    <label for="target" class="form-label">Target</label>
                                    <input type="datetime-local" class="form-control" id="target" name="target">
                                </div>

                                <!-- KPI -->
                                <div class="col-md-6">
                                    <label for="kpi" class="form-label">KPI</label>
                                    <input type="datetime-local" class="form-control" id="kpi" name="kpi">
                                </div>

                                <!-- Benchmark -->
                                <div class="col-md-6">
                                    <label for="benchmark" class="form-label">Benchmark</label>
                                    <input type="datetime-local" class="form-control" id="benchmark" name="benchmark">
                                </div>

                                <!-- Deskripsi -->
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                </div>

                                <!-- Penilai 1 -->
                                <div class="col-md-6">
                                    <label for="penilai_1" class="form-label">Penilai 1</label>
                                    <select class="form-select filer-lokasi" name="penilai_1" id="penilai_1">
                                        <option value="">Pilih</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->user->nik }}">
                                                {{ $employee->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Penilai 3 -->
                                <div class="col-md-6">
                                    <label for="penilai_3" class="form-label">Penilai 3</label>
                                    <select class="form-select filer-lokasi" name="penilai_3" id="penilai_3">
                                        <option value="">Pilih</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->user->nik }}">
                                                {{ $employee->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary text-white">
                                Simpan Tugas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Task -->
        <div class="modal fade" id="modalEditTask" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title text-dark">Edit Tugas WLA</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form id="formEditTask" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label">Uraian Tugas</label>
                                    <input type="text" name="uraian_tugas" id="edit_uraian" class="form-control"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status Penilaian</label>
                                    <select name="status_penilaian" id="edit_status_penilaian" class="form-select">
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Indikator Penilaian</label>
                                    <select name="indikator_penilaian" id="edit_indikator_penilaian" class="form-select">
                                        <option value="waktu">Waktu</option>
                                        <option value="kuantitas">Jumlah</option>
                                        <option value="waktu_kuantitas">Waktu dan Jumlah</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jenis</label>
                                    <select name="jenis" id="edit_jenis" class="form-select">
                                        <option value="H">Harian</option>
                                        <option value="M">Mingguan</option>
                                        <option value="B">Bulanan</option>
                                        <option value="T">Tambahan</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">PIC</label>
                                    <select name="pic_user_id" id="edit_pic" class="form-select filer-lokasi">
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->user->id }}">
                                                {{ $employee->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Target</label>
                                    <input type="text" name="target" id="edit_target" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">KPI</label>
                                    <input type="text" name="kpi" id="edit_kpi" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Benchmark</label>
                                    <input type="text" name="benchmark" id="edit_benchmark" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Punishment</label>
                                    <input type="number" step="0.01" name="punishment_nominal" id="edit_punishment"
                                        class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Tipe</label>
                                    <select name="type" id="edit_type" class="form-select">
                                        <option value="kantor">Kantor</option>
                                        <option value="lapangan">Lapangan</option>
                                    </select>
                                </div>

                                <!-- DURASI -->
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Durasi Waktu</label>
                                        <input type="number" name="durasi_waktu" class="form-control"
                                            id="edit_durasi_waktu">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Satuan Durasi</label>
                                        <input type="text" name="satuan_durasi" class="form-control"
                                            id="edit_satuan_durasi">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Frekuensi</label>
                                        <input type="number" name="frekuensi" class="form-control" id="edit_frekuensi">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Ketentuan</label>
                                        <textarea name="ketentuan" class="form-control" rows="3" id="edit_ketentuan"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-warning">
                                Update Tugas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>

    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script>
        let currentRow = null;

        $(document).on('click', '.btn-edit-task', function() {

            currentRow = $(this).closest('tr'); // 🔥 simpan row

            let id = $(this).data('id');

            $('#edit_uraian').val($(this).data('uraian'));
            $('#edit_jenis').val($(this).data('jenis'));
            $('#edit_pic').val($(this).data('pic'));
            $('#edit_target').val($(this).data('target'));
            $('#edit_kpi').val($(this).data('kpi'));
            $('#edit_benchmark').val($(this).data('benchmark'));
            $('#edit_punishment').val($(this).data('punishment'));
            $('#edit_type').val($(this).data('type'));
            $('#edit_durasi_waktu').val($(this).data('durasi'));
            $('#edit_satuan_durasi').val($(this).data('satuan_durasi'));
            $('#edit_frekuensi').val($(this).data('frekuensi'));
            $('#edit_ketentuan').val($(this).data('ketentuan'));
            $('#edit_status_penilaian').val($(this).data('status-penilaian'));
            $('#edit_indikator_penilaian').val($(this).data('indikator-penilaian'));

            $('#formEditTask').attr(
                'action',
                `/dashboard/wla_task_templates/${id}`
            );
        });

        $(document).on('submit', '#formEditTask', function(e) {
            e.preventDefault();

            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                method: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function(res) {

                    // =============================
                    // UPDATE TD LANGSUNG 🔥
                    // =============================
                    currentRow.find('td:eq(1)').text($('#edit_uraian').val());

                    // Status Penilaian
                    let status = $('#edit_status_penilaian').val();
                    currentRow.find('td:eq(3)').html(
                        status == 1 ?
                        '<span class="badge bg-success-subtle text-success">Di Nilai</span>' :
                        '<span class="badge bg-info-subtle text-info">Tidak di nilai</span>'
                    );

                    // Indikator Penilaian
                    let indikator = $('#edit_indikator_penilaian').val();
                    let indikatorHtml =
                        '<span class="badge bg-secondary-subtle text-secondary">-</span>';

                    if (indikator === 'waktu') {
                        indikatorHtml =
                            '<span class="badge bg-success-subtle text-success">Waktu</span>';
                    } else if (indikator === 'kuantitas') {
                        indikatorHtml = '<span class="badge bg-info-subtle text-info">Jumlah</span>';
                    } else if (indikator === 'waktu_kuantitas') {
                        indikatorHtml =
                            '<span class="badge bg-secondary-subtle text-secondary">Waktu dan Jumlah</span>';
                    }

                    currentRow.find('td:eq(4)').html(indikatorHtml);

                    // Jenis
                    let jenisMap = {
                        H: 'Harian',
                        M: 'Mingguan',
                        B: 'Bulanan',
                        T: 'Lainnya'
                    };

                    let jenis = $('#edit_jenis').val();
                    currentRow.find('td:eq(5)').html(
                        `<span class="badge bg-success-subtle text-success">${jenisMap[jenis]}</span>`
                    );

                    // Target & KPI
                    currentRow.find('td:eq(6)').text($('#edit_target').val() || '-');
                    currentRow.find('td:eq(7)').text($('#edit_kpi').val() || '-');
                    currentRow.find('td:eq(8)').text($('#edit_benchmark').val() || '-');
                    currentRow.find('td:eq(9)').text($('#edit_punishment').val() || '-');
                    currentRow.find('td:eq(10)').text($('#edit_type').val() || '-');

                    // =============================
                    // TUTUP MODAL
                    // =============================
                    $('#modalEditTask').modal('hide');
                    toastr.success('Data berhasil diupdate');
                },
                error: function() {
                    toastr.error('Gagal update data');
                }
            });
        });

        const taskContainer = document.getElementById('task-detail-container');
        document.querySelectorAll(".row-check").forEach(function(checkbox) {
            checkbox.addEventListener("change", function() {
                const userId = this.dataset.userId;
                const namaUser = this.dataset.name;

                // Ambil tanggal dari input
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;

                const url =
                    `/dashboard/wla/task-detail/${userId}?start_date=${startDate}&end_date=${endDate}`;
                console.log("Fetch URL:", url);
                fetch(url)
                    .then(resp => resp.json())
                    .then(detail => {
                        console.log(`Detail tasks for ${namaUser}:`, detail);
                        if (taskContainer) {
                            taskContainer.innerHTML += `
                        <h4>${namaUser}</h4>
                        <pre>${JSON.stringify(detail.tasks, null, 2)}</pre>
                    `;
                        }
                    })
                    .catch(err => console.error("Error AJAX:", err));
            });
        });

        // Kirim Data User yang Dipilih
        function sendSelectedData() {
            let selectedData = [];
            document.querySelectorAll(".row-check:checked").forEach(function(checkbox) {
                selectedData.push({
                    user_id: checkbox.dataset.userId,
                    nik: checkbox.dataset.nik,
                    name: checkbox.dataset.name
                });
            });

            const jsonData = JSON.stringify(selectedData);
            console.log("Kirim ke server:", jsonData);
            fetch("{{ route('wla.index.selected') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: jsonData
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Response:", data);
                    selectedData.forEach(user => {
                        fetch(`{{ url('/task-detail') }}/${user.user_id}`)
                            .then(resp => resp.json())
                            .then(detail => {
                                console.log(`Detail tasks for ${user.name}:`, detail);
                                if (taskContainer) {
                                    taskContainer.style.display = 'block';
                                    taskContainer.innerHTML += `
                                <h4>${user.name}</h4>
                                <pre>${JSON.stringify(detail.tasks, null, 2)}</pre>
                            `;
                                }
                            })
                            .catch(err => console.error("Error detail:", err));
                    });
                })
                .catch(error => console.error("Error:", error));
        }

        document.getElementById('btnExport')?.addEventListener('click', function(e) {
            e.preventDefault(); // penting supaya tidak submit GET form

            const selectedUsers = Array.from(
                document.querySelectorAll('.row-check:checked')
            ).map(cb => cb.dataset.userId);

            if (selectedUsers.length === 0) {
                alert('Pilih minimal 1 user untuk dapat melakukan export');
                return;
            }

            // DIUBAH
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('wla.export.selected') }}";
            form.target = '_blank';

            // CSRF
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = "{{ csrf_token() }}";
            form.appendChild(csrf);

            // Users
            selectedUsers.forEach(userId => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'users[]';
                input.value = userId;
                form.appendChild(input);
            });

            // Start Date  -> DIUBAH
            const inputStart = document.createElement('input');
            inputStart.type = 'hidden';
            inputStart.name = 'start_date';
            inputStart.value = document.getElementById('start_date').value;
            form.appendChild(inputStart);

            // End Date     -> DIUBAH
            const inputEnd = document.createElement('input');
            inputEnd.type = 'hidden';
            inputEnd.name = 'end_date';
            inputEnd.value = document.getElementById('end_date').value;
            form.appendChild(inputEnd);

            document.body.appendChild(form);
            form.submit();
            form.remove();
        });


        // Select All
        const selectAll = document.getElementById('select-all');
        selectAll?.addEventListener('change', function(e) {
            const isChecked = e.target.checked;
            document.querySelectorAll('.row-check').forEach(function(cb) {
                cb.checked = isChecked;
            });
        });

        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('row-check')) return;
            const total = document.querySelectorAll('.row-check').length;
            const checked = document.querySelectorAll('.row-check:checked').length;
            if (!e.target.checked) {
                selectAll.checked = false;
            } else if (total === checked) {
                selectAll.checked = true;
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            const params = new URLSearchParams(window.location.search);
            const activeTab = params.get('tab');

            if (activeTab === 'wla-count') {
                const triggerEl = document.querySelector('#tab-wla-count-link');
                if (triggerEl) {
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        });

        document.getElementById('btnShow')?.addEventListener('click', function() {
            const positionId = document.getElementById('filter-position').value;
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            let url = new URL(window.location.href);
            url.searchParams.set('position_id', positionId);
            url.searchParams.set('start_date', startDate);
            url.searchParams.set('end_date', endDate);

            window.location.href = url.toString();
        });
    </script>

@endsection
