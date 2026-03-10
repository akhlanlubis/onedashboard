@extends('dashboard.partials.layouts.master')

@section('title', 'Pengajuan karyawan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Pengajuan karyawan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body p-6">
                        <form action="/dashboard/employee_requests/{{ $employee_request->id }}" method="POST" class="py-4"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-5">

                                @php
                                    $roleName = Auth::user()->role->name;
                                    $parts = explode(' ', trim($roleName));
                                    $endPart = end($parts);
                                @endphp

                                <input type="hidden" name="jabatan_pemohon" value="{{ Auth::user()->employee->JABATAN }}">
                                <input type="hidden" name="departemen" value="{{ $endPart }}">
                                <input type="hidden" name="nama_pemohon" value="{{ Auth::user()->name }}">

                                <div class="col-lg-6">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="posisi" class="form-label">Posisi Yang Dibutuhkan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Posisi" class="form-control" id="posisi"
                                            required name="posisi" value="{{ $employee_request->posisi }}">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="tanggal_dibutuhkan" class="form-label">Tanggal Dibutuhkan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="date" placeholder="Tanggal Dibutuhkan" class="form-control"
                                            id="tanggal_dibutuhkan" required name="tanggal_dibutuhkan"
                                            value="{{ $employee_request->tanggal_dibutuhkan }}">
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="jumlah_karyawan" class="form-label">Jumlah Karyawan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="number" placeholder="Jumlah Karyawan" class="form-control"
                                            id="jumlah_karyawan" required name="jumlah_karyawan"
                                            value="{{ $employee_request->jumlah_karyawan }}">
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label for="lokasi" class="form-label">Lokasi</label>
                                    <select id="lokasi" name="lokasi" class="form-select" required>
                                        <option value="Kantor Pusat Pekanbaru"
                                            {{ $employee_request->lokasi == 'Kantor Pusat Pekanbaru' ? 'selected' : '' }}>
                                            Kantor Pusat Pekanbaru</option>
                                        <option value="Kantor Cabang Palembang"
                                            {{ $employee_request->lokasi == 'Kantor Cabang Palembang' ? 'selected' : '' }}>
                                            Kantor Cabang Palembang</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan pilih pendidikan minimal.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label for="pendidikan-minimal" class="form-label">Pendidikan Minimal</label>
                                    <select id="pendidikan-minimal" name="pendidikan_minimal" class="form-select" required>
                                        <option value="SD"
                                            {{ $employee_request->pendidikan_minimal == 'SD' ? 'selected' : '' }}>SD
                                        </option>
                                        <option value="SMP"
                                            {{ $employee_request->pendidikan_minimal == 'SMP' ? 'selected' : '' }}>SMP
                                        </option>
                                        <option value="SMA"
                                            {{ $employee_request->pendidikan_minimal == 'SMA' ? 'selected' : '' }}>SMA /
                                            SMK</option>
                                        <option value="D3"
                                            {{ $employee_request->pendidikan_minimal == 'D3' ? 'selected' : '' }}>Diploma
                                            (D3)</option>
                                        <option value="S1"
                                            {{ $employee_request->pendidikan_minimal == 'S1' ? 'selected' : '' }}>Sarjana
                                            (S1)</option>
                                        <option value="S2"
                                            {{ $employee_request->pendidikan_minimal == 'S2' ? 'selected' : '' }}>Magister
                                            (S2)</option>
                                        <option value="S3"
                                            {{ $employee_request->pendidikan_minimal == 'S3' ? 'selected' : '' }}>Doktor
                                            (S3)</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan pilih pendidikan minimal.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="usia" class="form-label">Usia<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Usia" class="form-control" id="usia"
                                            required name="usia" value="{{ $employee_request->usia }}">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="alasan" class="form-label">Alasan<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="alasan" id="alasan" cols="30" rows="10">{{ $employee_request->alasan }}</textarea>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="catatan_tambahan" class="form-label">Catatan Tambahan<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="catatan_tambahan" id="catatan_tambahan" cols="30"
                                            rows="10">{{ $employee_request->catatan_tambahan }}</textarea>
                                    </div>
                                </div>

                                <hr>
                                <div class="col-12 col-xl-12">
                                    <h5 class="card-title mb-3">WLA (Work Load Analysis)</h5>
                                    <p class="text-muted">
                                        Use the fields below to upload a file. Only PDF up to 2MB
                                        are allowed.
                                    </p>
                                    <div>
                                        <input class="form-control" type="file" id="formFile"
                                            name="wla" value="{{ $employee_request->wla }}">
                                        <small id="fileError" class="text-danger mt-2 d-block"></small>
                                    </div>
                                </div>

                                <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                    <button type="button"
                                        onclick="if (document.referrer !== '') { history.back(); } else { window.location.href='{{ url('/') }}'; }"
                                        class="btn btn-light-dark text-body">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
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
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
