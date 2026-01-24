@extends('dashboard.partials.layouts.master')

@section('title', 'Lowongan Pekerjaan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Lowongan Pekerjaan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body p-6">
                        <form action="/dashboard/job_applications" method="POST" class="py-4" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="employee_requests" value="{{ $data->id }}">
                            <div class="row g-5">
                                <!-- Perusahaan -->
                                <div class="col-6">
                                    <label for="company_id" class="form-label">Perusahaan</label>
                                    <select id="company_id" name="company_id" class="form-select" required>
                                        <option value="">-- Pilih Perusahaan --</option>
                                        <option value="1">PT. Farika Riau Perkasa</option>
                                        <option value="2">PT. Amanah Nusa Garda Perkasa</option>
                                        <option value="3">PT. Fartrans Logistik Expressindo</option>
                                        <option value="4">PT. Bumi Indah Asri Persada</option>
                                        <option value="5">PT. Batu Anugrah Perkasa</option>
                                    </select>
                                    <div class="invalid-feedback">Silahkan Pilih.</div>
                                </div>

                                <!-- Judul Lowongan -->
                                <div class="col-6">
                                    <label for="title" class="form-label">Posisi</label>
                                    <input type="text" name="title" id="title" class="form-control" required
                                        value="{{ $data->posisi }}" readonly>
                                    <div class="invalid-feedback">Posisi yang dibuka wajib diisi.</div>
                                </div>

                                {{-- <!-- Deskripsi -->
                                <div class="col-12">
                                    <label for="description" class="form-label">Deskripsi Pekerjaan</label>
                                    <textarea name="description" id="description" class="form-control" rows="4"></textarea>
                                </div>

                                <!-- Persyaratan -->
                                <div class="col-12">
                                    <label for="requirements" class="form-label">Persyaratan</label>
                                    <textarea name="requirements" id="requirements" class="form-control" rows="3"></textarea>
                                </div> --}}

                                <!-- Jenis Pekerjaan -->
                                <div class="col-4">
                                    <label for="employment_type" class="form-label">Jenis Pekerjaan</label>
                                    <input type="text" id="employment_type" class="form-control" required
                                        value="{{ ucwords(str_replace('_', ' ', $data->employment_type)) }}" readonly>

                                    <input type="hidden" name="employment_type" value="{{ $data->employment_type }}">
                                </div>

                                <!-- Level Pengalaman -->
                                <div class="col-4">
                                    <label for="experience_level" class="form-label">Jenis Pengalaman</label>
                                    <input type="text"
                                        value="{{ ucwords(str_replace('_', ' ', $data->experience_level)) }}"
                                        class="form-control" readonly>

                                    <input type="hidden" name="experience_level" value="{{ $data->experience_level }}">
                                </div>

                                <!-- Pendidikan -->
                                <div class="col-4">
                                    <label for="education_level" class="form-label">Tingkat Pendidikan</label>
                                    <input type="text" name="education_level" id="education_level"
                                        value="{{ $data->pendidikan_minimal }}" class="form-control" readonly>
                                </div>

                                <!-- Gaji -->
                                <div class="col-4">
                                    <label for="salary_min" class="form-label">Gaji Minimum</label>
                                    @if (str_contains(strtolower($data->posisi), 'staff'))
                                        <input type="number" step="0.01" name="salary_min" id="salary_min"
                                            class="form-control" value="3600000" readonly>
                                    @else
                                        <input type="number" step="0.01" name="salary_min" id="salary_min"
                                            class="form-control" placeholder="Masukkan gaji minimum">
                                    @endif
                                </div>
                                <div class="col-4">
                                    <label for="salary_max" class="form-label">Gaji Maksimum</label>
                                    @if (str_contains(strtolower($data->posisi), 'staff'))
                                        <input type="number" step="0.01" name="salary_max" id="salary_max"
                                            class="form-control" value="3900000" readonly>
                                    @else
                                        <input type="number" step="0.01" name="salary_max" id="salary_max"
                                            class="form-control">
                                    @endif
                                </div>

                                <!-- Mata Uang -->
                                <div class="col-4">
                                    <label for="currency" class="form-label">Mata Uang</label>
                                    <input type="text" name="currency" id="currency" class="form-control"
                                        value="IDR">
                                </div>

                                <!-- Lokasi -->
                                <div class="col-6">
                                    <label for="location" class="form-label">Lokasi Kerja</label>
                                    <input type="text" name="location" id="location" class="form-control"
                                        placeholder="Kota / Area" value="{{ $data->lokasi }}" readonly>
                                </div>

                                <!-- Status Lowongan -->
                                <div class="col-6">
                                    <label for="vacancy_status" class="form-label">Status Lowongan</label>
                                    <select name="vacancy_status" id="vacancy_status" class="form-select">
                                        <option value="">-- Silahkan Pilih --</option>
                                        <option value="open">Open</option>
                                        <option value="closed">Closed</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="poster" class="form-label">Poster Lowongan</label>

                                    <div class="row">
                                        <div class="col-md-9">
                                            <input type="file" name="poster" id="poster" class="form-control">
                                        </div>

                                        <div class="col-md-3 d-grid">
                                            <button type="button" id="btn-generate" class="btn btn-success">
                                                <i class="fas fa-magic me-1"></i> Generate Poster Otomatis
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <input type="hidden" name="poster" id="poster_generated">
                                            <div id="poster_preview"></div>
                                        </div>
                                    </div>

                                    <small class="text-muted">Pilih salah satu: upload atau generate otomatis.</small>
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

    <script>
        document.getElementById('btn-generate').addEventListener('click', function() {

            let url = "{{ route('job.generatePoster', encrypt($data->id)) }}";

            fetch(url)
                .then(res => res.json())
                .then(res => {
                    if (res.success) {

                        // set ke hidden input untuk dikirim ke server
                        document.getElementById('poster_generated').value = res.value;

                        // tampilkan preview
                        document.getElementById('poster_preview').innerHTML = `
                            <img src="${res.path}" class="img-fluid mt-2" style="border:1px solid #ccc; max-height:300px;">
                        `;

                        // disable input file manual
                        document.getElementById('poster').disabled = true;
                    }
                });
        });
    </script>
@endsection
