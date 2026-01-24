@extends('dashboard.partials.layouts.master')

@section('title', 'Pengajuan Karyawan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Pengajuan Karyawan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-6 col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Detail</h6>

                        <div class="mb-8">
                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="nama_pemohon" class="mb-2 mb-lg-0 text-muted">Nama Pemohon:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->nama_pemohon }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="jabatan_pemohon" class="mb-2 mb-lg-0 text-muted">Jabatan Pemohon:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->jabatan_pemohon }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="departemen" class="mb-2 mb-lg-0 text-muted">Departemen:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->departemen }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="posisi" class="mb-2 mb-lg-0 text-muted">Posisi:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->posisi }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="jumlah_karyawan" class="mb-2 mb-lg-0 text-muted">Jumlah Karyawan:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->jumlah_karyawan }}</p>
                                </div>
                            </div>

                            {{-- <div class="row my-3">
                                <div class="col-3">
                                    <label for="status_karyawan" class="mb-2 mb-lg-0 text-muted">Status Karyawan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_request->status_karyawan }}</p>
                                </div>
                            </div> --}}

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="lokasi" class="mb-2 mb-lg-0 text-muted">Lokasi:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->lokasi }}</p>
                                </div>
                            </div>

                            {{-- <div class="row my-3">
                                <div class="col-3">
                                    <label for="tanggal_pengajuan" class="mb-2 mb-lg-0 text-muted">Tanggal Pengajuan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $employee_request->tanggal_pengajuan }}</p>
                                </div>
                            </div> --}}

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="tanggal_dibutuhkan" class="mb-2 mb-lg-0 text-muted">Tanggal
                                        Dibutuhkan:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->tanggal_dibutuhkan }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="alasan" class="mb-2 mb-lg-0 text-muted">Alasan:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->alasan }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="pendidikan_minimal" class="mb-2 mb-lg-0 text-muted">Pendidikan
                                        Minimal:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->pendidikan_minimal }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="usia" class="mb-2 mb-lg-0 text-muted">Usia:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->usia }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="jenis_kelamin" class="mb-2 mb-lg-0 text-muted">Jenis Kelamin:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->jenis_kelamin }}</p>
                                </div>
                            </div>

                            <div class="row my-3">
                                <div class="col-4">
                                    <label for="catatan_tambahan" class="mb-2 mb-lg-0 text-muted">Catatan Tambahan:</label>
                                </div>
                                <div class="col-8">
                                    <p class="mb-0 fw-medium">{{ $employee_request->catatan_tambahan }}</p>
                                </div>
                            </div>

                            @if ($employee_request->overall_status == 'pending')
                                @if (Auth::user()->role->name == 'Kasi IT')
                                    <div class="row mb-3">
                                        <div class="col-3">
                                            <a href="" class="btn btn-light-success border-success text-body">
                                                Edit Data
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="col-6 col-xl-6">
                @php
                    $employee_request = App\Models\EmployeeRequest::with('approvals.approver')->findOrFail(
                        $employee_request->id,
                    );
                @endphp

                <div class="card">
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Approval History</h6>

                        <div class="mb-8">
                            @foreach ($employee_request->approvals as $approval)
                                <div class="row my-3">
                                    <div class="col-3">
                                        <label class="mb-2 mb-lg-0 text-muted">{{ $approval->approver_role }}:</label>
                                    </div>
                                    <div class="col-9">
                                        <p class="mb-0 fw-medium">
                                            Status: {{ $approval->status }}<br>
                                            Tanggal: {{ $approval->updated_at->format('d M Y') }}<br>
                                            Komentar: {{ $approval->comments ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="col-6 col-xl-6">
                <h6 class="fs-16 mb-5">Approval History</h6>
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>Kadept:</strong> {{ ucfirst($employee_request->status_kadept) }}
                        @if ($employee_request->catatan_kadept)
                            <br><small>Catatan: {{ $employee_request->catatan_kadept }}</small>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Kadiv:</strong> {{ ucfirst($employee_request->status_kadiv) }}
                        @if ($employee_request->catatan_kadiv)
                            <br><small>Catatan: {{ $employee_request->catatan_kadiv }}</small>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Kadiv HR:</strong> {{ ucfirst($employee_request->status_kadiv_hr) }}
                        @if ($employee_request->catatan_kadiv_hr)
                            <br><small>Catatan: {{ $employee_request->catatan_kadiv_hr }}</small>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Dirut:</strong> {{ ucfirst($employee_request->status_dirut) }}
                        @if ($employee_request->catatan_dirut)
                            <br><small>Catatan: {{ $employee_request->catatan_dirut }}</small>
                        @endif
                    </li>
                </ul>
            </div>

            <div class="col-12">
                <form action="{{ route('employee_requests.approval', $employee_request->id) }}" method="POST"
                    class="py-4">
                    @csrf

                    @auth
                        @php
                            $role = Auth::user()->role->name;
                        @endphp

                        @if ($role === 'Kadept IT' && $employee_request->status_kadept == 'pending')
                            <hr>
                            <div class="col-lg-12">
                                <label class="form-label">Catatan Kadept</label>
                                <textarea name="catatan" class="form-control" rows="4" placeholder="Tulis catatan atau alasan...">{{ $employee_request->catatan_kadept }}</textarea>
                            </div>

                            <div class="col-lg-12 mt-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>

                            <div class="col-lg-12 d-flex justify-content-end gap-2 mt-4">
                                <button type="submit" class="btn btn-secondary">Simpan</button>
                            </div>
                        @elseif (
                            $role === 'Kadiv IT' &&
                                $employee_request->status_kadept == 'approved' &&
                                $employee_request->status_kadiv == 'pending')
                            <hr>
                            <div class="col-lg-12">
                                <label class="form-label">Catatan Kadiv</label>
                                <textarea name="catatan" class="form-control" rows="4">{{ $employee_request->catatan_kadiv }}</textarea>
                            </div>

                            <div class="col-lg-12 mt-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>

                            <div class="col-lg-12 d-flex justify-content-end gap-2 mt-4">
                                <button type="submit" class="btn btn-secondary">Simpan</button>
                            </div>
                        @elseif (
                            $role === 'Kadiv HR' &&
                                $employee_request->status_kadiv == 'approved' &&
                                $employee_request->status_kadiv_hr == 'pending')
                            <hr>
                            <div class="col-lg-12">
                                <label class="form-label">Catatan Kadiv HR</label>
                                <textarea name="catatan" class="form-control" rows="4">{{ $employee_request->catatan_kadiv_hr }}</textarea>
                            </div>

                            <div class="col-lg-12 mt-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>

                            <div class="col-lg-12 d-flex justify-content-end gap-2 mt-4">
                                <button type="submit" class="btn btn-secondary">Simpan</button>
                            </div>
                        @elseif (
                            $role === 'Direktur Utama' &&
                                $employee_request->status_kadiv_hr == 'approved' &&
                                $employee_request->status_dirut == 'pending')
                            <hr>
                            <div class="col-lg-12">
                                <label class="form-label">Catatan Dirut</label>
                                <textarea name="catatan" class="form-control" rows="4">{{ $employee_request->catatan_dirut }}</textarea>
                            </div>

                            <div class="col-lg-12 mt-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>

                            <div class="col-lg-12 d-flex justify-content-end gap-2 mt-4">
                                <button type="submit" class="btn btn-secondary">Simpan</button>
                            </div>
                        @endif
                    @endauth


                </form>
            </div>

            {{-- <div class="col-12">
                <hr>
                <h5>Riwayat Approval</h5>
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>Kadept:</strong> {{ ucfirst($employee_request->status_kadept) }}
                        @if ($employee_request->catatan_kadept)
                            <br><small>Catatan: {{ $employee_request->catatan_kadept }}</small>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Kadiv:</strong> {{ ucfirst($employee_request->status_kadiv) }}
                        @if ($employee_request->catatan_kadiv)
                            <br><small>Catatan: {{ $employee_request->catatan_kadiv }}</small>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Kadiv HR:</strong> {{ ucfirst($employee_request->status_kadiv_hr) }}
                        @if ($employee_request->catatan_kadiv_hr)
                            <br><small>Catatan: {{ $employee_request->catatan_kadiv_hr }}</small>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Dirut:</strong> {{ ucfirst($employee_request->status_dirut) }}
                        @if ($employee_request->catatan_dirut)
                            <br><small>Catatan: {{ $employee_request->catatan_dirut }}</small>
                        @endif
                    </li>
                </ul>
            </div> --}}
        </div>
        </main>

    @endsection

    @section('js')

        <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
        <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
        <!-- App js -->
        <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    @endsection
