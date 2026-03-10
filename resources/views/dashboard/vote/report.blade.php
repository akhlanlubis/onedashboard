@extends('dashboard.partials.layouts.master')

@section('title', 'Report Voting')
@section('title-sub', 'Analytics')
@section('pagetitle', 'Report')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Syne:wght@700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --slate-900: #0f172a;
            --glass-bg: rgba(255, 255, 255, 0.7);
        }

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* ===== MODERN TABS ===== */
        .nav-pills-custom {
            background: #e2e8f0;
            padding: 6px;
            border-radius: 16px;
            display: inline-flex;
            gap: 5px;
        }

        .nav-pills-custom .nav-link {
            border-radius: 12px;
            padding: 12px 24px;
            color: #64748b;
            font-weight: 700;
            transition: 0.3s;
            border: none;
        }

        .nav-pills-custom .nav-link.active {
            background: white;
            color: var(--emerald-600);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* ===== SEARCH & TABLE BOX ===== */
        .analytics-card {
            background: white;
            border-radius: 30px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.02);
        }

        .search-input-group {
            background: #f1f5f9;
            border-radius: 15px;
            padding: 5px 15px;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .search-input-group:focus-within {
            background: white;
            border-color: var(--emerald-500);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .search-input-group input {
            background: transparent;
            border: none;
            padding: 10px;
            outline: none;
            width: 100%;
        }

        /* ===== TABLE STYLING ===== */
        .table thead th {
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 800;
            color: #64748b;
            padding: 1.5rem 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .progress-mini {
            height: 8px;
            border-radius: 10px;
            background: #e2e8f0;
            width: 100px;
            overflow: hidden;
        }

        /* ===== CATEGORY CARDS ===== */
        .category-card-premium {
            background: white;
            border-radius: 28px;
            padding: 1.8rem;
            border: 1px solid #f1f5f9;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            display: block;
            text-decoration: none !important;
        }

        .category-card-premium:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.08);
            border-color: var(--emerald-500);
        }

        .icon-box {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            transition: 0.3s;
        }

        /* Variasi Warna Card */
        .cat-0 .icon-box {
            background: #ecfdf5;
            color: #10b981;
        }

        .cat-1 .icon-box {
            background: #eff6ff;
            color: #3b82f6;
        }

        .cat-2 .icon-box {
            background: #fef2f2;
            color: #ef4444;
        }

        .cat-3 .icon-box {
            background: #faf5ff;
            color: #a855f7;
        }

        .cat-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--slate-900);
            line-height: 1.3;
        }

        .btn-detail {
            background: white;
            border: 1px solid var(--emerald-500);
            color: var(--emerald-500);
            border-radius: 12px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background: var(--emerald-500);
            color: white;
            transform: scale(1.05);
        }

        /* ===== MODAL REDESIGN ===== */
        .modal-premium-content {
            border-radius: 35px;
            border: none;
            overflow: hidden;
        }

        .modal-premium-header {
            background: var(--emerald-500);
            color: white;
            padding: 2rem;
        }

        .list-vote-item {
            border-radius: 15px;
            margin-bottom: 8px;
            border: 1px solid #f1f5f9;
            transition: 0.2s;
        }

        .list-vote-item:hover {
            background: #f8fafc;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-5 px-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <h1 class="fw-800 text-dark mb-1" style="font-family: 'Syne'; letter-spacing: -1px;">Analytics Report</h1>
                <p class="text-muted mb-0">Monitor real-time voting activity and final results.</p>
            </div>

            <div class="mt-4 mt-md-0">
                <div class="nav nav-pills-custom" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
                        type="button" role="tab">
                        <i class="bi bi-people me-2"></i> Voter Participation
                    </button>
                    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                        type="button" role="tab">
                        <i class="bi bi-trophy me-2"></i> Winner Standings
                    </button>
                </div>
            </div>
        </div>

        <div class="tab-content mt-2" id="nav-tabContent">

            <div class="tab-pane fade show active" id="nav-home" role="tabpanel">
                <div class="analytics-card">
                    <div class="row mb-4 align-items-center">
                        <div class="col-md-4">
                            <div class="search-input-group d-flex align-items-center">
                                <i class="bi bi-search text-muted"></i>
                                <input type="text" id="customSearch" placeholder="Cari nama atau NIK...">
                            </div>
                        </div>
                        <div class="col-md-8 text-md-end mt-3 mt-md-0">
                            <span class="badge bg-emerald-soft text-success p-2 px-3 rounded-pill">
                                <i class="bi bi-info-circle me-1"></i> Total Kategori: {{ $totalKategori }}
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="alternative-pagination" class="table w-100">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Karyawan</th>
                                    <th>Status Progress</th>
                                    <th class="text-center">Total Suara</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($report as $index => $row)
                                    @php
                                        $percent = ($row->total_vote / $totalKategori) * 100;
                                        $statusColor =
                                            $percent == 100
                                                ? 'bg-success'
                                                : ($percent > 0
                                                    ? 'bg-warning'
                                                    : 'bg-danger');
                                    @endphp
                                    <tr>
                                        <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="avatar-sm me-3 bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold text-primary">
                                                    {{ substr($row->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $row->name }}</div>
                                                    <small class="text-muted">{{ $row->nik }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress progress-mini">
                                                    <div class="progress-bar {{ $statusColor }}"
                                                        style="width: {{ $percent }}%"></div>
                                                </div>
                                                <small
                                                    class="fw-bold {{ str_replace('bg-', 'text-', $statusColor) }}">{{ round($percent) }}%</small>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-800 text-dark">{{ $row->total_vote }}</span> <span
                                                class="text-muted">/ {{ $totalKategori }}</span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn-detail" data-bs-toggle="modal"
                                                data-bs-target="#voteDetailModal-{{ $row->id }}">
                                                View Detail
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="nav-profile" role="tabpanel">
                @php
                    $icons = [
                        'bi-person-badge',
                        'bi-person-gear',
                        'bi-award',
                        'bi-shield-check',
                        'bi-person-vcard',
                        'bi-truck',
                        'bi-clipboard-data',
                        'bi-check-circle',
                        'bi-cpu',
                        'bi-tools',
                        'bi-fire',
                        'bi-person-walking',
                    ];
                @endphp
                <div class="row g-4">
                    @foreach ($categories as $index => $category)
                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <a href="{{ route('vote.result', $category) }}"
                                class="category-card-premium cat-{{ $index % 4 }}">
                                <div class="icon-box">
                                    <i class="{{ $icons[$index] ?? 'bi-star' }}"></i>
                                </div>
                                <p class="text-muted small fw-bold mb-1">VIEW RESULTS</p>
                                <h5 class="cat-title mb-4">{{ $category->name }}</h5>

                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="text-emerald-600 fw-bold small">Klik untuk detail <i
                                            class="bi bi-arrow-right ms-1"></i></span>
                                    <div class="avatar-group d-flex">
                                        <div class="rounded-circle bg-light border border-white"
                                            style="width: 25px; height: 25px;"></div>
                                        <div class="rounded-circle bg-light border border-white ms-n2"
                                            style="width: 25px; height: 25px;"></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @foreach ($report as $row)
        <div class="modal fade" id="voteDetailModal-{{ $row->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal-premium-content shadow-lg">
                    <div class="modal-premium-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4 class="fw-bold mb-1 text-white">{{ $row->name }}</h4>
                                <p class="mb-0 text-white-50">Log aktivitas voting karyawan</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                    </div>
                    <div class="modal-body p-4">
                        @php
                            $votedIds = isset($votesByUser[$row->id])
                                ? $votesByUser[$row->id]->pluck('voting_category_id')->toArray()
                                : [];
                        @endphp

                        <div class="mb-4">
                            <h6 class="text-uppercase fw-800 fs-xs text-success mb-3" style="letter-spacing: 1px;">✅
                                COMPLETED ({{ count($votedIds) }})</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($categories as $cat)
                                    @if (in_array($cat->id, $votedIds))
                                        <div
                                            class="p-2 px-3 bg-success-subtle text-success rounded-pill border border-success-subtle small fw-bold">
                                            {{ $cat->name }}
                                        </div>
                                    @endif
                                @endforeach
                                @if (count($votedIds) == 0)
                                    <span class="text-muted small italic">Belum ada kategori yang dipilih.</span>
                                @endif
                            </div>
                        </div>

                        <hr class="opacity-50">

                        <div class="mb-2">
                            <h6 class="text-uppercase fw-800 fs-xs text-danger mb-3" style="letter-spacing: 1px;">❌
                                REMAINING</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($categories as $cat)
                                    @if (!in_array($cat->id, $votedIds))
                                        <div class="p-2 px-3 bg-light text-muted rounded-pill border small">
                                            {{ $cat->name }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button class="btn btn-light w-100 py-3 rounded-4 fw-bold" data-bs-dismiss="modal">Close
                            Analytics</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    </main>

@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            const table = $('#alternative-pagination').DataTable({
                dom: 'rtip',
                pageLength: 10,
                language: {
                    paginate: {
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                }
            });

            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Handle Deep Linking Tabs
            const params = new URLSearchParams(window.location.search);
            if (params.get('tab') === 'profile') {
                new bootstrap.Tab(document.querySelector('#nav-profile-tab')).show();
            }
        });
    </script>
@endsection
