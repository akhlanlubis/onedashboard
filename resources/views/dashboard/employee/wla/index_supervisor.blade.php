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

                        <div class="table-responsive" data-simplebar>
                            <table id="alternative-pagination"
                                class="table table-nowrap table-striped table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Uraian Tugas</th>
                                        <th>Tanggal Pengerjaan</th>
                                        <th>PIC</th>
                                        <th>Jenis</th>
                                        <th>Target</th>
                                        <th>KPI</th>
                                        <th>Benchmark</th>
                                        <th>Status Penilaian</th>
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
                                            <td>{{ $task->submitted_at ?? optional($task->assessments?->sortByDesc('created_at')->first())->created_at }}</td>
                                            <td>{{ $task->picUser?->name ?? '-' }}</td>
                                            <td>
                                                @if ($task->wlaTaskTemplate?->jenis == 'H')
                                                    <span class="badge bg-success-subtle text-success">Harian</span>
                                                @elseif ($task->wlaTaskTemplate?->jenis == 'M')
                                                    <span class="badge bg-info-subtle text-info">Mingguan</span>
                                                @elseif ($task->wlaTaskTemplate?->jenis == 'B')
                                                    <span class="badge bg-warning-subtle text-warning">Bulanan</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary">Lainnya</span>
                                                @endif
                                            </td>
                                            <td>{{ $task->wlaTaskTemplate?->target ?? $task->target ?? '-' }}</td>
                                            <td>{{ $task->wlaTaskTemplate?->kpi ?? $task->kpi ?? '-' }}</td>
                                            <td>{{ $task->wlaTaskTemplate?->benchmark ?? $task->benchmark ?? '-' }}</td>
                                            <td>
                                                @if ($task->status == 'progress')
                                                    <span class="badge bg-secondary-subtle text-secondary">Sedang diperiksa</span>
                                                @elseif ($task->status == 'reject')
                                                    <span class="badge bg-danger-subtle text-danger">Di tolak</span>
                                                @elseif ($task->status == 'done')
                                                    <span class="badge bg-success-subtle text-success">Selesai</span>
                                                @endif
                                            </td>
                                            <td>{{ $task->punishment_nominal ?? '-' }}</td>
                                            <td>{{ $task->type ?? '-' }}</td>
                                            <td>
                                                <div class="hstack gap-2">
                                                    <a href="{{ route('task_assessment.show', $task->id) }}"
                                                        class="btn btn-light-success border-success icon-btn-sm"
                                                        data-bs-toggle="tooltip" title="Lihat Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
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
@endsection
