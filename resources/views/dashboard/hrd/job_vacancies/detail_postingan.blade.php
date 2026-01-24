@extends('dashboard.partials.layouts.master')

@section('title', 'Detail Lowongan Pekerjaan')
@section('title-sub', 'Pages')
@section('pagetitle', 'Detail Lowongan Pekerjaan')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Detail Lowongan</h6>

                        <div class="mb-8">

                            {{-- Judul --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Judul Lowongan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium">{{ $employeeRequest->title }}</p>
                                </div>
                            </div>

                            {{-- Poster --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Poster:</label>
                                </div>
                                <div class="col-9">
                                    @if ($employeeRequest->poster)
                                        <a href="{{ asset('storage/' . $employeeRequest->poster) }}">
                                            <img src="{{ asset('storage/' . $employeeRequest->poster) }}" alt="Poster"
                                                class="img-fluid rounded" width="200">
                                        </a>
                                    @else
                                        <p class="fw-medium text-muted">Tidak ada poster</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Jenis Pekerjaan --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Jenis Pekerjaan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium text-capitalize">
                                        {{ str_replace('_', ' ', $employeeRequest->employment_type) }}</p>
                                </div>
                            </div>

                            {{-- Level Pengalaman --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Level Pengalaman:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium text-capitalize">{{ $employeeRequest->experience_level }}</p>
                                </div>
                            </div>

                            {{-- Pendidikan --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Pendidikan Minimal:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium">{{ $employeeRequest->education_level ?? '-' }}</p>
                                </div>
                            </div>

                            {{-- Gaji --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Rentang Gaji:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium">
                                        @if ($employeeRequest->salary_min && $employeeRequest->salary_max)
                                            {{ number_format($employeeRequest->salary_min, 0, ',', '.') }} -
                                            {{ number_format($employeeRequest->salary_max, 0, ',', '.') }}
                                            {{ $employeeRequest->currency }}
                                        @else
                                            Tidak disebutkan
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Lokasi --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Lokasi:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium">{{ $employeeRequest->location ?? '-' }}</p>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Status Lowongan:</label>
                                </div>
                                <div class="col-9">
                                    <span
                                        class="badge bg-{{ $employeeRequest->vacancy_status == 'open' ? 'success' : ($employeeRequest->vacancy_status == 'closed' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($employeeRequest->vacancy_status) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tanggal Posting --}}
                            <div class="row my-3">
                                <div class="col-3">
                                    <label class="text-muted">Diposting Pada:</label>
                                </div>
                                <div class="col-9">
                                    <p class="fw-medium">
                                        {{ $employeeRequest->created_at ? \Carbon\Carbon::parse($employeeRequest->created_at)->format('d M Y') : '-' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="row mt-5">
                                <div class="col-3">
                                    <a href="/dashboard/job_vacancies/{{ $employeeRequest->id }}/edit"
                                        class="btn btn-light-success border-success text-body">
                                        <i class="ri-edit-2-line me-1"></i> Ubah Data
                                    </a>

                                    <button type="button" class="btn btn-light-warning border-warning text-body"
                                        data-bs-toggle="modal" data-bs-target="#ubahStatusModal">
                                        <i class="ri-edit-2-line me-1"></i> Ubah Status
                                    </button>
                                </div>
                                <div class="col-9 text-end">
                                    <button class="btn btn-light-secondary border-secondary text-body"
                                        onclick="if (document.referrer !== '') { history.back(); } else { window.location.href='{{ url('/') }}'; }">
                                        <i class="ri-arrow-left-line me-1"></i> Kembali
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Modal Ubah Status -->
                    <div class="modal fade" id="ubahStatusModal" tabindex="-1" aria-labelledby="ubahStatusModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="ubahStatusModalLabel">Ubah Status Lowongan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <form action="{{ route('jobs.update', encrypt($employeeRequest->id)) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">
                                        <label class="form-label">Pilih Status:</label>
                                        <select name="vacancy_status" class="form-control" required>
                                            <option value="open"
                                                {{ $employeeRequest->vacancy_status == 'open' ? 'selected' : '' }}>Open
                                            </option>
                                            <option value="closed"
                                                {{ $employeeRequest->vacancy_status == 'closed' ? 'selected' : '' }}>Closed
                                            </option>
                                        </select>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>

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
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
