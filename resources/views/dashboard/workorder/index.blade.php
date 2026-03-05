@extends('dashboard.partials.layouts.master')

@section('title', 'SPK')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Surat Perintah Kerja')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection

@section('content')

    <div id="layout-wrapper">
        {{-- <div class="mb-4">
            <p>Name: {{ Auth::user()->name }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Division: {{ Auth::user()->employee->division->name ?? '-' }}</p>
            <p>Role: {{ Auth::user()->role }}</p>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div> --}}

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-primary py-3 bg-opacity-10">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Daftar Surat Perintah Kerja</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-3 ms-auto">
                        {{-- <a href="{{ route('spk.inbox') }}" class="btn btn-primary">
                            <i class="bi bi-inbox me-1"></i>Inbox Penerima
                        </a> --}}
                        <a href="{{ route('workorder.inboxhrd') }}" class="btn btn-primary">
                            <i class="bi bi-inbox me-1"></i>Inbox HRD
                        </a>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="bi bi-plus-lg me-1"></i>Add SPK
                        </button>
                    </div>
                    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                                            style="width:60px; height:60px;">
                                            <i class="bi bi-receipt"></i>
                                        </div>
                                        <h5 class="mb-0 fw-bold" id="createModalLabel">Create SPK</h5>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form method="POST" action="{{ route('workorder.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <select name="receiver_ids[]" class="form-select receiver-id" multiple
                                                        required>

                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}">{{ $user->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold mb-1">Subjek</label>
                                                    <input name="subject" type="text" class="form-control"
                                                        placeholder="Masukkkan judul SPK">
                                                </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="fw-bold mb-1">Dari</label>
                                                    <input type="date" name="start_date" class="form-control" required>
                                                </div>

                                                <div class="col">
                                                    <label class="fw-bold mb-1">Sampai</label>
                                                    <input type="date" name="end_date" class="form-control" required>
                                                </div>
</div>  
                                                <div class="mb-3">
                                                    <label class="fw-bold mb-1">Keterangan</label>
                                                    <textarea name="description" class="form-control" rows="5" placeholder="Tulis keterangan..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger"
                                                data-bs-dismiss="modal">Back</button>
                                            <button type="submit" class="btn btn-primary">
                                                Submit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="card">
                    <div class="table-box table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th>Pengirim</th>
                                    <th>Penerima</th>
                                    <th>Disetujui</th>
                                    <th>Nomor</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($workorders as $workorder)
                                    @foreach ($workorder->receivers as $receiver)
                                        <tr class="text-center">
                                            <td>{{ $no++ }}</td>
                                            <td class="fw-medium">{{ $workorder->sender->name ?? '-' }}</td>
                                            <td>{{ $receiver->user->name }}</td>
                                            <td class="fw-medium">{{ $workorder->approver->name }}</td>
                                            <td>{{ $workorder->number }}</td>
                                            <td>{{ $workorder->subject }}</td>
                                            <td>
                                                @php
                                                    $colors = [
                                                        'draft' => 'secondary',
                                                        // 'pending' => 'warning',
                                                        'approved' => 'success',
                                                        'rejected' => 'danger',
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $colors[$workorder->status] }}">
                                                    {{ ucfirst($workorder->status) }}
                                                </span>
                                            </td>
                                            <td>

                                                <button class="btn btn-sm btn-light-info btn-view-spk"
                                                    data-spk-id="{{ $workorder->id }}"
                                                    data-receiver-id="{{ $receiver->id }}">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-light-warning btn-edit-spk"
                                                    data-spk-id="{{ $workorder->id }}"
                                                    data-receiver-id="{{ $receiver->id }}">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <form action="{{ route('workorder.destroy', $workorder->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus SPK ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-light-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                        <div class="modal fade" id="editModal" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form id="editSpkForm" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <input type="hidden" id="spk-id" name="id">
                                        <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                                            <h5 class="mb-0 fw-bold">Edit SPK</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" id="spk-id">
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="fw-bold">Pengirim</label>
                                                    <input type="text" id="sender" class="form-control" disabled>
                                                </div>
                                                <div class="col">
                                                    <label class="fw-bold">Penerima</label>
                                                    <input type="hidden" name="receiver_row_id" id="receiver_row_id">

                                                    <select name="receiver_id" class="form-select receiver-edit">
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}">{{ $user->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col">
                                                    <label class="fw-bold">Nomor</label>
                                                    <input type="text" id="number" name="number"
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label class="fw-bold mb-1">Dari</label>
                                                    <input type="date" name="start_date" class="form-control"
                                                        value="{{ old('start_date', $workorder->start_date ?? '') }}" required>
                                                </div>
                                                <div class="col">
                                                    <label class="fw-bold mb-1">Sampai</label>
                                                    <input type="date" name="end_date" class="form-control"
                                                        value="{{ old('end_date', $workorder->end_date ?? '') }}" required>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="fw-bold">Subject</label>
                                                <input type="text" id="subject" name="subject"
                                                    class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label class="fw-bold">Keterangan</label>
                                                <textarea id="description" name="description" class="form-control" rows="4"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="viewSpkModal" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary bg-opacity-10">
                                        <h5 class="modal-title fw-bold">Detail Surat Perintah Kerja</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="border p-4 rounded bg-white">
                                            <div class="text-center mb-4">
                                                <h4 class="fw-bold mb-1">SURAT PERINTAH KERJA</h4>
                                                <div>Nomor: <span id="view-number"></span></div>
                                                <hr>
                                            </div>
                                            <div class="mb-3">
                                                <p class="mb-1"><strong>Yang Bertanda tangan dibawah ini:</strong></p>
                                                <div class="row mb-2">
                                                    <div class="col-2 fw-bold">Nama</div>
                                                    <div class="col-8" id="view-sender"></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-2 fw-bold">Divisi</div>
                                                    <div class="col-8" id="view-idvsender"></div>
                                                </div>
                                                <hr>
                                                <div class="mb-3">
                                                    <p class="mb-1"><strong>Dengan ini diperintahkan kepada:</strong></p>
                                                    <div class="row mb-2">
                                                        <div class="col-2 fw-bold">Nama</div>
                                                        <div class="col-8" id="view-receiver"></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-2 fw-bold">NIK</div>
                                                        <div class="col-8" id="view-idreceiver"></div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-2 fw-bold">Divisi</div>
                                                        <div class="col-8" id="view-idvreceiver"></div>
                                                    </div>
                                                    <hr>
                                                    <div class="row mb-2">
                                                        <div class="col-2 fw-bold">Dari</div>
                                                        <div class="col-4" id="view-start"></div>
                                                        <div class="col-2 fw-bold">Sampai</div>
                                                        <div class="col-4" id="view-end"></div>
                                                    </div>
                                                    <hr>
                                                    <div class="mb-3">
                                                        <p class="mb-1"><strong>Untuk melaksanakan pekerjaan:</strong>
                                                        </p>
                                                        <p id="view-subject" class="mb-0"></p>
                                                        <div class="mb-4">
                                                            <p class="mb-1"><strong>Deskripsi</strong></p>
                                                            <p id="view-description" style="text-align: justify;"></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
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

@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // detail
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-view-spk').forEach(button => {
                button.addEventListener('click', function() {
                    let spkId = this.dataset.spkId;
                    let receiverId = this.dataset.receiverId;

                    fetch(`/dashboard/spk/${spkId}?receiver_id=${receiverId}`)

                        .then(res => res.json())
                        .then(data => {
                            const spk = data.workorder;
                            const receiver = data.receiver;

                            document.getElementById('view-sender').textContent = ": " + spk
                                .sender.name;
                            document.getElementById('view-idvsender').textContent = ": " + spk
                                .sender.employee.division.name;
                            document.getElementById('view-number').textContent = spk.number;
                            document.getElementById('view-subject').textContent = spk.subject;
                            document.getElementById('view-description').textContent = spk
                                .description;

                            function formatDate(date) {
                                const [y, m, d] = date.split('-');
                                return `${d}-${m}-${y}`;
                            }

                            document.getElementById('view-start').innerText = ": " + formatDate(
                                spk.start_date);
                            document.getElementById('view-end').innerText = ": " + formatDate(
                                spk.end_date);

                            // document.getElementById('view-start').textContent  = ": " + spk.start_date;

                            // document.getElementById('view-end').textContent  = ": " + spk.end_date;


                            // Receiver
                            document.getElementById('view-receiver').textContent = ": " +
                                receiver.user.name;
                            document.getElementById('view-idreceiver').textContent = ": " +
                                receiver.user.nik;
                            document.getElementById('view-idvreceiver').textContent = ": " +
                                receiver.user.employee.division.name;

                            // Tampilkan modal
                            let modal = new bootstrap.Modal(document.getElementById(
                                'viewSpkModal'));
                            modal.show();
                        });
                });
            });
        });

        let receiverChoices;

        document.addEventListener('DOMContentLoaded', function() {

            // init choices (single receiver)
            const receiverSelect = document.querySelector('.receiver-edit');
            if (receiverSelect) {
                receiverChoices = new Choices(receiverSelect, {
                    placeholderValue: 'Pilih Penerima SPK',
                    searchPlaceholderValue: 'Search...',
                    removeItemButton: false,
                    itemSelectText: 'Klik untuk pilih',
                });
            }

            document.querySelectorAll('.btn-edit-spk').forEach(button => {
                button.addEventListener('click', function() {

                    const spkId = this.dataset.spkId;
                    const receiverRowId = this.dataset.receiverId; // receivers.id

                    fetch(`/dashboard/spk/${spkId}?receiver_id=${receiverRowId}`)
                        .then(res => res.json())
                        .then(data => {

                            const spk = data.workorder;
                            const receiver = data.receiver;

                            const form = document.getElementById('editSpkForm');
                            form.setAttribute('action', `/dashboard/spk/${spkId}`);
                            form.reset();

                            // SPK
                            document.getElementById('sender').value = spk.sender.name;
                            document.getElementById('subject').value = spk.subject;
                            document.getElementById('description').value = spk.description;
                            document.getElementById('number').value = spk.number;

                            // RECEIVER (users.id)
                            if (receiverChoices) {
                                receiverChoices.removeActiveItems();
                                receiverChoices.setChoiceByValue(
                                    String(receiver.receiver_id)
                                );
                            }


                            // RECEIVER ROW (receivers.id)
                            document.getElementById('receiver_row_id').value =
                                receiver.id;

                            // tampilkan modal
                            new bootstrap.Modal(
                                document.getElementById('editModal')
                            ).show();
                        });
                });
            });

        });
    </script>
@endsection
