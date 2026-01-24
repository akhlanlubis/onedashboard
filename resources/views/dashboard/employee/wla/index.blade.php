@extends('dashboard.partials.layouts.master')

@section('title', 'Work Load Analysis')

@section('title-sub', 'Work Load Analysis')
@section('pagetitle', 'Work Load Analysis')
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
                                        <div class="col-10 text-end ">
                                            <button class="btn btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#postSingleTask">
                                                <i class="ri-add-line align-bottom me-1"></i> Tambah Tugas
                                            </button>
                                        </div>

                                        <div class="col-2">
                                            <button class="btn btn-light-info border-info" data-bs-toggle="modal"
                                                data-bs-target="#modalUpload">
                                                Unggah File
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
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-wla-today" role="tab">
                                    <i class="ri-calendar-todo-line me-1"></i>
                                    Daftar WLA Hari Ini
                                </a>
                            </li>
                        </ul>

                        {{-- TAB CONTENT --}}
                        <div class="tab-content">

                            {{-- ================= TAB 1 ================= --}}
                            <div class="tab-pane fade show active" id="tab-wla-all" role="tabpanel">

                                {{-- ===== ISI LAMA PINDAH KE SINI ===== --}}
                                <div class="table-responsive" data-simplebar>
                                    <table id="alternative-pagination"
                                        class="table table-nowrap table-striped table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Uraian Tugas</th>
                                                <th>PIC</th>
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
                                                    <td>{{ $task->uraian_tugas ?? $task->aktivitas }}</td>
                                                    <td>{{ $task->picUser?->name ?? '-' }}</td>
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
                                                                data-ketentuan="{{ $task->ketentuan }}">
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
                                                    <td colspan="10" class="text-center text-muted">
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
                                    <table class="table table-nowrap table-striped table-bordered w-100"
                                        id="alternative-pagination_task">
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
                                                    <td colspan="7" class="text-center text-muted">
                                                        Belum ada data WLA hari ini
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
                                    <select class="form-select" name="penilai_1" id="penilai_1">
                                        <option value="">Pilih</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->NIK }}">
                                                {{ $employee->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Penilai 3 -->
                                <div class="col-md-6">
                                    <label for="penilai_3" class="form-label">Penilai 3</label>
                                    <select class="form-select" name="penilai_3" id="penilai_3">
                                        <option value="">Pilih</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->NIK }}">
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
                                    <select name="pic_user_id" id="edit_pic" class="form-select">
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

    <script>
        $(document).on('click', '.btn-edit-task', function() {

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

            // set action form
            $('#formEditTask').attr(
                'action',
                `/dashboard/wla_task_templates/${id}`
            );
        });
    </script>

@endsection
