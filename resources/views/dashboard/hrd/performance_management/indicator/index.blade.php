@extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian Karyawan')

@section('title-sub', 'Penilaian Karyawan')
@section('pagetitle', 'Penilaian Karyawan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection
@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card card-h-100">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="card-title mb-0 mt-3"> Daftar Penilaian Karyawan PT. Farika Riau Perkasa </h5>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-end me-5">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#tambahSubjektifModal">
                                        + Tambah Indicator
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" data-simplebar>
                            <table id="buttons-datatables" class="table table-nowrap table-striped table-bordered w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Indicator</th>
                                        <th>Jabatan</th>
                                        <th>Status</th>
                                        {{-- <th>Aksi</th> --}}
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
                                            {{-- <td>
                                                <button
                                                    class="btn btn-sm toggle-status-btn {{ $indicator_team->indicator?->status ? 'btn-danger' : 'btn-success' }}"
                                                    data-id="{{ $indicator_team->indicator->id }}"
                                                    data-status="{{ $indicator_team->indicator->status }}">
                                                    {{ $indicator_team->indicator->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>

                                                <button class="btn btn-sm btn-danger"
                                                    data-id="{{ $indicator_team->id }}" data-action="delete">
                                                    Hapus
                                                </button>
                                            </td> --}}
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

    <!-- Modal Tambah Indicator Subjektif -->
    <div class="modal fade" id="tambahSubjektifModal" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Indicator Subjektif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="formIndicator" action="/dashboard/performance" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Indicator</label>
                            {{-- <input type="text" class="form-control" placeholder="Contoh: Kehadiran" name="nama"> --}}

                            <select class="form-select" name="indicator_id" id="state-choice">
                                @foreach ($indicators as $indicator)
                                    <option value="{{ $indicator->id }}">{{ $indicator->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <select class="form-select" name="position_id" id="pendidikan-minimal">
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

    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

        <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>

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
                            'tambahSubjektifModal'));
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

        document.addEventListener('click', function(e) {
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

                fetch(`/dashboard/division_indicators/${id}`, {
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
    </script>
@endsection
