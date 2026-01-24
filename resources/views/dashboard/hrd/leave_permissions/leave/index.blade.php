@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Calon Pegawai')

@section('title-sub', 'List')
@section('pagetitle', 'HRD')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
@endsection
@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <h5 class="card-title mb-0 flex-grow-1">Daftar Calon Pegawai PT. Farika Riau Perkasa</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-6">
                            <ul class="nav nav-pills" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ ($activeTab ?? 'cuti') == 'cuti' ? 'active' : '' }}"
                                        id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                                        type="button" role="tab" aria-controls="profile-tab-pane"
                                        aria-selected="false">Pengajuan Cuti</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ ($activeTab ?? '') == 'resignation' ? 'active' : '' }}"
                                        id="information-tab" data-bs-toggle="tab" data-bs-target="#information-tab-pane"
                                        type="button" role="tab" aria-controls="information-tab-pane"
                                        aria-selected="true">Pengajuan Pengunduran
                                        Diri</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade {{ ($activeTab ?? 'cuti') == 'cuti' ? 'show active' : '' }}"
                                id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Tanggal Mulai</th>
                                                <th scope="col">Tanggal Akhir</th>
                                                <th scope="col">Jenis</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($leaveRequests as $leaveRequest)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ $leaveRequest->user?->name ?? $leaveRequest->user_name }}</td>
                                                    <td>{{ $leaveRequest->start_date }}</td>
                                                    <td>{{ $leaveRequest->end_date }}</td>
                                                    <td><span
                                                            class="badge bg-warning">{{ ucwords(str_replace('_', ' ', $leaveRequest->type)) }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-success">{{ ucwords(str_replace('_', ' ', $leaveRequest->status)) }}</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('leave_request.detail', $leaveRequest->id) }}">
                                                            <span class="badge border border-success text-success"><i class="bi bi-eye"></i> Detail</span>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">Tidak ada data pelamar.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ ($activeTab ?? '') == 'resignation' ? 'show active' : '' }}"
                                id="information-tab-pane" role="tabpanel" aria-labelledby="information-tab" tabindex="0">
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Tanggal Pengajuan</th>
                                                <th scope="col">Status</th>
                                                {{-- <th scope="col">Action</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @forelse ($resignationRequests as $resignationRequest)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ $resignationRequest->user?->name ?? $resignationRequest->user_name }}
                                                    </td>
                                                    <td>{{ $resignationRequest->created_at }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-success">{{ ucwords(str_replace('_', ' ', $resignationRequest->status)) }}</span>
                                                    </td>
                                                    {{-- <td>
                                                        <a href="{{ route('leave_request.show', $leaveRequest->id) }}">
                                                            <span class="badge border border-success text-success"><i class="bi bi-eye"></i> Detail</span>
                                                        </a>
                                                    </td> --}}
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">Tidak ada data pelamar.</td>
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

        </div>
    </div>
    </main>
@endsection

@section('js')

    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/sortablejs/Sortable.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/ui/modal.init.js') }}"></script>
    <!--App js-->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
