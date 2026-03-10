@extends('dashboard.partials.layouts.master')

@section('title', 'Profile')

@section('title-sub', 'Profile')
@section('pagetitle', 'Profile')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div id="layout-wrapper">
        <div class="card overflow-hidden">
            <div class="card-body"></div>
            <div class="mt-2">
                <div class="card-body p-5">
                    <div class="d-flex flex-wrap align-items-start gap-5">
                        <div class="mt-n12 flex-shrink-0">
                            <div class="position-relative d-inline-block">
                                @if ($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar Image"
                                        class="h-128px w-128px border border-4 border-white shadow-lg">
                                @else
                                    <img src="{{ asset('assets/images/logo.png') }}" alt="Avatar Image"
                                        class="h-128px w-128px border border-4 border-white shadow-lg">
                                @endif

                                <span class="position-absolute profile-dot bg-success rounded-circle">
                                    <span class="visually-hidden">unread messages</span>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-5">
                                <h5 class="mb-1">{{ $user->name }} <i
                                        class="bi bi-patch-check-fill fs-16 ms-1 text-info"></i></h5>
                                <p class="text-muted fs-12 mb-0">{{ $user->employee->JABATAN }}</p>
                            </div>
                            <div class="row g-5 mt-2">
                                <div class="col-md-4 col-xl-4">
                                    <div class="d-flex gap-2">
                                        <i class="bi bi-map fs-16"></i>
                                        <p class="text-muted mb-2">Location</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->employee->BAGIAN }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-4">
                                    <div class="d-flex gap-2">
                                        <i class="bi bi-mailbox fs-16"></i>
                                        <p class="text-muted mb-2">Email</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->email }}</h6>
                                </div>
                                <div class="col-md-4 col-xl-4">
                                    <div class="d-flex gap-2">
                                        <i class="bi bi-telephone fs-16"></i>
                                        <p class="text-muted mb-2">Phone No</p>
                                    </div>
                                    <h6 class="mb-0">{{ $user->employee->TELEPON }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <ul class="nav nav-pills" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile-tab-pane" type="button" role="tab"
                                aria-controls="profile-tab-pane" aria-selected="false">Profile</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="information-tab" data-bs-toggle="tab"
                                data-bs-target="#information-tab-pane" type="button" role="tab"
                                aria-controls="information-tab-pane" aria-selected="true">Information</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="berkas-pendukung-tab" data-bs-toggle="tab"
                                data-bs-target="#berkas-pendukung-tab-pane" type="button" role="tab"
                                aria-controls="berkas-pendukung-tab-pane" aria-selected="true">Berkas Pendukung</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="riwayat_pengajuan_cuti-tab" data-bs-toggle="tab"
                                data-bs-target="#riwayat_pengajuan_cuti-tab-pane" type="button" role="tab"
                                aria-controls="riwayat_pengajuan_cuti-tab-pane" aria-selected="true">Pengajuan Cuti</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="riwayat_pengajuan_resign-tab" data-bs-toggle="tab"
                                data-bs-target="#riwayat_pengajuan_resign-tab-pane" type="button" role="tab"
                                aria-controls="riwayat_pengajuan_resign-tab-pane" aria-selected="true">Pengajuan Resign</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                        aria-labelledby="profile-tab" tabindex="0">
                        <div class="row">
                            <div class="col-12 col-xl-3">
                                <div class="card">
                                    <div class="card-header align-items-center">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="card-action-title mb-0">Work</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-6">
                                            <div class="d-flex justify-content-between mb-1">
                                                <h6 class="mb-0">{{ $user->employee->JABATAN }}</h6>
                                            </div>
                                            <p class="text-muted fs-12">{{ $user->employee->company->nama_company }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header align-items-center">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="card-action-title mb-0">Skills</h5>
                                        </div>
                                    </div>
                                    <div class="card-body d-flex flex-wrap gap-3">
                                        @php
                                            $skills = explode(',', $user->employee->SKILL);
                                        @endphp

                                        @if ($user->employee->SKILL === null || $user->employee->SKILL === '')
                                            <p class="text-muted fs-12">No skills listed.</p>
                                        @else
                                            @foreach ($skills as $skill)
                                                <span class="badge bg-secondary-subtle text-secondary">{{ trim($skill) }}
                                                    <a href="javascript:void(0)"><i
                                                            class="bi bi-x ms-1 link link-danger text-secondary fs-12"></i></a></span>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-xl-4">
                                <div class="card">
                                    <div class="card-header align-items-center">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="card-action-title mb-0">About</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="fs-16 mb-5">Contact Information</h6>
                                        <div class="mb-8">
                                            <div class="row my-3">
                                                <div class="col-3">
                                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Full
                                                        Name:</label>
                                                </div>
                                                <div class="col-9">
                                                    <p class="mb-0 fw-medium">{{ $user->name }}</p>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-3">
                                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Phone
                                                        No:</label>
                                                </div>
                                                <div class="col-9">
                                                    <p class="mb-0 fw-medium">{{ $user->employee->TELEPON }}</p>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-3">
                                                    <label for="firstNameLayout3" class="mb-2 mb-lg-0 text-muted">Address:
                                                    </label>
                                                </div>
                                                <div class="col-9">
                                                    <p class="mb-0 fw-medium">
                                                        {{ $user->employee->ALAMAT }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-3">
                                                    <label for="firstNameLayout4" class="mb-2 mb-lg-0 text-muted">Email:
                                                    </label>
                                                </div>
                                                <div class="col-9">
                                                    <a href="javascript:void(0)"
                                                        class="link link-primary fw-medium text-body">{{ $user->email }}</a>
                                                </div>
                                            </div>
                                        </div>
                                        <h6 class="fs-16 mb-5">Basic Information</h6>
                                        <div>
                                            <div class="row my-3">
                                                <div class="col-3">
                                                    <label for="firstNameLayout6"
                                                        class="mb-2 mb-lg-0 text-muted">BirthDay:</label>
                                                </div>
                                                <div class="col-9">
                                                    <p class="mb-0 fw-medium">{{ $user->employee->TEMPATLAHIR }},
                                                        {{ $user->employee->TGLLAHIR }}</p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-3">
                                                    <label for="firstNameLayout7"
                                                        class="mb-2 mb-lg-0 text-muted">Gender:</label>
                                                </div>
                                                <div class="col-9">
                                                    <p class="mb-0 fw-medium">{{ $user->employee->JENISKELAMIN }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-xl-5">
                                <div class="card">
                                    <div class="card-header align-items-center">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="card-action-title mb-0">Job experience</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline2">
                                            <ul>

                                                @forelse ($work_experiences as $work_experience)
                                                    <li class="card border-0 box">
                                                        <span></span>
                                                        <div class="title">{{ $work_experience->position }}</div>
                                                        <div class="sub-title">{{ $work_experience->company_name }}</div>
                                                        <div class="info">{{ $work_experience->description }}</div>
                                                        <div class="d-flex align-items-center gap-3">
                                                            <span class="text-muted fs-13"><i
                                                                    class="ri ri-time-fill me-1"></i>{{ $work_experience->start_date }}
                                                                - {{ $work_experience->end_date }}</span>
                                                            <span class="text-muted fs-13"><i
                                                                    class="ri ri-mac-fill me-1"></i>{{ $work_experience->location }}</span>
                                                        </div>
                                                    </li>

                                                @empty
                                                    <li class="card border-0 box">
                                                        <span></span>
                                                        <div class="title">No Work Experience Found</div>
                                                    </li>
                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade" id="information-tab-pane" role="tabpanel"
                        aria-labelledby="information-tab" tabindex="0">
                        <div class="card">
                            <div class="card-body p-6">
                                <form action="#" method="POST" class="py-4">
                                    <div class="row g-5">
                                        <div class="col-lg-4">
                                            <div class="tab-pane fade show active" id="html-label-input-required"
                                                role="tabpanel" aria-labelledby="html-label-input-required-tab"
                                                tabindex="0">
                                                <label for="labelInputRequired" class="form-label">Name<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" placeholder="Enter Your Name" class="form-control"
                                                    id="labelInputRequired" value="{{ $user->name }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="inputExample26" class="form-label">Email<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="form-icon">
                                                <input type="email" class="form-control" id="inputExample26"
                                                    value="{{ $user->email }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-label" for="contact-number">Contact Number</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="contact-number"
                                                    name="contact-number" value="{{ $user->employee->TELEPON }}"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-label" for="simple-date">Birthday:</label>
                                            <input type="text" class="form-control" id="simple-date"
                                                value="{{ $user->employee->TEMPATLAHIR }}, {{ $user->employee->TGLLAHIR }}">
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="validationCustom04" class="form-label">Gender</label>
                                            <input type="text" class="form-control" id="simple-date"
                                                name="simple-date" value="{{ $user->employee->JENISKELAMIN }}" readonly>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="website" class="form-label">Bagian<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="input-group">
                                                <input class="form-control" type="url" id="website" name="website"
                                                    value="{{ $user->employee->BAGIAN }}" readonly>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="website" class="form-label">Jabatan<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="input-group">
                                                <input class="form-control" type="url" id="website" name="website"
                                                    value="{{ $user->employee->JABATAN }}" readonly>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="addressInputLayout4" class="form-label">Address<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="form-group">
                                                <input class="form-control form-control-icon" id="addressInputLayout4"
                                                    value="{{ $user->employee->ALAMAT }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="addressInputLayout4" class="form-label">Salary<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="form-group">
                                                <input class="form-control form-control-icon" id="addressInputLayout4"
                                                    value="Rp. {{ number_format($user->employee->GAJIBULANAN, 0, ',', '.') }}"
                                                    readonly>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="berkas-pendukung-tab-pane" role="tabpanel"
                        aria-labelledby="berkas-pendukung-tab" tabindex="0">
                        <div class="card p-4">
                            <div class="row row-cols-2 row-cols-md-4 g-3">
                                <!-- Dokumen Foto -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="Foto">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docFoto">Foto</label>
                                    </div>
                                </div>
                                <!-- Dokumen KTP -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="KTP">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docKTP">KTP</label>
                                    </div>
                                </div>
                                <!-- Dokumen SIM -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="SIM">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docSIM">SIM</label>
                                    </div>
                                </div>
                                <!-- Dokumen NPWP -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="JAMSOSTEK">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docJAMSOSTEK">JAMSOSTEK</label>
                                    </div>
                                </div>
                                <!-- Tambahkan dokumen lain dengan cara yang sama -->

                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="Bank">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docBank">Bank</label>
                                    </div>
                                </div>
                                <!-- Dokumen KTP -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="Vaksin1">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docVaksin1">Vaksin 1</label>
                                    </div>
                                </div>
                                <!-- Dokumen SIM -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="Vaksin2">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docVaksin2">Vaksin 2</label>
                                    </div>
                                </div>
                                <!-- Dokumen NPWP -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="Vaksin3">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docVaksin3">Vaksin 3</label>
                                    </div>
                                </div>

                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="NPWP">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docNPWP">NPWP</label>
                                    </div>
                                </div>
                                <!-- Dokumen KTP -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="SuratSehat">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docSuratSehat">Surat Sehat</label>
                                    </div>
                                </div>
                                <!-- Dokumen SIM -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="SKCK">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docSKCK">SKCK</label>
                                    </div>
                                </div>
                                <!-- Dokumen NPWP -->
                                <div class="col text-center">
                                    <img src="http://localhost:8002/storage/uploads/job_applications/os1ciS76iwGOxXfOc9almPGt1dcWU0Zx9Mx6T6uA.png"
                                        class="img-thumbnail mb-1" alt="KK">
                                    <div class="form-check">
                                        <label class="form-check-label" for="docKK">KK</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pengajuan Cuti --}}
                    <div class="tab-pane fade" id="riwayat_pengajuan_cuti-tab-pane" role="tabpanel"
                        aria-labelledby="riwayat_pengajuan_cuti-tab" tabindex="0">
                        <div class="card card-h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0"> Daftar Pengajuan Cuti </h5>
                            </div>
                            <div class="card-body">
                                <!-- start:: Bordered Table -->
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Tanggal Mulai</th>
                                                <th scope="col">Tanggal Selesai</th>
                                                <th scope="col">Tipe</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($leave_requests as $leave_request)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ Carbon\Carbon::parse($leave_request->start_date)->format('d F Y') }}
                                                    </td>
                                                    <td>{{ Carbon\Carbon::parse($leave_request->end_date)->format('d F Y') }}
                                                    </td>
                                                    <td><span
                                                            class="badge border border-primary text-primary">{{ ucwords($leave_request->type) }}
                                                            Leave</span></td>
                                                    <td>
                                                        @if ($leave_request->status == 'pending')
                                                            <span
                                                                class="badge border border-warning text-warning">{{ ucwords($leave_request->status) }}</span>
                                                        @elseif ($leave_request->status == 'approved')
                                                            <span
                                                                class="badge border border-success text-success">{{ ucwords($leave_request->status) }}</span>
                                                        @elseif ($leave_request->status == 'rejected')
                                                            <span
                                                                class="badge border border-danger text-danger">{{ ucwords($leave_request->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('leave_request_form.index', $leave_request->id) }}"
                                                            target="_blank"
                                                            class="btn btn-light-secondary border-secondary icon-btn-sm"
                                                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                            data-bs-placement="top" data-bs-title="View">
                                                            <i class="bi bi-eye"></i>
                                                        </a>

                                                        <a href="{{ route('leave_request.edit', $leave_request->id) }}" class="btn btn-light-primary border-primary icon-btn-sm" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                            data-bs-placement="top" data-bs-title="Edit"><i class="ri-edit-2-line"></i></a>

                                                        <form action="{{ route('leave_request.destroy', $leave_request->id) }}" class="d-inline-block" method="post">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" 
                                                                class="btn btn-light-danger border-danger icon-btn-sm" onclick="return alert('Are you sure?')">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">No data found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                </div>
                                <!-- end:: Bordered Table -->
                            </div>
                        </div>
                    </div>

                    {{-- Pengajuan Resign --}}
                    <div class="tab-pane fade" id="riwayat_pengajuan_resign-tab-pane" role="tabpanel"
                        aria-labelledby="riwayat_pengajuan_resign-tab" tabindex="0">
                        <div class="card card-h-100">
                            <div class="card-header">
                                <h5 class="card-title mb-0"> Daftar Pengajuan Resign </h5>
                            </div>
                            <div class="card-body">
                                <!-- start:: Bordered Table -->
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Tanggal Pengajuan</th>
                                                <th scope="col">Alasan</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($resignation_requests as $resignation_request)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ Carbon\Carbon::parse($resignation_request->resign_date)->format('d F Y') }}
                                                    </td>
                                                    <td>{{ $resignation_request->reason }}
                                                    </td>
                                                    <td>
                                                        @if ($resignation_request->status == 'pending')
                                                            <span
                                                                class="badge border border-warning text-warning">{{ ucwords($resignation_request->status) }}</span>
                                                        @elseif ($resignation_request->status == 'approved')
                                                            <span
                                                                class="badge border border-success text-success">{{ ucwords($resignation_request->status) }}</span>
                                                        @elseif ($resignation_request->status == 'rejected')
                                                            <span
                                                                class="badge border border-danger text-danger">{{ ucwords($resignation_request->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td> 
                                                        <a href="{{ route('resignation_request.show', $resignation_request->id) }}"
                                                            class="btn btn-light-secondary border-secondary icon-btn-sm"
                                                            data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                            data-bs-placement="top" data-bs-title="View">
                                                            <i class="bi bi-eye"></i>
                                                        </a>

                                                        <a href="{{ route('resignation_request.edit', $resignation_request->id) }}" class="btn btn-light-primary border-primary icon-btn-sm" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-white"
                                                            data-bs-placement="top" data-bs-title="Edit"><i class="ri-edit-2-line"></i></a>

                                                        <form action="{{ route('resignation_request.destroy', $resignation_request->id) }}" class="d-inline-block" method="post">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" 
                                                                class="btn btn-light-danger border-danger icon-btn-sm" onclick="return alert('Are you sure?')">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">No data found</td>
                                                </tr>
                                            @endforelse

                                        </tbody>
                                    </table>

                                </div>
                                <!-- end:: Bordered Table -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->

@endsection

@section('js')

    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
