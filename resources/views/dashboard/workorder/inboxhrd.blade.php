@extends('dashboard.partials.layouts.master')

@section('title', 'SPK')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Surat Perintah Kerja')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <!-- Info user yang login -->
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

        <a href="{{ route('workorder.index') }}" class="btn btn-primary mb-3">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-primary py-3 bg-opacity-10">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Surat Perintah Kerja</h5>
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
                                    <th>Nomor</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($spks as $spk)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $spk->sender->name ?? '-' }}</td>
                                        <td>
                                            @foreach ($spk->receivers as $receiver)
                                                {{ $receiver->user->name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>{{ $spk->number }}</td>
                                        <td>{{ $spk->subject }}</td>
                                        <td>
                                            @if ($spk->status === 'draft')
                                                {{-- <form action="{{ route('workorder.approve', $spk->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('workorder.reject', $spk->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Reject">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form> --}}
<form action="{{ route('workorder.approve', $spk->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('PUT')
    <button type="submit" class="btn btn-sm btn-success" title="Approve">
        <i class="bi bi-check-lg"></i>
    </button>
</form>

<form action="{{ route('workorder.reject', $spk->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('PUT')
    <button type="submit" class="btn btn-sm btn-danger" title="Reject">
        <i class="bi bi-x-lg"></i>
    </button>
</form>

                                            @elseif($spk->status === 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-light-info btn-view-spk"
                                                data-spk-id="{{ $spk->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
                                            <p><strong>Yang Bertanda tangan dibawah ini:</strong></p>
                                            <div class="row mb-2">
                                                <div class="col-2 fw-bold">Nama</div>
                                                <div class="col-8" id="view-sender"></div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-2 fw-bold">Divisi</div>
                                                <div class="col-8" id="view-idvsender"></div>
                                            </div>
                                            <hr>
                                            <p><strong>Dengan ini diperintahkan kepada:</strong></p>
                                            <div id="view-receivers"></div>
                                            <hr>
                                            <p><strong>Untuk melaksanakan pekerjaan:</strong></p>
                                            <p id="view-subject"></p>
                                            <p><strong>Deskripsi</strong></p>
                                            <p id="view-description" style="text-align: justify;"></p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-view-spk').forEach(button => {
                button.addEventListener('click', function() {
                    const spkId = this.dataset.spkId;
                    fetch(`/dashboard/spk/${spkId}?all_receivers=1`)
                        .then(res => res.json())
                        .then(data => {
                            const spk = data.workorder;

                            // SPK
                            document.getElementById('view-number').textContent = spk.number;
                            document.getElementById('view-sender').textContent =
                                ": " + spk.sender.name;
                            document.getElementById('view-idvsender').textContent =
                                ": " + spk.sender.employee.division.name;
                            document.getElementById('view-subject').textContent =
                                spk.subject;
                            document.getElementById('view-description').textContent =
                                spk.description;

                            const container = document.getElementById('view-receivers');
                            container.innerHTML = '';

                            // RECEIVERS (URUT & BLOK)
                            data.receivers.forEach((r, index) => {
                                container.innerHTML += `
                            <div class="mb-3">
                                <div class="row mb-1">
                                    <div class="col-2 fw-bold">Nama</div>
                                    <div class="col-8">: ${r.user.name}</div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-2 fw-bold">NIK</div>
                                    <div class="col-8">: ${r.user.nik}</div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-2 fw-bold">Divisi</div>
                                    <div class="col-8">: ${r.user.employee.division.name}</div>
                                </div>
                            </div>
                            ${index < data.receivers.length - 1 ? '<hr>' : ''}
                        `;
                            });
                            new bootstrap.Modal(
                                document.getElementById('viewSpkModal')
                            ).show();
                        });
                });
            });
        });
    </script>



@endsection
