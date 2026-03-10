@extends('dashboard.partials.layouts.master')

@section('title', 'Detail WLA Task')

@section('title-sub', 'Pages')
@section('pagetitle', 'Detail WLA Task')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.bubble.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">

    <style>
        .excel-container {
            max-height: 650px;
            overflow-y: auto;
            /* scroll vertikal */
            overflow-x: auto;
            /* scroll horizontal */
            white-space: nowrap;
            /* biar kolom tidak dipaksa mengecil */
            padding-bottom: 10px;
        }

        .excel-preview table {
            border-collapse: collapse;
        }

        .excel-preview th,
        .excel-preview td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 14px;
            vertical-align: top;
            white-space: normal;
            word-wrap: break-word;
        }

        .excel-preview tr:nth-child(even) {
            background-color: #fafafa;
        }

        .excel-preview th {
            background: #f1f1f1;
            font-weight: 600;
        }

        #timerDisplay {
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-7">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h4 class="fs-18 fw-semibold mb-4">📌 Detail WLA {{ $wla_task->picUser->name }}</h4>

                        <table class="table table-borderless mb-4">
                            <tbody>
                                <tr>
                                    <th class="text-muted col-3">Uraian Tugas</th>
                                    <td class="fw-semibold">{{ $wla_task->aktivitas }}</td>
                                </tr>

                                @if ($wla_task->wlaTaskTemplate)
                                    <tr>
                                        <th class="text-muted">Jenis</th>
                                        <td>
                                            @if ($wla_task->wlaTaskTemplate->jenis == 'H')
                                                <span class="badge bg-primary">Harian</span>
                                            @elseif ($wla_task->wlaTaskTemplate->jenis == 'M')
                                                <span class="badge bg-info">Mingguan</span>
                                            @elseif ($wla_task->wlaTaskTemplate->jenis == 'B')
                                                <span class="badge bg-warning">Bulanan</span>
                                            @else
                                                <span class="badge bg-secondary">Tidak diketahui</span>
                                            @endif
                                        </td>
                                    </tr>

                                    @if ($wla_task->wlaTaskTemplate->type == 'kantor')
                                        <tr>
                                            <th class="text-muted">Dokumen Hasil</th>
                                            <td>{{ $wla_task->wlaTaskTemplate->dokumen_hasil }}</td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted">Target</th>
                                            <td>
                                                <span
                                                    class="badge bg-success">{{ $wla_task->wlaTaskTemplate->target }}</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted">KPI</th>
                                            <td>
                                                <span
                                                    class="badge bg-secondary">{{ $wla_task->wlaTaskTemplate->kpi }}</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted">Benchmark</th>
                                            <td>
                                                <span
                                                    class="badge bg-warning">{{ $wla_task->wlaTaskTemplate->benchmark }}</span>
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th class="text-muted">Ketentuan</th>
                                            <td>{{ $wla_task->wlaTaskTemplate->ketentuan }}</td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <th class="text-muted">Atasan Langsung</th>
                                        <td>{{ $wla_task->wlaTaskTemplate?->superiorPosition?->name ?? '-' }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <th class="text-muted">Jenis</th>
                                        <td>
                                            <span class="badge bg-secondary">Harian</span>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <th class="text-muted">Evaluasi</th>
                                    <td>{{ $wla_task->catatan ?? '-' }}</td>
                                </tr>

                                @if (!$wla_task->wlaTaskTemplate)
                                    <tr>
                                        <th class="text-muted">Target</th>
                                        <td>
                                            <span class="badge bg-success">{{ $wla_task->target }}</span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="text-muted">KPI</th>
                                        <td>
                                            <span class="badge bg-secondary">{{ $wla_task->kpi }}</span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="text-muted">Benchmark</th>
                                        <td>
                                            <span class="badge bg-warning">{{ $wla_task->benchmark }}</span>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <th class="text-muted">Status</th>
                                    <td>
                                        @if ($wla_task->status == 'todo')
                                            <span class="badge bg-danger">To Do</span>
                                        @elseif($wla_task->status == 'progress')
                                            <span class="badge bg-warning text-light">In Progress</span>
                                        @elseif($wla_task->status == 'done')
                                            <span class="badge bg-success">Done</span>
                                        @elseif($wla_task->status == 'reject')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">Unknown</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="row">
                    {{-- @if (!$wla_task->wlaTaskTime || ($wla_task->wlaTaskTime && $wla_task->wlaTaskTime->status !== 'finished')) --}}
                    @if ($wla_task->status == 'todo')
                        <div class="col-12">
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-body text-center">
                                    <h5 class="fw-semibold mb-2">⏱️ Waktu Pengerjaan Tugas</h5>

                                    <div id="timerDisplay" class="display-5 fw-bold text-primary my-3">
                                        00:00:00
                                    </div>

                                    <div class="d-flex justify-content-center gap-2">
                                        <button id="startBtn" class="btn btn-success px-4">▶ Start</button>
                                        <button id="pauseBtn" class="btn btn-secondary px-4" disabled>⏸ Pause</button>
                                        <button id="stopBtn" class="btn btn-warning px-4" disabled>■ Stop</button>
                                    </div>

                                    <p class="text-muted mt-3 mb-0" style="font-size: 13px">
                                        Waktu dihitung otomatis sejak tombol <b>Start</b> ditekan
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-semibold">📂 Pengumpulan Tugas</h5>
                                <hr>

                                @if ($wla_task->status != 'todo')
                                    @if ($wla_task->submissions && $wla_task->submissions->count() > 0)
                                        @if ($wla_task->status == 'reject')
                                            <p class="mb-1 text-danger">
                                                ❌ Tugas ditolak. Silakan unggah ulang tugas Anda.
                                            </p>

                                            <form
                                                action="{{ route('wla.task.submission.update', $wla_task->submissions->first()->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <label for="files">Upload File Pengumpulan</label>
                                                <input type="file" name="file" multiple class="form-control">

                                                <button type="submit" class="btn btn-primary mt-3">
                                                    🚀 Kumpulkan Tugas
                                                </button>
                                            </form>

                                            <hr>

                                            @if ($wla_task->catatan != null)
                                                <div class="mt-3">
                                                    <h6 class="fw-semibold">Catatan</h6>
                                                    <p class="text-muted">
                                                        {{ $wla_task->catatan }}
                                                    </p>
                                                </div>
                                            @endif

                                            <hr>
                                            <p>File Yang Sudah Dikumpulkan</p>
                                            @foreach ($wla_task->submissions as $submission)
                                                <div class="mb-2">
                                                    📎 <a href="#" class="previewFile"
                                                        data-file="{{ asset('storage/' . $submission->file) }}">
                                                        {{ $submission->filename ?? basename($submission->file) }}
                                                    </a>

                                                    <span class="text-muted">({{ $submission->created_at }})</span>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="mb-1 fw-bold text-success">
                                                ✔ Tugas telah dikumpulkan
                                            </p>

                                            <p class="mb-2 text-dark">
                                                Anda masih dapat menambahkan file pendukung jika diperlukan.
                                            </p>

                                            <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal"
                                                data-bs-target="#addFileModal">
                                                + Tambah File
                                            </button>

                                            <div class="modal fade" id="addFileModal" tabindex="-1"
                                                aria-labelledby="addFileModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="addFileModalLabel">
                                                                Tambah File Baru
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form
                                                            action="{{ route('performance_management.task.submission.store', $wla_task->id) }}"
                                                            method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Upload File</label>
                                                                    <input type="file" name="file"
                                                                        class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-success">
                                                                    Simpan
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            @foreach ($wla_task->submissions as $submission)
                                                <div class="p-3 mb-3 border rounded bg-light position-relative">

                                                    {{-- Tampilkan tanggal --}}
                                                    <small class="text-muted d-block mb-2">
                                                        Dikirim:
                                                        {{ \Carbon\Carbon::parse($submission->created_at)->locale('id')->translatedFormat('d F Y, H:i') }}
                                                    </small>

                                                    {{-- Jika file dokumen --}}
                                                    @if ($submission->file)
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            @php
                                                                $ext = strtolower(
                                                                    pathinfo($submission->file, PATHINFO_EXTENSION),
                                                                );
                                                            @endphp

                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                                <div class="text-truncate">
                                                                    📎
                                                                    <a href="#" class="previewFile fw-semibold"
                                                                        data-file="{{ asset('storage/' . $submission->file) }}">
                                                                        {{ $submission->filename ?? basename($submission->file) }}
                                                                    </a>
                                                                </div>
                                                            @else
                                                                <div class="text-truncate">
                                                                    📎
                                                                    <a href="{{ asset('storage/' . $submission->file) }}"
                                                                        class="fw-semibold">
                                                                        {{ $submission->filename ?? basename($submission->file) }}
                                                                    </a>
                                                                </div>
                                                            @endif

                                                            <div class="d-flex align-items-center">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-primary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#editFileModal-{{ $submission->id }}"
                                                                    title="Edit File">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                                <form
                                                                    action="{{ route('performance_management.task.submission.deleteFile', [$wla_task->id, $submission->id]) }}"
                                                                    method="POST" class="ms-1"
                                                                    onsubmit="return confirm('Yakin ingin menghapus file: {{ $submission->filename ?? basename($submission->file) }} ?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Hapus File">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        <div class="modal fade" id="editFileModal-{{ $submission->id }}"
                                                            tabindex="-1"
                                                            aria-labelledby="editFileModalLabel-{{ $submission->id }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="editFileModalLabel-{{ $submission->id }}">
                                                                            Edit File
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"></button>
                                                                    </div>
                                                                    <form
                                                                        action="{{ route('performance_management.task.submission.updateFile', [$wla_task->id, $submission->id]) }}"
                                                                        method="POST" enctype="multipart/form-data">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <div class="modal-body">
                                                                            <div class="mb-3">
                                                                                <label class="form-label">Upload File
                                                                                    Baru</label>
                                                                                <input type="file" name="file"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">Batal</button>
                                                                            <button type="submit"
                                                                                class="btn btn-success">
                                                                                Update File
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        {{-- Jika foto --}}
                                                        <div class="d-flex flex-wrap gap-3">

                                                            @foreach (['before_photo' => 'Before', 'process_photo' => 'Process', 'after_photo' => 'After'] as $field => $label)
                                                                @if (!empty($submission->$field))
                                                                    <div class="text-center">
                                                                        <a href="#" class="previewFile d-block"
                                                                            data-file="{{ asset('storage/' . $submission->$field) }}">
                                                                            <img src="{{ asset('storage/' . $submission->$field) }}"
                                                                                class="img-thumbnail"
                                                                                style="width: 90px; height: 90px; object-fit: cover;">
                                                                        </a>
                                                                        <small
                                                                            class="text-muted">{{ $label }}</small>
                                                                    </div>
                                                                @endif
                                                            @endforeach

                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        @endif
                                    @elseif ($wla_task->submissions->isEmpty() && $wla_task->status == 'reject')
                                        @if ($wla_task->status == 'reject')
                                            <p class="mb-1 text-danger">
                                                ❌ Tugas ditolak. Silakan unggah ulang tugas Anda.
                                            </p>

                                            <form action="/dashboard/wla_task_submissions" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                                <input type="hidden" name="wla_task_id" value="{{ $wla_task->id }}">
                                                <input type="hidden" name="submitted_at" value="{{ now() }}">

                                                <label for="files">Upload File Pengumpulan</label>
                                                <input type="file" name="file[]" multiple class="form-control">

                                                <button type="submit" class="btn btn-primary mt-3">
                                                    🚀 Kumpulkan Tugas
                                                </button>
                                            </form>

                                            <hr>

                                            @if ($wla_task->catatan != null)
                                                <div class="mt-3">
                                                    <h6 class="fw-semibold">Catatan</h6>
                                                    <p class="text-muted">
                                                        {{ $wla_task->catatan }}
                                                    </p>
                                                </div>
                                            @endif
                                        @else
                                            <p class="mb-1 fw-bold text-success">
                                                ✔ Tugas telah dikumpulkan
                                            </p>

                                            <p class="mb-2 text-dark">
                                                Anda masih dapat menambahkan file pendukung jika diperlukan.
                                            </p>

                                            <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal"
                                                data-bs-target="#addFileModal">
                                                + Tambah File
                                            </button>

                                            <div class="modal fade" id="addFileModal" tabindex="-1"
                                                aria-labelledby="addFileModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="addFileModalLabel">
                                                                Tambah File Baru
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form
                                                            action="{{ route('performance_management.task.submission.store', $wla_task->id) }}"
                                                            method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Upload File</label>
                                                                    <input type="file" name="file"
                                                                        class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-success">
                                                                    Simpan
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @elseif ($wla_task->submissions->isEmpty() && $wla_task->status == 'progress')
                                        <p class="mb-1 text-success">
                                            Tugas sudah selesai tapi tidak ada file yang dikumpulkan.
                                        </p>

                                        <p class="mb-2 text-dark">
                                            Anda masih dapat menambahkan file pendukung jika diperlukan.
                                        </p>

                                        <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal"
                                            data-bs-target="#addFileModal">
                                            + Tambah File
                                        </button>

                                        <div class="modal fade" id="addFileModal" tabindex="-1"
                                            aria-labelledby="addFileModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="addFileModalLabel">
                                                            Tambah File Baru
                                                        </h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form
                                                        action="{{ route('performance_management.task.submission.store', $wla_task->id) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Upload File</label>
                                                                <input type="file" name="file" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success">
                                                                Simpan
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <p class="fw-bold text-danger">
                                            ❌ Tugas belum dikumpulkan
                                        </p>
                                    @endif
                                @elseif ($wla_task->wlaTaskTime && $wla_task->wlaTaskTime->status == 'finished')
                                    @if ($wla_task->submissions->isEmpty() && $wla_task->wlaTaskTime->status == 'finished')
                                        <p class="mb-1 text-success">
                                            Tugas sudah selesai tapi tidak ada file yang dikumpulkan.
                                        </p>

                                        <p class="mb-2 text-dark">
                                            Anda masih dapat menambahkan file pendukung jika diperlukan.
                                        </p>

                                        <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal"
                                            data-bs-target="#addFileModal">
                                            + Tambah File
                                        </button>

                                        <div class="modal fade" id="addFileModal" tabindex="-1"
                                            aria-labelledby="addFileModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="addFileModalLabel">
                                                            Tambah File Baru
                                                        </h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form
                                                        action="{{ route('performance_management.task.submission.store', $wla_task->id) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Upload File</label>
                                                                <input type="file" name="file" class="form-control"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success">
                                                                Simpan
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif (count($wla_task->submissions) > 0)
                                        @if ($wla_task->status == 'reject')
                                            <p class="mb-1 text-danger">
                                                ❌ Tugas ditolak. Silakan unggah ulang tugas Anda.
                                            </p>

                                            <form
                                                action="{{ route('wla.task.submission.update', $wla_task->submissions->first()->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <label for="files">Upload File Pengumpulan</label>
                                                <input type="file" name="file" multiple class="form-control">

                                                <button type="submit" class="btn btn-primary mt-3" disabled>
                                                    🚀 Kumpulkan Tugas
                                                </button>
                                            </form>

                                            <hr>

                                            @if ($wla_task->catatan != null)
                                                <div class="mt-3">
                                                    <h6 class="fw-semibold">Catatan</h6>
                                                    <p class="text-muted">
                                                        {{ $wla_task->catatan }}
                                                    </p>
                                                </div>
                                            @endif

                                            <hr>
                                            <p>File Yang Sudah Dikumpulkan</p>

                                            @foreach ($wla_task->submissions as $submission)
                                                <div class="mb-2">
                                                    📎 <a href="#" class="previewFile"
                                                        data-file="{{ asset('storage/' . $submission->file) }}">
                                                        {{ $submission->filename ?? basename($submission->file) }}
                                                    </a>

                                                    <span class="text-muted">({{ $submission->created_at }})</span>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="mb-1 fw-bold text-success">
                                                ✔ Tugas telah dikumpulkan
                                            </p>

                                            <p class="mb-2 text-dark">
                                                Anda masih dapat menambahkan file pendukung jika diperlukan.
                                            </p>

                                            <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal"
                                                data-bs-target="#addFileModal">
                                                + Tambah File
                                            </button>

                                            <div class="modal fade" id="addFileModal" tabindex="-1"
                                                aria-labelledby="addFileModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="addFileModalLabel">
                                                                Tambah File Baru
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form
                                                            action="{{ route('performance_management.task.submission.store', $wla_task->id) }}"
                                                            method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Upload File</label>
                                                                    <input type="file" name="file"
                                                                        class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-success">
                                                                    Simpan
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            @foreach ($wla_task->submissions as $submission)
                                                <div class="p-3 mb-3 border rounded bg-light">

                                                    {{-- Tampilkan tanggal --}}
                                                    <small class="text-muted d-block mb-2">
                                                        Dikirim:
                                                        {{ \Carbon\Carbon::parse($submission->created_at)->locale('id')->translatedFormat('d F Y, H:i') }}
                                                    </small>

                                                    {{-- Jika file dokumen --}}
                                                    @if ($submission->file)
                                                        @php
                                                            $ext = strtolower(
                                                                pathinfo($submission->file, PATHINFO_EXTENSION),
                                                            );
                                                        @endphp

                                                        @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                            <div class="text-truncate">
                                                                📎
                                                                <a href="#" class="previewFile fw-semibold"
                                                                    data-file="{{ asset('storage/' . $submission->file) }}">
                                                                    {{ $submission->filename ?? basename($submission->file) }}
                                                                </a>
                                                            </div>
                                                        @else
                                                            <div class="text-truncate">
                                                                📎
                                                                <a href="{{ asset('storage/' . $submission->file) }}"
                                                                    class="fw-semibold">
                                                                    {{ $submission->filename ?? basename($submission->file) }}
                                                                </a>
                                                            </div>
                                                        @endif

                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div class="text-truncate">
                                                                📎
                                                                <a href="#" class="previewFile fw-semibold">
                                                                    {{ $submission->filename ?? basename($submission->file) }}
                                                                </a>
                                                            </div>

                                                            {{-- Start (Fitur Edit + Delete File -> ekin) --}}
                                                            <div class="d-flex align-items-center">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-primary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#editFileModal-{{ $submission->id }}"
                                                                    title="Edit File">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                                <form
                                                                    action="{{ route('performance_management.task.submission.deleteFile', [$wla_task->id, $submission->id]) }}"
                                                                    method="POST" class="ms-1"
                                                                    onsubmit="return confirm('Yakin ingin menghapus file: {{ $submission->filename ?? basename($submission->file) }} ?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Hapus File">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        <div class="modal fade" id="editFileModal-{{ $submission->id }}"
                                                            tabindex="-1"
                                                            aria-labelledby="editFileModalLabel-{{ $submission->id }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="editFileModalLabel-{{ $submission->id }}">
                                                                            Edit File
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"></button>
                                                                    </div>
                                                                    <form
                                                                        action="{{ route('performance_management.task.submission.updateFile', [$wla_task->id, $submission->id]) }}"
                                                                        method="POST" enctype="multipart/form-data">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <div class="modal-body">
                                                                            <div class="mb-3">
                                                                                <label class="form-label">Upload File
                                                                                    Baru</label>
                                                                                <input type="file" name="file"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">Batal</button>
                                                                            <button type="submit"
                                                                                class="btn btn-success">
                                                                                Update File
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        {{-- Jika foto --}}
                                                        <div class="d-flex flex-wrap gap-3">

                                                            @foreach (['before_photo' => 'Before', 'process_photo' => 'Process', 'after_photo' => 'After'] as $field => $label)
                                                                @if (!empty($submission->$field))
                                                                    <div class="text-center">
                                                                        <a href="#" class="previewFile d-block"
                                                                            data-file="{{ asset('storage/' . $submission->$field) }}">
                                                                            <img src="{{ asset('storage/' . $submission->$field) }}"
                                                                                class="img-thumbnail"
                                                                                style="width: 90px; height: 90px; object-fit: cover;">
                                                                        </a>
                                                                        <small
                                                                            class="text-muted">{{ $label }}</small>
                                                                    </div>
                                                                @endif
                                                            @endforeach

                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        @endif
                                    @else
                                        <p class="fw-bold text-danger">
                                            ❌ Tugas belum dikumpulkan
                                        </p>
                                    @endif
                                @else
                                    @if ($wla_task->wlaTaskTemplate)

                                        @if ($wla_task->wlaTaskTemplate->type == 'lapangan')
                                            <p class="mb-1 text-muted">
                                                ⚠ Silakan unggah bukti tugas lapangan Anda.
                                            </p>

                                            <form action="{{ route('wla.submitTask', $wla_task->id) }}" method="POST"
                                                enctype="multipart/form-data" id="formTaskLapangan">
                                                @csrf

                                                <label for="qty" class="mt-3">Jumlah / Sample / Ritasi</label>
                                                <input type="number" name="qty" class="form-control" required
                                                    placeholder="Masukkan jumlah yang anda lakukan hari ini">

                                                <label for="durasi">Durasi</label>
                                                <input type="text" name="durasi" id="durasi"
                                                    class="form-control @error('durasi') is-invalid @enderror"
                                                    placeholder="Masukkan Durasi Pekerjaan (menit)" inputmode="numeric"
                                                    pattern="[0-9]*"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                    value="{{ old('durasi') }}" />

                                                @error('durasi')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                <input type="hidden" name="task_start_time" class="taskStartTime">
                                                <input type="hidden" name="task_end_time" class="taskEndTime">
                                                <input type="hidden" name="task_duration" class="taskDuration">

                                                <label for="keterangan">Keterangan</label>
                                                <input type="hidden" name="keterangan" id="keterangan">
                                                <div id="bubbleEditor"></div>

                                                <label for="before_photo">Bukti Sebelum Pekerjaan</label>
                                                <input type="file" name="before_photo" class="form-control"
                                                    accept="image/*">

                                                <label for="process_photo">Bukti Proses Pekerjaan</label>
                                                <input type="file" name="process_photo" class="form-control"
                                                    accept="image/*">

                                                <label for="after_photo" class="mt-3">Bukti Sesudah Pekerjaan</label>
                                                <input type="file" name="after_photo" class="form-control"
                                                    accept="image/*">

                                                <button type="submit" class="btn btn-primary mt-3 submitTaskBtn">
                                                    🚀 Kumpulkan Tugas
                                                </button>
                                            </form>
                                        @else
                                            <p class="mb-1 text-muted">
                                                ⚠ Silakan unggah hasil tugas kantor Anda.
                                            </p>
                                            <form action="{{ route('wla.submitTask', $wla_task->id) }}" method="POST"
                                                enctype="multipart/form-data" id="formTaskKantor">
                                                @csrf

                                                <label for="durasi">Durasi</label>
                                                <input type="text" name="durasi" id="durasi"
                                                    class="form-control @error('durasi') is-invalid @enderror"
                                                    placeholder="Masukkan Durasi Pekerjaan (menit)" inputmode="numeric"
                                                    pattern="[0-9]*"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                    value="{{ old('durasi') }}" />

                                                @error('durasi')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                <label for="files">Upload File Pengumpulan</label>
                                                <input type="file" name="files[]" multiple class="form-control">

                                                <label for="keterangan">Keterangan</label>
                                                <input type="hidden" name="keterangan" id="keterangan">
                                                <div id="bubbleEditor"></div>

                                                <input type="hidden" name="task_start_time" class="taskStartTime">
                                                <input type="hidden" name="task_end_time" class="taskEndTime">
                                                <input type="hidden" name="task_duration" class="taskDuration">

                                                {{-- <button type="submit"  class="btn btn-primary mt-3"
                                                    disabled> --}}
                                                <button type="submit" class="btn btn-primary mt-3 submitTaskBtn">
                                                    🚀 Kumpulkan Tugas
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <p class="mb-1 text-muted">
                                            ⚠ Silakan unggah hasil tugas Anda.
                                        </p>
                                        <form action="{{ route('wla.submitTask', $wla_task->id) }}" method="POST"
                                            enctype="multipart/form-data" id="formTask">
                                            @csrf

                                            <label for="durasi">Durasi</label>
                                            <input type="text" name="durasi" id="durasi"
                                                class="form-control @error('durasi') is-invalid @enderror"
                                                placeholder="Masukkan Durasi Pekerjaan (menit)" inputmode="numeric"
                                                pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                value="{{ old('durasi') }}" />

                                            @error('durasi')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                            <label for="files">Upload File Pengumpulan</label>
                                            <input type="file" name="files[]" multiple class="form-control">

                                            <label for="keterangan">Keterangan</label>
                                            <input type="hidden" name="keterangan" id="keterangan">
                                            <div id="bubbleEditor"></div>

                                            <input type="hidden" name="task_start_time" class="taskStartTime">
                                            <input type="hidden" name="task_end_time" class="taskEndTime">
                                            <input type="hidden" name="task_duration" class="taskDuration">

                                            <button type="submit" class="btn btn-primary mt-3 submitTaskBtn">
                                                🚀 Kumpulkan Tugas
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-semibold">🏆 Nilai Tugas</h5>
                                <hr>

                                @php
                                    $task = $wla_task::with('assessments')->find($wla_task->id);
                                @endphp

                                @forelse ($task->assessments as $assessment)
                                    <p class="fs-5">
                                        Nilai
                                        {{ $assessment->status == 'P2' ? 'Ketepatan Waktu' : 'Ketepatan Isi' }} :
                                        <span class="fw-bold text-primary">{{ $assessment->score }}</span>
                                    </p>
                                @empty
                                    <p class="text-muted mt-2">Belum ada penilaian.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    </main>

    <!-- Modal Preview File -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="previewModalLabel">Preview File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe id="previewFrame" src="" width="100%" height="650px"
                        style="border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')

    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>

    <script src="{{ asset('assets/libs/quill/quill.js') }}"></script>
    <script src="{{ asset('assets/js/form/form-editor.init.js') }}"></script>

    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const durasiManualInputs = document.querySelectorAll('input[name="durasi"]');


            /* =========================================================
               PREVIEW FILE MODAL
            ==========================================================*/
            const previewLinks = document.querySelectorAll('.previewFile');
            const modal = new bootstrap.Modal(document.getElementById('previewModal'));
            const previewModalBody = document.querySelector('#previewModal .modal-body');

            previewLinks.forEach(link => {
                link.addEventListener('click', async function(e) {
                    e.preventDefault();
                    const fileUrl = this.dataset.file;
                    const ext = fileUrl.split('.').pop().toLowerCase();
                    const modalBody = document.querySelector('#previewModal .modal-body');

                    if (ext === 'xlsx' || ext === 'xls') {
                        const res = await fetch(fileUrl);
                        const blob = await res.arrayBuffer();
                        const workbook = XLSX.read(blob, {
                            type: "array"
                        });
                        const sheet = workbook.Sheets[workbook.SheetNames[0]];
                        modalBody.innerHTML = XLSX.utils.sheet_to_html(sheet);
                    } else if (['png', 'jpg', 'jpeg', 'gif', 'webp'].includes(ext)) {
                        modalBody.innerHTML =
                            `<img src="${fileUrl}" style="max-width:100%; max-height:650px; display:block; margin:auto;" />`;
                    } else {
                        modalBody.innerHTML =
                            `<iframe src="${fileUrl}" width="100%" height="650px" style="border:0;"></iframe>`;
                    }
                    modal.show();
                });
            });

            document.getElementById('previewModal').addEventListener('hidden.bs.modal', () => {
                previewModalBody.innerHTML = "";
            });


            /* =========================================================
               STOPWATCH LOGIC
            ==========================================================*/

            const TASK_ID = "{{ $wla_task->id }}";

            const KEY = {
                start: `task_${TASK_ID}_start_time`,
                pausedAt: `task_${TASK_ID}_paused_at`,
                totalPaused: `task_${TASK_ID}_total_paused`,
                end: `task_${TASK_ID}_end_time`,
                paused: `task_${TASK_ID}_paused`
            };

            const display = document.getElementById('timerDisplay');
            const startBtn = document.getElementById('startBtn');
            const pauseBtn = document.getElementById('pauseBtn');
            const stopBtn = document.getElementById('stopBtn');
            // const submitBtn = document.getElementById('submitTaskBtn');

            const submitBtn = document.querySelectorAll('.submitTaskBtn');

            const inputStart = document.querySelectorAll('.taskStartTime');
            const inputEnd = document.querySelectorAll('.taskEndTime');
            const inputDurasi = document.querySelectorAll('.taskDuration');

            let timerInterval = null;
            let frozenElapsed = null;

            /* ================= HELPER ================= */

            function setToAll(nodes, value) {
                nodes.forEach(el => el.value = value);
            }

            function formatTime(sec) {
                const h = String(Math.floor(sec / 3600)).padStart(2, '0');
                const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                return `${h}:${m}:${s}`;
            }

            function getElapsedSeconds() {
                const start = localStorage.getItem(KEY.start);
                if (!start) return 0;

                const startTime = new Date(start).getTime();
                const totalPaused = parseInt(localStorage.getItem(KEY.totalPaused)) || 0;

                const end = localStorage.getItem(KEY.end);
                if (end) {
                    const endTime = new Date(end).getTime();
                    return Math.floor((endTime - startTime - totalPaused) / 1000);
                }


                if (localStorage.getItem(KEY.paused) === "true") {
                    return frozenElapsed ?? 0;
                }

                return Math.floor((Date.now() - startTime - totalPaused) / 1000);
            }


            function updateDisplay() {
                const elapsed = getElapsedSeconds();
                display.textContent = formatTime(elapsed);
                setToAll(inputDurasi, elapsed);
            }

            function disableSubmit() {
                submitBtn && (submitBtn.disabled = true);
                submitBtn.forEach(btn => btn.disabled = true);

            }

            function enableSubmit() {
                submitBtn && (submitBtn.disabled = false);
                submitBtn.forEach(btn => btn.disabled = false);
            }

            /* ================= START ================= */
            async function startTimer(isResume = false) {

                durasiManualInputs.forEach(input => {
                    input.value = '';
                    input.readOnly = true;
                });

                frozenElapsed = null; // 🔥 WAJIB RESET
                let start = localStorage.getItem(KEY.start);

                if (!start && !isResume) {
                    try {
                        await fetch(`{{ url('/dashboard/task') }}/${TASK_ID}/start`, {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                "Accept": "application/json"
                            }
                        });
                    } catch (e) {
                        console.warn("Server start gagal, lanjut stopwatch lokal");
                    }
                }

                // SET START TIME JIKA BELUM ADA
                if (!start) {
                    start = new Date().toISOString();
                    localStorage.setItem(KEY.start, start);
                    localStorage.setItem(KEY.totalPaused, 0);
                    setToAll(inputStart, start);
                }

                // RESUME DARI PAUSE
                const pausedAt = localStorage.getItem(KEY.pausedAt);
                if (pausedAt) {
                    const pausedDuration = Date.now() - new Date(pausedAt).getTime();
                    const totalPaused = parseInt(localStorage.getItem(KEY.totalPaused)) || 0;
                    localStorage.setItem(KEY.totalPaused, totalPaused + pausedDuration);
                    localStorage.removeItem(KEY.pausedAt);
                }

                localStorage.setItem(KEY.paused, "false");

                clearInterval(timerInterval);
                timerInterval = setInterval(updateDisplay, 1000);

                startBtn.textContent = "▶ Start";
                startBtn.disabled = true;
                pauseBtn.disabled = false;
                stopBtn.disabled = false;

                disableSubmit();
                updateDisplay();
            }


            /* ================= PAUSE ================= */

            function pauseTimer() {
                durasiManualInputs.forEach(input => {
                    input.readOnly = true;
                });


                frozenElapsed = getElapsedSeconds(); // 🔥 BEKU
                clearInterval(timerInterval);

                localStorage.setItem(KEY.paused, "true");
                localStorage.setItem(KEY.pausedAt, new Date().toISOString());

                startBtn.textContent = "⏵ Resume";
                startBtn.disabled = false;
                pauseBtn.disabled = true;
            }


            /* ================= STOP ================= */

            function stopTimer() {
                clearInterval(timerInterval);
                timerInterval = null;

                const endTime = new Date().toISOString();
                const elapsed = getElapsedSeconds();

                localStorage.setItem(KEY.end, endTime);

                setToAll(inputEnd, endTime);
                setToAll(inputDurasi, elapsed);

                localStorage.setItem(KEY.paused, "false");

                startBtn.textContent = "▶ Start";
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                stopBtn.disabled = true;

                enableSubmit();
            }

            function runInterval() {
                clearInterval(timerInterval);
                timerInterval = setInterval(updateDisplay, 1000);
            }

            /* ================= EVENTS ================= */

            startBtn?.addEventListener('click', () => {
                const alreadyStarted = localStorage.getItem(KEY.start) && !localStorage.getItem(KEY.end);

                if (!alreadyStarted) {
                    const agree = confirm(
                        'Anda dapat menjalankan stopwatch ini, atau anda juga dapat hanya mengisi lama pengerjaan anda di kolom durasi di bawah!\n\nMau lanjutkan pakai Stopwatch?'
                    );
                    if (!agree) return;
                }

                const isPaused = localStorage.getItem(KEY.paused) === "true";
                startTimer(isPaused);
            });

            pauseBtn?.addEventListener('click', pauseTimer);
            stopBtn?.addEventListener('click', stopTimer);

            /* ================= RESTORE ================= */

            const hasStart = localStorage.getItem(KEY.start);
            const hasEnd = localStorage.getItem(KEY.end);

            if (hasStart && !hasEnd) {
                // ⏱️ SEDANG / PERNAH JALAN, BELUM STOP

                disableSubmit();
                setToAll(inputStart, localStorage.getItem(KEY.start));

                if (localStorage.getItem(KEY.paused) === "true") {
                    frozenElapsed = Math.floor(
                        (new Date(localStorage.getItem(KEY.pausedAt)).getTime() -
                            new Date(localStorage.getItem(KEY.start)).getTime() -
                            (parseInt(localStorage.getItem(KEY.totalPaused)) || 0)
                        ) / 1000
                    );

                    updateDisplay();

                    startBtn.textContent = "⏵ Resume";
                    startBtn.disabled = false;
                    pauseBtn.disabled = true;
                    stopBtn.disabled = false;
                } else {
                    runInterval();
                    updateDisplay(); // cuma update tampilan
                    startBtn.textContent = "⏸ Running";
                    startBtn.disabled = true;
                    pauseBtn.disabled = false;
                    stopBtn.disabled = false;
                }

            } else if (hasStart && hasEnd) {
                const elapsed = getElapsedSeconds();
                display.textContent = formatTime(elapsed);

                setToAll(inputStart, localStorage.getItem(KEY.start));
                setToAll(inputEnd, localStorage.getItem(KEY.end));
                setToAll(inputDurasi, elapsed);

                startBtn.textContent = "▶ Start";
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                stopBtn.disabled = true;

                enableSubmit(); // 🔥 PENTING
            } else {
                updateDisplay();
            }

            if (!hasStart) {
                durasiManualInputs.forEach(input => {
                    input.readOnly = false;
                });
            }

            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {

                    const durasiManual = form.querySelector('input[name="durasi"]')?.value.trim();
                    const durasiStopwatch = form.querySelector('.taskDuration')?.value.trim();

                    // Kalau stopwatch tidak dipakai dan durasi kosong
                    if (!durasiStopwatch && !durasiManual) {
                        e.preventDefault();
                        alert("Durasi wajib diisi jika tidak menggunakan stopwatch!");
                    }
                });
            });


        });
    </script>

@endsection
