@extends('dashboard.partials.layouts.master')

@section('title', 'Ticketing')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Ticketing')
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
                        <h5 class="mb-0 fw-bold">Ticketing</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-3 ms-auto">
                        <a href="{{ route('ticketing.inbox') }}" class="btn btn-primary">
                            <i class="bi bi-inbox me-1"></i>Inbox Ticket
                        </a>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ticketModal">
                            <i class="bi bi-plus-lg me-1"></i>Add Ticket
                        </button>

                    </div>
                    <div class="modal fade" id="ticketModal" tabindex="-1">
                        <div class="modal-dialog modal-md modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                                            style="width:60px; height:60px;">
                                            <i class="bi bi-receipt"></i>
                                        </div>
                                        <h5 class="mb-0 fw-bold">Create Ticket</h5>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form method="POST" action="{{ route('ticketing.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="fw-bold mb-1">Subject</label>
                                                    <input name="name" type="text" class="form-control"
                                                        placeholder="Subject">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="fw-bold mb-1">Tujuan</label>
                                                    <select name="division_id" id="divisionSelect" class="form-select">
                                                        <option value="">Pilih Divisi</option>
                                                        @foreach ($divisions as $division)
                                                            <option value="{{ $division->id }}">{{ $division->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3" id="categoryDiv" style="display: none;">
                                                    <label class="fw-bold mb-1">Kategori</label>
                                                    <select name="category" id="categorySelect" class="form-select">
                                                        <option value="">Pilih Kategori</option>
                                                        <option value="absensi">Absensi</option>
                                                        <option value="android">Android</option>
                                                        <option value="website">Website</option>
                                                        <option value="desktop_app">Desktop App</option>
                                                        <option value="it_support">IT Support</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div id="dropArea"
                                                    class="border border-dark rounded d-flex flex-wrap gap-2 p-2 mb-3"
                                                    style="height:180px; cursor:pointer; overflow:auto;">
                                                    <span id="dropText" class="w-100 text-center">
                                                        Klik atau drop gambar
                                                    </span>
                                                    <div id="previewContainer" class="d-flex flex-wrap gap-2"></div>
                                                    <div id="addBox"
                                                        class="d-flex align-items-center justify-content-center border rounded"
                                                        style="width:80px; height:80px; font-size:32px; cursor:pointer;">
                                                        +
                                                    </div>
                                                </div>
                                                <input name="document[]" type="file" id="imageInput" class="d-none" accept="image/*">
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
                                    <th>Nama</th>
                                    <th>Tujuan</th>
                                    <th>Kategori</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ticketings as $ticketing)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $ticketing->user->name }}</td>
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

                                            <form action="{{ route('ticketing.destroy', $ticketing->id) }}"
                                                class="d-inline" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light-danger icon-btn-sm"
                                                    onclick="return confirm('are you sure??')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
                                            <label class="fw-bold mb-1 d-block">Lampiran</label>
                                            <div id="view-image-wrapper" class="d-flex flex-wrap gap-2"
                                                style="display:none; cursor:pointer;">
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

    <!-- Modal Fullscreen Preview Document-->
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
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>


    <script>
        const dropArea = document.getElementById('dropArea');
        const input = document.getElementById('imageInput');
        const previewContainer = document.getElementById('previewContainer');
        const dropText = document.getElementById('dropText');
        const dataTransfer = new DataTransfer();

        dropArea.addEventListener('click', () => {
            input.click();
        });

        dropArea.addEventListener('dragover', e => {
            e.preventDefault();
            dropArea.classList.add('bg-light');
        });

        dropArea.addEventListener('dragleave', () => {
            dropArea.classList.remove('bg-light');
        });

        dropArea.addEventListener('drop', e => {
            e.preventDefault();
            dropArea.classList.remove('bg-light');
            addFiles(e.dataTransfer.files);
        });

        input.addEventListener('change', () => {
            addFiles(input.files);
        });

        function addFiles(files) {
            dropText.classList.add('d-none');
            Array.from(files).forEach(file => {
                if (!file.type.startsWith('image/')) return;
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;

                const reader = new FileReader();
                reader.onload = e => {
                    const wrapper = document.createElement('div');
                    wrapper.classList.add('position-relative', 'd-inline-block');

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.height = '80px';
                    img.style.width = '80px';
                    img.style.objectFit = 'cover';
                    img.classList.add('rounded');

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.classList.add('btn', 'btn-danger', 'btn-sm', 'position-absolute', 'top-0','end-0', 'p-0', 'm-1');
                    removeBtn.style.width = '20px';
                    removeBtn.style.height = '20px';
                    removeBtn.innerHTML = '<i class="bi bi-x"></i>';
                    removeBtn.addEventListener('click', () => {
                        const newDataTransfer = new DataTransfer();
                        Array.from(dataTransfer.files).forEach(f => {
                            if (f !== file) {
                                newDataTransfer.items.add(f);
                            }
                        });
                        dataTransfer.items.clear();
                        Array.from(newDataTransfer.files).forEach(f => dataTransfer.items.add(f));
                        input.files = dataTransfer.files;
                        wrapper.remove();
                        if (dataTransfer.files.length === 0) {
                            dropText.classList.remove('d-none');
                        }
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const viewButtons = document.querySelectorAll('.btn-view-ticket');
            const imageWrapper = document.getElementById('view-image-wrapper');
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
                            imageWrapper.innerHTML = '';
                            if (data.documents && data.documents.length > 0) {
                                data.documents.forEach(doc => {
                                    if (!doc || doc.trim() === '') return;
                                    const img = document.createElement('img');
                                    img.src =
                                        `/assets/images/ticketing/${encodeURIComponent(doc)}`;
                                    img.alt = "Lampiran Ticket";
                                    img.classList.add('img-fluid', 'rounded', 'border');
                                    img.style.maxWidth = '150px';
                                    img.style.height = 'auto';
                                    img.style.cursor = 'pointer';

                                    img.addEventListener('click', () => {
                                        previewImage.src = img.src;
                                        const previewModal = new bootstrap
                                            .Modal(document.getElementById(
                                                'previewAttachmentModal'));
                                        previewModal.show();
                                    });
                                    imageWrapper.appendChild(img);
                                });
                                imageWrapper.style.display = 'flex';
                            } else {
                                imageWrapper.style.display = 'none';
                            }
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
    </script>

@endsection
