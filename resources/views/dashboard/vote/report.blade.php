@extends('dashboard.partials.layouts.master')

@section('title', 'Report Voting')

@section('title-sub', 'Vote')
@section('pagetitle', 'Report')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .category-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .green-0 {
            background: linear-gradient(135deg, #e8f5ef, #b7e4c7);
        }

        .green-1 {
            background: linear-gradient(135deg, #e6f4f1, #a8dadc);
        }

        .green-2 {
            background: linear-gradient(135deg, #ecfdf5, #86efac);
        }

        .category-card {
            border: 1px solid #a7f3d0;
            transition: all 0.25s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(16, 185, 129, 0.35);
        }

        .category-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #86efac);
        }

        .category-card .hover-text {
            opacity: 0;
            transform: translateY(5px);
            transition: .3s;
        }

        .category-card:hover .hover-text {
            opacity: 1;
            transform: translateY(0);
        }

        .category-card i {
            transition: transform .3s ease;
        }

        .category-card:hover i {
            transform: scale(1.1) rotate(-5deg);
        }

        .category-card {
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.85);
        }

        h5 {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .title-accent {
            display: inline-block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #86efac);
            border-radius: 2px;
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">


        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button"
                    role="tab" aria-controls="nav-home" aria-selected="true">Jumlah Voting Karywan</button>
                <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                    type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Hasil Voting</button>
                {{-- <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Contact</button>
    <button class="nav-link" id="nav-disabled-tab" data-bs-toggle="tab" data-bs-target="#nav-disabled" type="button" role="tab" aria-controls="nav-disabled" aria-selected="false" disabled>Disabled</button> --}}
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"
                tabindex="0">
                <div class="row mb-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Cari</label>
                        <input type="text" id="customSearch" class="form-control" placeholder="Cari data...">
                    </div>
                </div>
                <div class="table-responsive" data-simplebar>
                    <table id="alternative-pagination" class="table table-nowrap table-striped table-bordered w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jumlah Voting</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($report as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row->nik }}</td>
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->total_vote }} / {{ $totalKategori }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#voteDetailModal-{{ $row->id }}">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @foreach ($report as $row)
                    <div class="modal fade" id="voteDetailModal-{{ $row->id }}" tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">
                                        Detail Voting – {{ $row->name }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    @php
                                        $votedIds = isset($votesByUser[$row->id])
                                            ? $votesByUser[$row->id]->pluck('category_id')->toArray()
                                            : [];
                                    @endphp

                                    <div class="row">
                                        {{-- SUDAH VOTE --}}
                                        <div class="col-md-6">
                                            <h6 class="fw-bold text-success mb-3">✅ Sudah Voting</h6>
                                            <ul class="list-group">
                                                @foreach ($categories as $cat)
                                                    @if (in_array($cat->id, $votedIds))
                                                        <li class="list-group-item">
                                                            {{ $cat->name }}
                                                        </li>
                                                    @endif
                                                @endforeach

                                                @if (count($votedIds) === 0)
                                                    <li class="list-group-item text-muted">
                                                        Belum ada voting
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>

                                        {{-- BELUM VOTE --}}
                                        <div class="col-md-6">
                                            <h6 class="fw-bold text-danger mb-3">❌ Belum Voting</h6>
                                            <ul class="list-group">
                                                @foreach ($categories as $cat)
                                                    @if (!in_array($cat->id, $votedIds))
                                                        <li class="list-group-item">
                                                            {{ $cat->name }}
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
                <div class="container-fluid py-4">


                    <div class="mb-4 position-relative">
                        <h4 class="fw-semibold mb-1 text-dark">
                            🏆 Hasil Voting Karyawan Terfavorit
                        </h4>
                        <p class="text-muted mb-2">
                            Pilih karyawan terbaik di setiap kategori
                        </p>
                        <span class="title-accent"></span>
                    </div>

                    @php
                        $icons = [
                            'bi-person-badge-fill', // KEPALA BAGIAN KANTOR TERFAVORIT
                            'bi-person-lines-fill', // STAFF KANTOR TERFAVORIT
                            'bi-person-check-fill', // KEPALA BP TERFAVORIT
                            'bi-shield-check', // KEPALA QC TERFAVORIT
                            'bi-person-badge-fill', // KEPALA BAGIAN TERFAVORIT
                            'bi-truck', // SUPIR TERFAVORIT
                            'bi-clipboard2-check-fill', // ADMIN & LOGISTIK TERFAVORIT
                            'bi-clipboard-check', // QC TERFAVORIT
                            'bi-gear-fill', // OPERATOR TERFAVORIT
                            'bi-tools', // MEKANIK TERFAVORIT
                            'bi-hammer', // TEKNISI LAS TERFAVORIT
                            'bi-person-fill', // HELPER TERFAVORIT
                        ];
                    @endphp

                    <div class="row">
                        @foreach ($categories as $index => $category)
                            <div class="col-sm-4 mb-4">
                                <a href="{{ route('vote.result', $category) }}" class="text-decoration-none text-dark">
                                    <div class="card h-100 overflow-hidden category-card green-{{ $index % 3 }}">
                                        <div class="card-body position-relative">
                                            <div class="d-flex justify-content-between align-items-start mb-4">
                                                <div>
                                                    <p class="text-muted mb-1">Kategori</p>
                                                    <h5 class="fw-semibold text-uppercase mb-0">
                                                        {{ $category->name }}
                                                    </h5>
                                                </div>
                                                <div
                                                    class="h-48px w-48px d-flex justify-content-center align-items-center bg-white bg-opacity-70 fs-5 rounded-circle shadow-sm">
                                                    <i class="bi {{ $icons[$index] }} text-success"></i>
                                                </div>
                                            </div>
                                            <div class="text-success fw-medium">
                                                Silahkan Pilih →
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>


                </div>
            </div>
            {{-- <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0">...</div>
  <div class="tab-pane fade" id="nav-disabled" role="tabpanel" aria-labelledby="nav-disabled-tab" tabindex="0">...</div> --}}
        </div>







    </div>
    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            const table = $('#alternative-pagination').DataTable({
                dom: 'rtip',
                pagingType: 'full_numbers',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                responsive: true,
                language: {
                    paginate: {
                        first: "<i class='bi bi-skip-backward'></i>",
                        last: "<i class='bi bi-skip-forward'></i>",
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                }
            });
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });
            $('#filterLokasi').on('change', function() {
                const lokasi = this.value;
                table.column(6).search(
                    lokasi ? '^' + lokasi + '$' : '',
                    true,
                    false
                ).draw();
                console.log(table.column(6).data().toArray());
            });
        });
    </script>
@endsection
