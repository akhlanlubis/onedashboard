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
                        <form action="/dashboard/employee_requests" method="POST" class="py-4" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-5">

                                @php
                                    $roleName = Auth::user()->role->name;
                                    $parts = explode(' ', trim($roleName));
                                    $endPart = end($parts);
                                @endphp

                                <input type="hidden" name="jabatan_pemohon" value="{{ Auth::user()->employee->JABATAN }}">
                                <input type="hidden" name="departemen" value="{{ $endPart }}">
                                <input type="hidden" name="nama_pemohon" value="{{ Auth::user()->name }}">

                                <div class="col-lg-4">
                                    <label for="alasan" class="form-label">Alasan</label>
                                    <select id="alasan" name="alasan" class="form-select" required>
                                        <option selected disabled value="">-- Pilih Alasan --</option>
                                        <option value="Ganti Staff">Ganti Staff</option>
                                        <option value="Penambahan Staff">Penambahan Staff</option>
                                        <option value="Kebutuhan Ekspansi">Kebutuhan Ekspansi</option>
                                        <option value="Kebutuhan Cadangan">Kebutuhan Cadangan</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan pilih alasan pengajuan.
                                    </div>

                                    

                                </div>

                                <div class="col-lg-4">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="posisi" class="form-label">Posisi Yang Dibutuhkan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Posisi" class="form-control" id="posisi"
                                            required name="posisi">
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="tanggal_dibutuhkan" class="form-label">Tanggal Dibutuhkan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="date" placeholder="Tanggal Dibutuhkan" class="form-control"
                                            id="tanggal_dibutuhkan" required name="tanggal_dibutuhkan">
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="jumlah_karyawan" class="form-label">Jumlah Pengajuan Karyawan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="number" placeholder="Jumlah Karyawan" class="form-control"
                                            id="jumlah_karyawan" required name="jumlah_karyawan">
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="lokasi" class="form-label">Lokasi Penempatan</label>
                                    <select id="lokasi" name="lokasi" class="form-select" required>
                                        <option value="Kantor Pusat Pekanbaru">Kantor Pusat Pekanbaru</option>
                                        <option value="Kantor Cabang Palembang">Kantor Cabang Palembang</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan pilih pendidikan minimal.
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="pendidikan-minimal" class="form-label">Pendidikan Minimal</label>
                                    <select id="pendidikan-minimal" name="pendidikan_minimal" class="form-select" required>
                                        <option value="SD">SD</option>
                                        <option value="SMP">SMP</option>
                                        <option value="SMA">SMA / SMK</option>
                                        <option value="D3">Diploma (D3)</option>
                                        <option value="S1">Sarjana (S1)</option>
                                        <option value="S2">Magister (S2)</option>
                                        <option value="S3">Doktor (S3)</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan pilih pendidikan minimal.
                                    </div>
                                    <div id="jurusan-container" class="mt-2"></div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="usia" class="form-label">Usia Max<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="number" placeholder="Usia (masukkan angka dalam tahun)" class="form-control" id="usia"
                                            required name="usia">
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label for="validationCustom04" class="form-label">Jenis Kelamin</label>
                                    <select id="status-choice" name="jenis_kelamin">
                                        <option value="L">Laki - laki</option>
                                        <option value="P">Perempuan</option>
                                        <option value="L/P">Laki - laki / Perempuan</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label for="employment_type" class="form-label">Jenis Pekerjaan</label>
                                    <select id="jenis_pekerjaan" name="employment_type" required>
                                        <option value="full_time">Full Time</option>
                                        <option value="part_time">Part Time</option>
                                        <option value="contract">Contract</option>
                                        <option value="internship">Internship</option>
                                        <option value="freelance">Freelance</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label for="experience_level" class="form-label">Level Pengalaman</label>
                                    <select name="experience_level" id="experience_level" class="form-select" required>
                                        <option value="entry">Entry (0-2 tahun)</option>
                                        <option value="mid">Mid (3-5 tahun)</option>
                                        <option value="senior">Senior (6+ tahun)</option>
                                        <option value="manager">Manager (Minimal 5+ tahun)</option>
                                    </select>
                                </div>

                                <div class="col-lg-12">
                                    <label for="catatan_tambahan" class="form-label">Kualifikasi Tambahan<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="catatan_tambahan" id="catatan_tambahan" cols="30"
                                            rows="10"></textarea>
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
                                        <input class="form-control" type="file" id="formFile" required name="wla">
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
    <script src="{{ asset('assets/js/script.js') }}"></script>
@endsection
