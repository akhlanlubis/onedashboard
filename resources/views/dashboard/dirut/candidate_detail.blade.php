@extends('dashboard.partials.layouts.master')

@section('title', 'Calon Kandidat')

@section('title-sub', 'Pages')
@section('pagetitle', 'Calon Kandidat')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header align-items-center">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-action-title mb-0">About</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Kontak</h6>
                        <div class="mb-8">
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Nama Lengkap:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_applicant->nama }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">NIK:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_applicant->nik }}</p>
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Tempat, Tanggal
                                        Lahir:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_applicant->tempat_lahir }},
                                        {{ $employee_applicant->tempat_lahir }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Suku:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_applicant->suku }}</p>
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Nomor Handphone:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_applicant->nomor_hp }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Email:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_applicant->email }}</p>
                                </div>
                            </div>
                        </div>
                        <h6 class="fs-16 mb-5">Berkas Pendukung</h6>
                        <div>
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout6" class="mb-2 mb-lg-0 text-muted">Foto:</label>
                                </div>
                                <div class="col-9">
                                    <a href="{{ asset('storage/' . $employee_applicant->foto) }}">
                                        <p class="mb-0 fw-medium">Lihat Foto</p>
                                    </a>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">File Pendukung:</label>
                                </div>
                                <div class="col-9">
                                    <a href="{{ asset('storage/' . $employee_applicant->file) }}">
                                        <p class="mb-0 fw-medium">Lihat File</p>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <h6 class="fs-16 mb-5 mt-5">Pengalaman Kerja</h6>
                        <div class="table-responsive" data-simplebar>
                            <table class="table text-nowrap table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Nomor</th>
                                        <th scope="col">Nama Perusahaan</th>
                                        <th scope="col">Posisi</th>
                                        <th scope="col">Tanggal Mulai</th>
                                        <th scope="col">Tanggal Selesai</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($work_experiences as $work_experience)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $work_experience->company_name }}</td>
                                            <td>{{ $work_experience->position }}</td>
                                            <td>{{ $work_experience->start_date }}</td>
                                            <td>{{ $work_experience->end_date }}</td>
                                            <td>{{ $work_experience->is_current ? 'Masih Bekerja' : 'Sudah Berhenti' }}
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

                        <h6 class="fs-16 mb-5 mt-5">Pengalaman Organisasi</h6>
                        <div class="table-responsive" data-simplebar>
                            <table class="table text-nowrap table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Nomor</th>
                                        <th scope="col">Nama Perusahaan</th>
                                        <th scope="col">Posisi</th>
                                        <th scope="col">Tanggal Mulai</th>
                                        <th scope="col">Tanggal Selesai</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($organizations as $organization)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $organization->organization_name }}</td>
                                            <td>{{ $organization->role }}</td>
                                            <td>{{ $organization->start_date }}</td>
                                            <td>{{ $organization->end_date }}</td>
                                            <td>{{ $organization->is_current ? 'Masih Bekerja' : 'Sudah Berhenti' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada data pelamar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                            <form action="{{ route('dirut_decline', $employee_applicant->id) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-light text-body"
                                    onclick="return confirm('Are you sure?')">
                                    Tolak
                                </button>
                            </form>

                            <form action="{{ route('dirut_approved', $employee_applicant->id) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary text-body"
                                    onclick="return confirm('Are you sure?')">
                                    Terima
                                </button>
                            </form>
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
