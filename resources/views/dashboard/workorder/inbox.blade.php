@extends('partials.layouts.master')
@section('title', 'Inbox SPK')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'SPK')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <!-- Info user yang login -->
        {{-- <div class="mb-4">
            <p>Name: {{ Auth::user()->name }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Division: {{ Auth::user()->division->name ?? '-' }}</p>
            <p>Role: {{ Auth::user()->role }}</p>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div> --}}

        <a href="{{ route('spk') }}" class="btn btn-primary mb-3">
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
                                    <th>Disetujui</th>
                                    <th>Nomor</th>
                                    <th>Subject</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($spks as $spk)
                                    @foreach ($spk->receivers as $receiver)
                                        <tr class="text-center">
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-medium">{{ $spk->sender->name ?? '-' }}</td>
                                            <td class="fw-medium">{{ $spk->approver->name }}</td>
                                            <td>{{ $spk->number }}</td>
                                            <td>{{ $spk->subject }}</td>

                                            <td>
                                                <button class="btn btn-sm btn-light-info btn-view-spk"
                                                    data-spk-id="{{ $spk->id }}"
                                                    data-receiver-id="{{ $receiver->id }}">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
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
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        // detail
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-view-spk').forEach(button => {
                button.addEventListener('click', function() {
                    let spkId = this.dataset.spkId;
                    let receiverId = this.dataset.receiverId;

                    fetch(`/spk/${spkId}?receiver_id=${receiverId}`)
                        .then(res => res.json())
                        .then(data => {
                            const spk = data.spk;
                            const receiver = data.receiver;

                            document.getElementById('view-sender').textContent = ": " + spk
                                .sender.name;
                            document.getElementById('view-idvsender').textContent = ": " + spk
                                .sender.division.name;
                            document.getElementById('view-number').textContent = spk.number;
                            document.getElementById('view-subject').textContent = spk.subject;
                            document.getElementById('view-description').textContent = spk
                                .description;

                            // Receiver
                            document.getElementById('view-receiver').textContent = ": " +
                                receiver.user.name;
                            document.getElementById('view-idreceiver').textContent = ": " +
                                receiver.user.nik;
                            document.getElementById('view-idvreceiver').textContent = ": " +
                                receiver.user.division.name;

                            // Tampilkan modal
                            let modal = new bootstrap.Modal(document.getElementById(
                                'viewSpkModal'));
                            modal.show();
                        });
                });
            });
        });
    </script>

@endsection
