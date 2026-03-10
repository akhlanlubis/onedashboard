@extends('dashboard.partials.layouts.master')

@section('title', 'Detail WLA Task')

@section('title-sub', 'Pages')
@section('pagetitle', 'Detail WLA Task')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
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
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-7">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h4 class="fs-18 fw-semibold mb-4">📌 Detail WLA Task</h4>

                        <table class="table table-borderless mb-4">
                            <tbody>
                                <tr>
                                    <th class="text-muted col-3">Uraian Tugas</th>
                                    <td class="fw-semibold">{{ $wla_task->aktivitas }}</td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Jenis</th>
                                    <td>
                                        @if ($wla_task->wlaTaskTemplate?->jenis == 'H')
                                            <span class="badge bg-primary">Harian</span>
                                        @elseif ($wla_task->wlaTaskTemplate?->jenis == 'M')
                                            <span class="badge bg-info">Mingguan</span>
                                        @elseif ($wla_task->wlaTaskTemplate?->jenis == 'B')
                                            <span class="badge bg-warning">Bulanan</span>
                                        @else
                                            <span class="badge bg-secondary">Harian</span>
                                        @endif
                                    </td>
                                </tr>

                                @if ($wla_task->wlaTaskTemplate?->type == 'kantor')
                                    <tr>
                                        <th class="text-muted">Dokumen Hasil</th>
                                        <td>{{ $wla_task->wlaTaskTemplate?->dokumen_hasil }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <th class="text-muted">Ketentuan</th>
                                        <td>{{ $wla_task->wlaTaskTemplate?->ketentuan }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <th class="text-muted">Atasan Langsung</th>
                                    <td>{{ $wla_task->wlaTaskTemplate?->superiorPosition->name ?? $wla_task->picUser->employee->PENILAI_1 }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Evaluasi</th>
                                    <td>{{ $wla_task->catatan ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Status</th>
                                    <td>
                                        @if ($wla_task->status == 'todo')
                                            <span class="badge bg-danger">To Do</span>
                                        @elseif($wla_task->status == 'progress')
                                            <span class="badge bg-warning text-dark">In Progress</span>
                                        @elseif($wla_task->status == 'done')
                                            <span class="badge bg-success">Done</span>
                                        @elseif($wla_task->status == 'reject')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">Unknown</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Tanggal Pengerjaan</th>
                                    <td>
                                        {{ optional($wla_task->assessments?->sortByDesc('created_at')->first())->created_at ?? '-' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">

                        <h4 class="fs-18 fw-semibold mb-4 d-flex align-items-center gap-2">
                            <span class="badge bg-primary-subtle text-primary rounded-circle">📌</span>
                            Keterangan
                        </h4>

                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="fw-medium">
                                        @if (blank($wla_task->keterangan))
                                            <span class="fst-italic text-muted">-</span>
                                        @else
                                            {!! $wla_task->keterangan !!}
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
                    <div class="col-12">
                        <div class="card shadow-sm">

                            @php
                                $urlPrevious = url()->previous();
                                $segment = request()->create($urlPrevious);
                            @endphp

                            <div class="card-body">
                                <h5 class="fw-semibold">📂 Pengumpulan Tugas</h5>
                                <hr>

                                @if ($wla_task->status != 'todo')
                                    @if ($wla_task->submissions->isEmpty())
                                        <p class="mb-1 text-success">
                                            Tugas sudah selesai tapi tidak ada file yang dikumpulkan.
                                        </p>
                                    @elseif (count($wla_task->submissions) > 0)
                                        <p class="mb-1 fw-bold text-success">
                                            ✔ Tugas telah dikumpulkan
                                        </p>

                                        @foreach ($wla_task->submissions as $submission)
                                            <div class="p-3 mb-3 border rounded bg-light">

                                                {{-- Tampilkan tanggal --}}
                                                <small class="text-muted d-block mb-2">
                                                    Dikirim:
                                                    {{ \Carbon\Carbon::parse($submission->created_at)->locale('id')->translatedFormat('d F Y, H:i') }}
                                                </small>

                                                {{-- Jika file dokumen --}}
                                                @if ($submission->file)
                                                    <div class="d-flex flex-column gap-1">
                                                        <div>
                                                            📎 <a href="#" class="previewFile fw-semibold"
                                                                data-file="{{ asset('storage/' . $submission->file) }}">
                                                                {{ $submission->filename ?? basename($submission->file) }}
                                                            </a>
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
                                                                    <small class="text-muted">{{ $label }}</small>
                                                                </div>
                                                            @endif
                                                        @endforeach

                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="fw-bold text-danger">
                                            ❌ Tugas belum dikumpulkan
                                        </p>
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
                                <form action="/dashboard/wla_tasks/{{ $wla_task->id }}" method="POST" class="mt-3">
                                    @csrf
                                    @method('PUT')

                                    <input type="text" name="catatan" class="form-control mb-2" required
                                        value="{{ old('catatan') }}" placeholder="Berikan catatan evaluasi"
                                        autocomplete="off">

                                    <button type="submit" class="badge bg-success text-white border" name="status"
                                        value="done">
                                        <i class="bi bi-check"></i> Approved
                                    </button>

                                    <button type="submit" class="badge bg-danger text-white border" name="status"
                                        value="reject">
                                        <i class="bi bi-x"></i> Reject
                                    </button>
                                </form>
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

                                    // Tentukan status penilai berdasarkan NIK user
                                    $penilaiStatus = null;
                                    if (Auth::user()->nik == $task->penilai_1) {
                                        $penilaiStatus = 'P1';
                                    }
                                    if (Auth::user()->nik == $task->penilai_2) {
                                        $penilaiStatus = 'P2';
                                    }
                                    if (Auth::user()->nik == $task->penilai_3) {
                                        $penilaiStatus = 'P3';
                                    }

                                    // Cek apakah penilai ini sudah memberi nilai
                                    $sudahMenilai = $penilaiStatus
                                        ? $task->assessments->where('status', $penilaiStatus)->first()
                                        : null;
                                @endphp

                                @forelse ($task->assessments as $assessment)
                                    <p class="fs-5">
                                        Nilai {{ $assessment->status == 'P1' ? 'Ketepatan Isi' : 'Ketepatan Waktu' }} :
                                        <span class="fw-bold text-primary">{{ $assessment->score }}</span>
                                    </p>
                                @empty
                                    <p class="text-muted mt-2">Belum ada penilaian.</p>
                                @endforelse

                                {{-- Tampilkan form hanya jika penilai belum memberi nilai --}}
                                {{-- @if (!$sudahMenilai && $penilaiStatus)
                                    <form action="{{ route('wla.submitAssessment', $task->id) }}" method="POST"
                                        class="mt-3">
                                        @csrf
                                        <input type="hidden" name="wla_task_id" value="{{ $task->id }}">
                                        <input type="hidden" name="status" value="{{ $penilaiStatus }}">

                                        <input type="number" name="score" class="form-control mb-2" required
                                            value="{{ old('score') }}"
                                            placeholder="Silahkan beri nilai sebagai {{ $penilaiStatus }}"
                                            autocomplete="off" min="0" max="100">

                                        <button type="submit" class="btn btn-success">
                                            💾 Beri Nilai
                                        </button>
                                    </form>
                                @endif --}}

                                {{-- Jika bukan penilai (bukan P1, P2, P3) tampilkan pesan --}}
                                {{-- @if (!$penilaiStatus)
                                    <p class="text-muted mt-2">Anda bukan penilai untuk tugas ini.</p>
                                @endif --}}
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
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const previewLinks = document.querySelectorAll('.previewFile');
            const modal = new bootstrap.Modal(document.getElementById('previewModal'));
            const previewModalBody = document.querySelector('#previewModal .modal-body');
            let previewFrame = document.getElementById('previewFrame');

            previewLinks.forEach(link => {
                link.addEventListener('click', async function(e) {
                    e.preventDefault();
                    const fileUrl = this.dataset.file;
                    const ext = fileUrl.split('.').pop().toLowerCase();
                    const modalBody = document.querySelector('#previewModal .modal-body');

                    // jika excel → pakai SheetJS
                    if (ext === 'xlsx' || ext === 'xls') {
                        const res = await fetch(fileUrl);
                        const blob = await res.arrayBuffer();
                        const workbook = XLSX.read(blob, {
                            type: "array"
                        });
                        const sheet = workbook.Sheets[workbook.SheetNames[0]];
                        const htmlTable = XLSX.utils.sheet_to_html(sheet);

                        modalBody.innerHTML = `
                            <div class="excel-container">
                                <div class="excel-preview">${htmlTable}</div>
                            </div>

                            <div class="mt-3 text-end">
                                <a href="${fileUrl}" download class="btn btn-success">
                                    ⬇ Download Excel
                                </a>
                            </div>
                        `;
                    }
                    // jika gambar
                    else if (['png', 'jpg', 'jpeg', 'gif', 'webp'].includes(ext)) {
                        modalBody.innerHTML = `
                            <img src="${fileUrl}" style="max-width:100%; max-height:650px; display:block; margin:auto;" />

                            <div class="mt-3 text-end">
                                <a href="${fileUrl}" download class="btn btn-success">
                                    ⬇ Download Gambar
                                </a>
                            </div>
                        `;
                    }
                    // default → pdf/video
                    else {
                        modalBody.innerHTML = `
                            <iframe src="${fileUrl}" width="100%" height="650px" style="border:0;"></iframe>

                            <div class="mt-3 text-end">
                                <a href="${fileUrl}" download class="btn btn-success">
                                    ⬇ Download File
                                </a>
                            </div>
                        `;
                    }

                    modal.show();
                });
            });

            document.getElementById('previewModal').addEventListener('hidden.bs.modal', function() {
                previewModalBody.innerHTML = "";
            });
        });
    </script>
@endsection
