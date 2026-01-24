@extends('dashboard.partials.layouts.master')

@section('title', 'Inbox Ticketing')

@section('title-sub', 'Ticketing')
@section('pagetitle', 'Inbox')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@endsection

@section('content')

    <div id="layout-wrapper">
        <!-- Info user yang login -->
        {{-- <div class="mb-4">
            <p>Name: {{ Auth::user()->name }}</p>   
            <p>Name: {{ Auth::user()->id }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Division: {{ Auth::user()->employee->division->name ?? '-' }}</p>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div> --}}

        <a href="{{ route('ticketing.index') }}" class="btn btn-primary mb-3">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-primary py-3 bg-opacity-10">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            {{-- <i class="bi bi-receipt"></i> --}}
                            <i class="bi bi-inbox"></i>

                        </div>
                        <h5 class="mb-0 fw-bold">Inbox Ticket</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="card">
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Cari</label>
                            <input type="text" id="customSearch" class="form-control" placeholder="Cari ticket...">
                        </div>
                    </div>
                    <div class="table-box table-responsive">
                        <table id="alternative-pagination" class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>NIK</th>
                                    <th>Devisi Pengirim</th>
                                    <th>Devisi Tujuan</th>
                                    <th>Kategori</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ticketings as $ticketing)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $ticketing->user->name }}</td>
                                        <td class="fw-medium">{{ $ticketing->user->nik }}</td>
                                        <td class="fw-medium">
                                            {{ $ticketing->user->employee->division->name }}
                                        </td>
                                        <td class="fw-medium">{{ $ticketing->division->name }}</td>
                                        <td>{{ $ticketing->category ? str_replace('_', ' ', ucfirst($ticketing->category)) : '-' }}
                                        </td>
                                        <td>{{ $ticketing->name }}</td>
                                        <td>
                                            @if ($ticketing->status == 'OPEN')
                                                <span class="badge bg-primary">OPEN</span>
                                            @elseif($ticketing->status == 'IN_PROGRESS')
                                                <span class="badge bg-warning text-dark">IN PROGRESS</span>
                                            @elseif($ticketing->status == 'DONE')
                                                <span class="badge bg-success">DONE</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-light-info icon-btn-sm btn-view-ticket"
                                                data-id="{{ $ticketing->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light-warning icon-btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#ticketModal">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">
                                            Tidak ada data ticket
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="modal fade" id="ticketModal" tabindex="-1">
                            <div class="modal-dialog modal-md modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                                                style="width:60px; height:60px;">
                                                <i class="bi bi-receipt"></i>
                                            </div>
                                            <h5 class="mb-0 fw-bold">Ticketing</h5>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        @isset($ticketing)
                                            <form action="{{ route('ticketing.inbox.update', $ticketing->id) }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="row g-3">
                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label for="status" class="fw-bold mb-1">Status Ticket</label>
                                                            <select name="status" id="status" class="form-select" required>
                                                                <option value="OPEN"
                                                                    {{ $ticketing->status == 'OPEN' ? 'selected' : '' }}>
                                                                    OPEN
                                                                </option>
                                                                <option value="IN_PROGRESS"
                                                                    {{ $ticketing->status == 'IN_PROGRESS' ? 'selected' : '' }}>
                                                                    DALAM PROSES
                                                                </option>
                                                                <option value="DONE"
                                                                    {{ $ticketing->status == 'DONE' ? 'selected' : '' }}>
                                                                    SELESAI
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="mb-3">
                                                                <label class="fw-bold mb-1">Note</label>
                                                                <textarea name="note" class="form-control" rows="5" placeholder="Catatan..." required
                                                                    oninvalid="this.setCustomValidity('Catatan wajib diisi!')" oninput="this.setCustomValidity('')">{{ old('note', $ticketing->note) }}</textarea>
                                                                <!-- tampilkan error jika validasi gagal -->
                                                                @error('note')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-bs-dismiss="modal">Back</button>
                                                    <button type="submit" class="btn btn-primary">
                                                        Update
                                                    </button>
                                                </div>
                                            </form>
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="viewTicketModal" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                                                style="width:60px; height:60px;">
                                                <i class="bi bi-receipt"></i>
                                            </div>
                                            <h5 class="mb-0 fw-bold">Detail Ticket</h5>
                                            <small class="text-muted" id="view-created-at-header">-</small>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="d-flex gap-3 mb-3">
                                            <div class="flex-fill">
                                                <label class="fw-bold mb-1">Tujuan</label>
                                                <div id="view-division" class="form-control"></div>
                                            </div>

                                            <div class="flex-fill">
                                                <label class="fw-bold mb-1">Kategori</label>
                                                <div id="view-category" class="form-control"></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Subject</label>
                                            <div id="view-subject" class="form-control"></div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Keterangan</label>
                                            <div id="view-description" class="form-control" style="min-height:120px;">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="fw-bold mb-1 d-block">Lampiran Pengirim</label>
                                            <div id="view-image-gallery" class="d-grid gap-2"
                                                style="grid-template-columns: repeat(3, 1fr);">
                                                <!-- Gambar akan diinject via JS -->
                                                <small class="text-muted d-block mt-1">
                                                    Klik gambar untuk memperbesar
                                                </small>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold mb-1">Note Balasan</label>
                                            <div id="view-note" class="form-control" style="min-height:120px;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger"
                                            data-bs-dismiss="modal">Back</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Fullscreen Preview -->
    <div class="modal fade" id="previewAttachmentModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-flex justify-content-center align-items-center">
                    <img id="preview-attachment-image" class="img-fluid" alt="Preview Lampiran">
                </div>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('js')
    {{-- <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script> --}}
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script>
        $(document).ready(function() {
            const table = $('#alternative-pagination').DataTable({
                dom: 'rtip', // hilangkan search bawaan,
                pagingType: 'full_numbers',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                // responsive: true,
                language: {
                    paginate: {
                        first: "<i class='bi bi-skip-backward'></i>",
                        last: "<i class='bi bi-skip-forward'></i>",
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                }

            });

            // Search custom
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const viewButtons = document.querySelectorAll('.btn-view-ticket');

            // Document utama
            const imageWrapper = document.getElementById('view-image-wrapper');
            // const viewImage = document.getElementById('view-image');
            const gallery = document.getElementById('view-image-gallery');
            const previewImage = document.getElementById('preview-attachment-image');

            viewButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const ticketId = this.dataset.id;

                    fetch(`/dashboard/ticketing/${ticketId}`)
                        .then(res => {
                            if (!res.ok) throw new Error('Gagal fetch data');
                            return res.json();
                        })
                        .then(data => {
                            // Data umum
                            document.getElementById('view-created-at-header').innerText = data
                                .created_at ?
                                new Date(data.created_at).toLocaleString('id-ID', {
                                    dateStyle: 'medium',
                                    timeStyle: 'short'
                                }) :
                                '-';
                            document.getElementById('view-subject').innerText = data.name ??
                                '-';
                            document.getElementById('view-division').innerText = data.division
                                ?.name ?? '-';
                            document.getElementById('view-category').innerText = data.category ?
                                data.category.replace('_', ' ').replace(/\b\w/g, l => l
                                    .toUpperCase()) :
                                '-';
                            document.getElementById('view-description').innerText = data
                                .description ?? '-';
                            document.getElementById('view-note').innerText = data.note ?? '-';

                            // 
                            // Gallery lampiran
                            const gallery = document.getElementById('view-image-gallery');
                            gallery.innerHTML = '';
                            if (data.documents && data.documents.length > 0) {
                                data.documents.forEach(file => {
                                    const img = document.createElement('img');
                                    img.src =
                                        `/assets/images/ticketing/${encodeURIComponent(file)}`;
                                    img.className = 'img-fluid rounded border';
                                    img.style.cursor = 'pointer';
                                    img.style.width = '100%';
                                    img.style.height = '150px';
                                    img.style.objectFit = 'cover';
                                    img.addEventListener('click', () => {
                                        const previewModal = new bootstrap
                                            .Modal(document.getElementById(
                                                'previewAttachmentModal'));
                                        document.getElementById(
                                                'preview-attachment-image')
                                            .src = img.src;
                                        previewModal.show();
                                    });
                                    gallery.appendChild(img);
                                });
                            } else {
                                gallery.innerHTML =
                                    '<p class="text-muted">Tidak ada lampiran</p>';
                            }

                            // Tampilkan modal ticket
                            const modal = new bootstrap.Modal(document.getElementById(
                                'viewTicketModal'));
                            modal.show();
                        })
                        .catch(err => {
                            console.error(err);
                            alert('Gagal mengambil data ticket.');
                        });
                });
            });

            // // Preview modal document utama
            // imageWrapper.addEventListener('click', () => {
            //     const previewModal = new bootstrap.Modal(document.getElementById('previewAttachmentModal'));
            //     previewModal.show();
            // });

        });

        document.getElementById('divisionSelect').addEventListener('change', function() {
            const categoryDiv = document.getElementById('categoryDiv');
            if (this.value === '1') {
                categoryDiv.style.display = 'block';
            } else {
                categoryDiv.style.display = 'none';
                document.getElementById('categorySelect').value = '';
            }
        });

        const dropArea = document.getElementById('dropArea');
        dropArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            dropArea.classList.add('bg-light');
        });
        dropArea.addEventListener('dragleave', function() {
            dropArea.classList.remove('bg-light');
        });
        dropArea.addEventListener('drop', function(e) {
            e.preventDefault();
            dropArea.classList.remove('bg-light');
            const file = e.dataTransfer.files[0];
            showPreview(file);
        });

        function previewFile(input) {
            const file = input.files[0];
            showPreview(file);
        }

        function showPreview(file) {
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('previewImage');
                const text = document.getElementById('dropText');

                img.src = e.target.result;
                img.classList.remove('d-none');
                text.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
