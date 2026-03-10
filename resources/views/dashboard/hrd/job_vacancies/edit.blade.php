@extends('dashboard.partials.layouts.master')

@section('title', 'Edit Lowongan Pekerjaan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Edit Lowongan Pekerjaan')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body p-6">
                        <form action="/dashboard/job_applications/{{ $job_application->id }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-5">
                                <!-- Perusahaan -->
                                <div class="col-6">
                                    <label for="company_id" class="form-label">Perusahaan</label>
                                    <select id="company_id" name="company_id" class="form-select" required>
                                        <option value="">-- Pilih Perusahaan --</option>
                                        <option value="1" {{ $job_application->company_id == 1 ? 'selected' : '' }}>PT.
                                            Farika Riau Perkasa</option>
                                        <option value="2" {{ $job_application->company_id == 2 ? 'selected' : '' }}>PT.
                                            Amanah Nusa Garda Perkasa</option>
                                        <option value="3" {{ $job_application->company_id == 3 ? 'selected' : '' }}>PT.
                                            Fartrans Logistik Expressindo</option>
                                        <option value="4" {{ $job_application->company_id == 4 ? 'selected' : '' }}>PT.
                                            Bumi Indah Asri Persada</option>
                                        <option value="5" {{ $job_application->company_id == 5 ? 'selected' : '' }}>PT.
                                            Batu Anugrah Perkasa</option>
                                    </select>
                                    <div class="invalid-feedback">Silahkan Pilih.</div>
                                </div>

                                <!-- Judul Lowongan -->
                                <div class="col-6">
                                    <label for="title" class="form-label">Judul Lowongan</label>
                                    <input type="text" name="title" id="title" class="form-control" required
                                        value="{{ old('title', $job_application->title) }}">
                                </div>

                                <!-- Deskripsi -->
                                <div class="col-12">
                                    <label for="description" class="form-label">Deskripsi Pekerjaan</label>
                                    <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $job_application->description) }}</textarea>
                                </div>

                                <!-- Persyaratan -->
                                <div class="col-12">
                                    <label for="requirements" class="form-label">Persyaratan</label>
                                    <textarea name="requirements" id="requirements" class="form-control" rows="3">{{ old('requirements', $job_application->requirements) }}</textarea>
                                </div>

                                <!-- Poster -->
                                <div class="col-4">
                                    <label for="poster" class="form-label">Poster Lowongan</label>
                                    @if ($job_application->poster)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $job_application->poster) }}" alt="Poster"
                                                width="150" class="rounded">
                                        </div>
                                    @endif
                                    <input type="file" name="poster" id="poster" class="form-control">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti poster.</small>
                                </div>

                                <!-- Jenis Pekerjaan -->
                                <div class="col-3">
                                    <label for="employment_type" class="form-label">Jenis Pekerjaan</label>
                                    <select name="employment_type" id="employment_type" class="form-select">
                                        @foreach (['full_time' => 'Full Time', 'part_time' => 'Part Time', 'contract' => 'Contract', 'internship' => 'Internship', 'freelance' => 'Freelance'] as $key => $label)
                                            <option value="{{ $key }}"
                                                {{ $job_application->employment_type == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Level Pengalaman -->
                                <div class="col-3">
                                    <label for="experience_level" class="form-label">Level Pengalaman</label>
                                    <select name="experience_level" id="experience_level" class="form-select">
                                        @foreach (['entry' => 'Entry', 'mid' => 'Mid', 'senior' => 'Senior', 'manager' => 'Manager'] as $key => $label)
                                            <option value="{{ $key }}"
                                                {{ $job_application->experience_level == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Pendidikan -->
                                <div class="col-3">
                                    <label for="education_level" class="form-label">Tingkat Pendidikan</label>
                                    <input type="text" name="education_level" id="education_level" class="form-control"
                                        value="{{ old('education_level', $job_application->education_level) }}"
                                        placeholder="Contoh: S1, D3, SMA">
                                </div>

                                <!-- Gaji -->
                                <div class="col-3">
                                    <label for="salary_min" class="form-label">Gaji Minimum</label>
                                    <input type="number" step="0.01" name="salary_min" id="salary_min"
                                        class="form-control" value="{{ old('salary_min', $job_application->salary_min) }}">
                                </div>
                                <div class="col-3">
                                    <label for="salary_max" class="form-label">Gaji Maksimum</label>
                                    <input type="number" step="0.01" name="salary_max" id="salary_max"
                                        class="form-control" value="{{ old('salary_max', $job_application->salary_max) }}">
                                </div>

                                <!-- Mata Uang -->
                                <div class="col-2">
                                    <label for="currency" class="form-label">Mata Uang</label>
                                    <input type="text" name="currency" id="currency" class="form-control"
                                        value="{{ old('currency', $job_application->currency ?? 'IDR') }}">
                                </div>

                                <!-- Lokasi -->
                                <div class="col-4">
                                    <label for="location" class="form-label">Lokasi Kerja</label>
                                    <input type="text" name="location" id="location" class="form-control"
                                        value="{{ old('location', $job_application->location) }}"
                                        placeholder="Kota / Area">
                                </div>

                                <!-- Mode Kerja -->
                                <div class="col-3">
                                    <label for="work_mode" class="form-label">Mode Kerja</label>
                                    <select name="work_mode" id="work_mode" class="form-select">
                                        @foreach (['onsite' => 'Onsite', 'remote' => 'Remote', 'hybrid' => 'Hybrid'] as $key => $label)
                                            <option value="{{ $key }}"
                                                {{ $job_application->work_mode == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status Lowongan -->
                                <div class="col-3">
                                    <label for="vacancy_status" class="form-label">Status Lowongan</label>
                                    <select name="vacancy_status" id="vacancy_status" class="form-select">
                                        @foreach (['open' => 'Open', 'closed' => 'Closed', 'draft' => 'Draft'] as $key => $label)
                                            <option value="{{ $key }}"
                                                {{ $job_application->vacancy_status == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Tombol -->
                                <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                    <a href="/dashboard/job_applications" class="btn btn-light-dark text-body">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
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
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
