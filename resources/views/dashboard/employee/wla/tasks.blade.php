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
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Work Load Analysis -
                                    {{ ucwords(strtolower(Auth::user()->name)) }}</h5>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-end me-5">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#tambahTugasModal">
                                        + Buat Tugas
                                    </button>
                                </div>
                            </div>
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
                                        <th>Jenis</th>
                                        <th>Punishment</th>
                                        <th>Atasan</th>
                                        <th>Status Tugas</th>
                                        <th>Status Pelaksanaan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($tasks as $task)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $task->aktivitas }}</td>
                                            <td>
                                                @if ($task->wlaTaskTemplate)
                                                    @if ($task->wlaTaskTemplate->jenis == 'H')
                                                        <span class="badge bg-success-subtle text-success">Harian</span>
                                                    @elseif ($task->wlaTaskTemplate->jenis == 'M')
                                                        <span class="badge bg-success-subtle text-success">Mingguan</span>
                                                    @elseif ($task->wlaTaskTemplate->jenis == 'B')
                                                        <span class="badge bg-success-subtle text-success">Bulanan</span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-success-subtle text-success">Harian</span>
                                                @endif
                                            </td>
                                            <td>{{ $task->punishment_nominal ?? '-' }}
                                            </td>
                                            <td>{{ $task->wlaTaskTemplate?->superiorPosition?->name ?? '-' }}</td>
                                            <td>
                                                @if ($task->status == 'todo')
                                                    <span class="badge bg-warning">To Do</span>
                                                @elseif($task->status == 'progress')
                                                    <span class="badge bg-warning text-dark">In Progress</span>
                                                @elseif($task->status == 'done')
                                                    <span class="badge bg-success">Done</span>
                                                @elseif($task->status == 'reject')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @else
                                                    <span class="badge bg-secondary">Unknown</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($task->wlaTaskTime?->status == 'running')
                                                    <span class="badge bg-warning">Running</span>
                                                @elseif($task->wlaTaskTime?->status == 'finished')
                                                    <span class="badge bg-success">Finished</span>
                                                @else
                                                    @if ($task->status == 'progress')
                                                        <span class="badge bg-success">Finished</span>
                                                    @else
                                                        <span class="badge bg-secondary">Not Started</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="{{ route('performance_management.task.show', $task->id) }}">
                                                        <span class="badge bg-success-subtle text-success">
                                                            <i class="bi bi-eye"></i> Lihat Tugas
                                                        </span>
                                                    </a>
                                                </div>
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
    </main>

    <div class="modal fade" id="tambahTugasModal" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="formIndicator" action="/dashboard/wla_tasks" method="POST">
                    @csrf

                    <input type="hidden" name="position_id" value="{{ Auth::user()->employee->position_id }}">
                    <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Aktivitas</label>
                            <input type="text" class="form-control" placeholder="Contoh: Membaca buku" name="aktivitas">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Target</label>
                            <input type="text" class="form-control"
                                placeholder="Contoh: 20 Menit atau H + 1 Jam atau Nama Hari" name="target">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">KPI</label>
                            <input type="text" class="form-control"
                                placeholder="Contoh: 20 Menit atau H + 1 Jam atau Nama Hari" name="kpi">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Benchmark</label>
                            <input type="text" class="form-control"
                                placeholder="Contoh: 20 Menit atau H + 1 Jam atau Nama Hari" name="benchmark">
                        </div>

                        {{-- <div class="mb-3">
                            <label class="form-label">QTY</label>
                            <input type="qty" class="form-control" placeholder="Contoh: 10" name="qty">
                        </div> --}}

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
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>

    {{-- <script>
        document.querySelector('#formIndicator').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const url = form.action;

            fetch(url, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Tutup Modal
                        let modal = bootstrap.Modal.getInstance(document.getElementById(
                            'tambahTugasModal'));
                        modal.hide();

                        // Reset form
                        form.reset();

                        // Reload halaman atau DataTables
                        location.reload(); // <-- reload full
                    }
                })
                .catch(err => {
                    alert("Gagal menyimpan data!");
                    console.error(err);
                });
        });

        // document.addEventListener('click', function(e) {
        //     // EDIT DATA 
        //     if (e.target.classList.contains('toggle-status-btn')) {
        //         const btn = e.target;
        //         const id = btn.dataset.id;
        //         const currentStatus = btn.dataset.status;

        //         fetch(`/dashboard/indicators/${id}`, {
        //                 method: 'PUT',
        //                 headers: {
        //                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
        //                     'Content-Type': 'application/json',
        //                     'Accept': 'application/json'
        //                 },
        //                 body: JSON.stringify({
        //                     status: currentStatus == 1 ? 0 : 1
        //                 })
        //             })
        //             .then(res => res.json())
        //             .then(data => {
        //                 btn.dataset.status = data.status ? 1 : 0;
        //                 btn.textContent = data.status ? 'Nonaktifkan' : 'Aktifkan';
        //                 btn.className = 'btn btn-sm toggle-status-btn ' +
        //                     (data.status ? 'btn-danger' : 'btn-success');

        //                 const badge = btn.closest('tr').querySelector('.badge');
        //                 badge.textContent = data.status ? 'Aktif' : 'Tidak Aktif';
        //                 badge.className = 'badge ' +
        //                     (data.status ? 'border border-success text-success' :
        //                         'border border-danger text-danger');
        //             });
        //     }

        //     // DELETE DATA
        //     if (e.target.dataset.action === 'delete') {
        //         const btn = e.target;
        //         const id = btn.dataset.id;

        //         if (!confirm('Yakin mau hapus data ini?')) return;

        //         fetch(`/dashboard/indicators/${id}`, {
        //                 method: 'DELETE',
        //                 headers: {
        //                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
        //                     'Accept': 'application/json'
        //                 }
        //             })
        //             .then(res => res.json())
        //             .then(data => {
        //                 if (data.success) {
        //                     // hapus baris tabel
        //                     btn.closest('tr').remove();
        //                 } else {
        //                     alert('Gagal menghapus data');
        //                 }
        //             })
        //             .catch(() => alert('Terjadi kesalahan'));
        //     }
        // });
    </script> --}}
@endsection
