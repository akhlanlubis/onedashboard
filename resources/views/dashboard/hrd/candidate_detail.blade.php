@extends('dashboard.partials.layouts.master')

@section('title', 'Calon Kandidat')

@section('title-sub', 'Pages')
@section('pagetitle', 'Calon Kandidat')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    @if (session()->has('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header align-items-center">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-action-title mb-0">About</h5>

                            @if ($employee_applicant->status == 'pending')
                                <span class="badge bg-warning-subtle text-warning fs-12">
                                    Menunggu Persetujuan
                                </span>
                            @elseif ($employee_applicant->status == 'rejected')
                                <span class="badge bg-danger-subtle text-danger fs-12">
                                    Tidak Lolos
                                </span>
                            @elseif ($employee_applicant->status == 'approved_by_director')
                                <span class="badge bg-success-subtle text-success fs-12">
                                    Diterima oleh Direktur Utama untuk
                                    melakukan <strong>Tanda Tangan Kontrak</strong>
                                </span>
                            @elseif ($employee_applicant->status == 'approved')
                                <span class="badge bg-success-subtle text-success fs-12">
                                    Pelamar telah diterima dan resmi menjadi karyawan PT. Farika Riau Perkasa.
                                </span>
                            @elseif ($employee_applicant->status == 'pending_test_kelayakan')
                                <span class="badge bg-warning-subtle text-warning fs-12">
                                    Sedang menunggu hasil tes.
                                </span>
                            @elseif ($employee_applicant->status == 'lolos_test_kelayakan')
                                <span class="badge bg-success-subtle text-success fs-12">
                                    Lolos Psikotest dan Menunggu hasil wawancara.
                                </span>
                            @elseif ($employee_applicant->status == 'tes_kerja')
                                <span class="badge bg-success-subtle text-success fs-12">
                                    Pelamar telah di undang untuk melakukan Tes Kerja.
                                </span>
                            @elseif ($employee_applicant->status == 'ajukan_ke_direktur_utama')
                                <span class="badge bg-success-subtle text-success fs-12">
                                    Menunggu persetujuan Direktur Utama.
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Kontak</h6>
                        <div class="mb-8">
                            <div class="row my-3">
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Nama
                                                Lengkap:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">
                                                {{ ucwords(strtolower($employee_applicant->user->name)) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Universitas /
                                                Sekolah:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">
                                                {{ ucwords(strtolower($employee_applicant->institusi)) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">NIK:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">{{ $employee_applicant->NIK }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Jenjang:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">
                                                {{ ucwords(strtolower($employee_applicant->jenjang)) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Jabatan Yang
                                                Dilamar:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">{{ $employee_applicant->JABATAN }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Jurusan /
                                                IPK(Nilai):</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">
                                                {{ ucwords(strtolower($employee_applicant->jurusan)) }} /
                                                {{ ucwords(strtolower($employee_applicant->ipk)) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Alamat:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">{{ $employee_applicant->ALAMAT }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <div class="row">
                                        <div class="col-6 col-xl-6">
                                            <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Tahun Masuk -
                                                Tahun Lulus:</label>
                                        </div>
                                        <div class="col-6 col-xl-6">
                                            <p class="mb-0 fw-medium">
                                                {{ ucwords(strtolower($employee_applicant->tahun_masuk)) }} -
                                                {{ ucwords(strtolower($employee_applicant->tahun_lulus)) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h6 class="fs-16 mb-5">Berkas Pendukung</h6>
                        <div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="row my-3">
                                        <div class="col-3">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">KTP:</label>
                                        </div>
                                        <div class="col-9">
                                            <a href="{{ asset('storage/' . $employee_applicant->KTP) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="row my-3">
                                        <div class="col-3">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">Ijazah:</label>
                                        </div>
                                        <div class="col-9">
                                            <a href="{{ asset('storage/' . $employee_applicant->IJAZAH) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="row my-3">
                                        <div class="col-3">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">CV:</label>
                                        </div>
                                        <div class="col-9">
                                            <a href="{{ asset('storage/' . $employee_applicant->CV) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="row my-6">
                                        <div class="col-6">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">Pas
                                                Photo:</label>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ asset('storage/' . $employee_applicant->PASPHOTO) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="row my-3">
                                        <div class="col-6">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">Surat
                                                Lamaran:</label>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ asset('storage/' . $employee_applicant->SURATLAMARAN) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="row my-3">
                                        <div class="col-6">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">Surat Pengalaman
                                                Kerja:</label>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ asset('storage/' . $employee_applicant->SURATPENGALAMANKERJA) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="row my-3">
                                        <div class="col-6">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">Surat
                                                Lamaran:</label>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ asset('storage/' . $employee_applicant->SURATLAMARAN) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row my-3">
                                        <div class="col-3">
                                            <label for="firstNameLayout7" class="mb-2 mb-lg-0 text-muted">Transkrip
                                                Nilai:</label>
                                        </div>
                                        <div class="col-9">
                                            <a href="{{ asset('storage/' . $employee_applicant->TRANSKRIPNILAI) }}">
                                                <p class="mb-0 fw-medium">Lihat File</p>
                                            </a>
                                        </div>
                                    </div>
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

                        @auth
                            @if (Auth::user()->role->name == 'Staff HR')
                                @if ($employee_applicant->status == 'pending')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-light text-body" data-bs-toggle="modal"
                                            data-bs-target="#tidakLolosModal">
                                            Tidak Lolos
                                        </button>

                                        <button type="button" class="btn btn-primary text-light" data-bs-toggle="modal"
                                            data-bs-target="#lolosVerifikasiBerkasModal">
                                            Lolos Verifikasi Berkas dan Kirim Undangan Tes
                                        </button>
                                    </div>
                                @elseif ($employee_applicant->status == 'lolos_verifikasi_berkas')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-light text-body" data-bs-toggle="modal"
                                            data-bs-target="#tidakLolosModal">
                                            Tidak Lolos
                                        </button>

                                        <form action="{{ route('kirim_undangan_tes', $employee_applicant->id) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary text-body"
                                                onclick="return confirm ('Anda Yakin?')">
                                                Kirim Undangan Tes
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($employee_applicant->status == 'pending_test_kelayakan')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-light text-body" data-bs-toggle="modal"
                                            data-bs-target="#tidakLolosModal">
                                            Tidak Lolos
                                        </button>

                                        <button type="button" class="btn btn-primary text-light" data-bs-toggle="modal"
                                            data-bs-target="#interviewModal">
                                            Lolos Tes dan Kirim Undangan Interview
                                        </button>
                                    </div>
                                @elseif ($employee_applicant->status == 'ajukan_ke_direktur_utama')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <p class="btn btn-warning text-body">Menunggu Persetujuan Direktur Utama.</p>
                                    </div>
                                @elseif ($employee_applicant->status == 'lolos_test_kelayakan')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-light text-body" data-bs-toggle="modal"
                                            data-bs-target="#tidakLolosModal">
                                            Tidak Lolos
                                        </button>

                                        <button type="button" class="btn btn-success text-white" data-bs-toggle="modal"
                                            data-bs-target="#kontrakModal">
                                            Pelamar Siap Untuk Tes Kerja atau Tanda Tangan Kontrak
                                        </button>
                                    </div>
                                @elseif ($employee_applicant->status == 'rejected')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <p class="btn btn-light text-body">Ditolak.</p>
                                    </div>
                                @elseif ($employee_applicant->status == 'tes_kerja')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-light text-body" data-bs-toggle="modal"
                                            data-bs-target="#tidakLolosModal">
                                            Tidak Lolos
                                        </button>

                                        {{-- <button type="button" class="btn btn-success text-white" data-bs-toggle="modal"
                                            data-bs-target="#undanganTandaTanganKontrakModal">
                                            Kirim Undangan Tanda Tangan Kontrak
                                        </button> --}}

                                        <form action="{{ route('serahkan_ke_direktur_utama', $employee_applicant->id) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary text-light"
                                                onclick="return confirm ('Anda Yakin?')">
                                                Serahkan Ke Direktur Utama
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($employee_applicant->status == 'approved_by_director')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-success text-white" data-bs-toggle="modal"
                                            data-bs-target="#undanganTandaTanganKontrakModal">
                                            Kirim Undangan Tanda Tangan Kontrak
                                        </button>
                                    </div>
                                @elseif ($employee_applicant->status == 'approved')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <p class="btn btn-success text-light">
                                            Pelamar telah diterima dan resmi menjadi karyawan PT. Farika Riau Perkasa.
                                        </p>
                                    </div>
                                @else
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <p class="btn btn-light text-body">Diterima oleh Direktur Utama.</p>
                                    </div>
                                @endif
                            @elseif (Auth::user()->role->name == 'Direktur Utama')
                                @if ($employee_applicant->status == 'ajukan_ke_direktur_utama')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <button type="button" class="btn btn-light text-body" data-bs-toggle="modal"
                                            data-bs-target="#tidakLolosModal">
                                            Tidak Lolos
                                        </button>

                                        <form action="{{ route('approved_by_director', $employee_applicant->id) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary text-light">
                                                Setujui dan Terima Pelamar untuk melakukan tanda tangan kontrak
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($employee_applicant->status == 'test_kerja_or_ttd_kontrak')
                                    <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                        <p class="btn btn-success text-body">Pelamar Siap Untuk Tes Kerja atau Tanda Tangan
                                            Kontrak</p>
                                    </div>
                                @endif
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Atur Wawancara -->
    <div class="modal fade" id="interviewModal" tabindex="-1" aria-labelledby="interviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('lolos_verifikasi_berkas', $employee_applicant->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="interviewModalLabel">
                            Atur Wawancara untuk {{ $employee_applicant->user->name }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Jenis Wawancara</label>
                            <select name="interview_type" class="form-control" required id="interview_type">
                                <option value="">Pilih Jenis Wawancara</option>
                                <option value="online">Online (Zoom)</option>
                                <option value="offline">Offline (Kantor)</option>
                            </select>
                        </div>

                        <div class="mb-3" id="zoom_section" style="display:none;">
                            <label>Link Zoom</label>
                            <input type="text" name="zoom_link" class="form-control"
                                placeholder="https://zoom.us/..."
                                value="https://us06web.zoom.us/j/2787528043?pwd=qZK3GvUi37qa0v1U7OVekfbdbCAynU.1"
                                readonly />
                        </div>

                        <div class="mb-3" id="location_section" style="display:none;">
                            <label>Lokasi Interview</label>
                            <input type="text" name="interview_location" class="form-control"
                                value="Komplek Mall SKA, Jl. Soekarno - Hatta No.62-63 Blok E, Delima, Kec. Tampan, Kota Pekanbaru, Riau 28292. https://maps.app.goo.gl/YmWQ8QFAu4PnYCmZ8"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal & Waktu Interview</label>
                            <input type="datetime-local" name="interview_schedule" class="form-control" required />
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Kirim Undangan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Pilihan Tes Kerja / TTD Kontrak -->
    <div class="modal fade" id="kontrakModal" tabindex="-1" aria-labelledby="kontrakModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('pilih_test_atau_kontrak', $employee_applicant->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="kontrakModalLabel">Pilih Jenis Proses Akhir</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="mb-3">Pilih langkah berikut untuk pelamar
                            <strong>{{ $employee_applicant->user->name }}</strong>:
                        </p>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="final_step" id="testKerja"
                                value="tes_kerja" required>
                            <label class="form-check-label" for="testKerja">
                                Tes Kerja
                            </label>
                        </div>
                        {{-- <div class="form-check">
                            <input class="form-check-input" type="radio" name="final_step" id="ttdKontrak"
                                value="ttd_kontrak">
                            <label class="form-check-label" for="ttdKontrak">
                                Tanda Tangan Kontrak
                            </label>
                        </div> --}}

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="final_step"
                                id="serahkanKeDirekturUtama" value="ajukan_ke_direktur_utama">
                            <label class="form-check-label" for="serahkanKeDirekturUtama">
                                Serahkan Ke Direktur Utama
                            </label>
                        </div>

                        <div id="testKerjaSection" style="display: none;">
                            <div class="mt-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="datetime-local" name="start_date" id="start_date" class="form-control"
                                    required>
                            </div>

                            <div class="mt-3">
                                <label for="end_date" class="form-label">Tanggal Selesai</label>
                                <input type="datetime-local" name="end_date" id="end_date" class="form-control"
                                    required>
                            </div>
                        </div>

                        <div class="mt-3" style="display: none;" id="tandaTanganKontrakSection">
                            <label for="schedule" class="form-label">Tanggal & Waktu Pelaksanaan</label>
                            <input type="datetime-local" name="schedule" id="schedule" class="form-control" required>
                        </div>

                        <div id="keteranganSection">
                            <div class="mt-3">
                                <label for="location" class="form-label">Lokasi Pelaksanaan</label>
                                <input type="text" name="location" id="location" class="form-control" required
                                    placeholder="Contoh : Jl. Jend. Sudirman No. 1 (https://goo.gl/..)">
                            </div>

                            <div class="mt-3">
                                <label for="notes" class="form-label">Catatan (Opsional)</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2"
                                    placeholder="Tambahkan keterangan jika perlu..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Kirim Pemberitahuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal undangan TTD Kontrak -->
    <div class="modal fade" id="undanganTandaTanganKontrakModal" tabindex="-1"
        aria-labelledby="undanganTandaTanganKontrakModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('undangan_tanda_tangan_kontrak', $employee_applicant->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="undanganTandaTanganKontrakModalLabel">Tentukan tanggal undangan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mt-3">
                            <label for="schedule" class="form-label">Tanggal & Waktu Pelaksanaan</label>
                            <input type="datetime-local" name="schedule" id="schedule" class="form-control" required>
                        </div>

                        <div class="mt-3">
                            <label for="location" class="form-label">Lokasi Pelaksanaan</label>
                            <select name="location" id="location" class="form-select">
                                <option
                                    value="Komplek Mall SKA, Jl. Soekarno - Hatta No.62-63 Blok E, Delima, Kec. Tampan, Kota Pekanbaru, Riau 28292. https://maps.app.goo.gl/YmWQ8QFAu4PnYCmZ8">
                                    Kantor Pusat PT. Farika Riau Perkasa</option>
                                <option
                                    value="Pemaluan, Sepaku, Penajam North Paser Regency, East Kalimantan. https://maps.app.goo.gl/4rocCPEJvXgES8MY6">
                                    Batching Plan IKN</option>
                                <option
                                    value="Batang River, Air Sugihan, Ogan Komering Ilir Regency, South Sumatra. https://maps.app.goo.gl/tf1TiU9WGXBuLRm36">
                                    Batching Plan Baung</option>
                            </select>
                        </div>

                        <div class="mt-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="2"
                                placeholder="Tambahkan keterangan jika perlu..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Kirim Pemberitahuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tidak Lolos -->
    <div class="modal fade" id="tidakLolosModal" tabindex="-1" aria-labelledby="tidakLolosModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('tidak_lolos', $employee_applicant->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tidakLolosModalLabel">
                            Beri Alasan Tidak Lolos untuk {{ $employee_applicant->user->name }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <label for="notes" class="form-label">Alasan Tidak Lolos</label>
                        <input type="text" name="notes" id="notes" class="form-control" required
                            placeholder="Contoh : Berkas tidak lengkap.">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Kirim Pemberitahuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Lolos Verifikasi Berkas dan Kirim Undangan Tes -->
    <div class="modal fade" id="lolosVerifikasiBerkasModal" tabindex="-1"
        aria-labelledby="lolosVerifikasiBerkasModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('kirim_undangan_tes', $employee_applicant->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="lolosVerifikasiBerkasModalLabel">Setting User dan Undangan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div>
                            <label for="user" class="form-label">Pilih Grup User</label>
                            <select name="user_grup_id" id="user" class="form-select">
                                <option value="">Silahkan Pilih</option>
                                @foreach ($group_id as $group)
                                    <option value="{{ $group->grup_id }}">
                                        @if ($group->grup_nama == 'SUPIR')
                                            Non Staff
                                        @elseif ($group->grup_nama == 'UMUM')
                                            Umum
                                        @else
                                            Kepala
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-3">
                            <label for="schedule" class="form-label">Tanggal & Waktu Pelaksanaan</label>
                            <input type="datetime-local" name="schedule" id="schedule" class="form-control" required>
                        </div>

                        <div class="mt-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="2"
                                placeholder="Tambahkan keterangan jika perlu..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan & Kirim Pemberitahuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </main>
@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        const typeSelect = document.getElementById('interview_type');
        const zoomSection = document.getElementById('zoom_section');
        const locationSection = document.getElementById('location_section');

        const testKerja = document.getElementById('testKerja');
        const ttdKontrak = document.getElementById('ttdKontrak');
        const testKerjaSection = document.getElementById('testKerjaSection');
        const tandaTanganKontrakSection = document.getElementById('tandaTanganKontrakSection');
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const schedule = document.getElementById('schedule');
        const locationInput = document.getElementById('location');

        const serahkanKeDirekturUtama = document.getElementById('serahkanKeDirekturUtama');
        const keteranganSection = document.getElementById('keteranganSection');

        typeSelect.addEventListener('change', function() {
            if (this.value === 'online') {
                zoomSection.style.display = 'block';
                locationSection.style.display = 'none';
            } else {
                zoomSection.style.display = 'none';
                locationSection.style.display = 'block';
            }
        });

        testKerja.addEventListener('change', function() {
            if (this.checked) {
                testKerjaSection.style.display = 'block';
                tandaTanganKontrakSection.style.display = 'none';
                keteranganSection.style.display = 'block';

                startDate.required = true;
                endDate.required = true;
                schedule.required = false;
                locationInput.required = true;
            } else {
                testKerjaSection.style.display = 'none';
                tandaTanganKontrakSection.style.display = 'block';

                startDate.required = false;
                endDate.required = false;
                schedule.required = true;
            }
        });

        // ttdKontrak.addEventListener('change', function() {
        //     if (this.checked) {
        //         testKerjaSection.style.display = 'none';
        //         tandaTanganKontrakSection.style.display = 'block';
        //         keteranganSection.style.display = 'block';

        //         startDate.required = false;
        //         endDate.required = false;
        //         schedule.required = true;
        //     } else {
        //         testKerjaSection.style.display = 'block';
        //         tandaTanganKontrakSection.style.display = 'none';

        //         startDate.required = true;
        //         endDate.required = true;
        //         schedule.required = false;
        //     }
        // });

        serahkanKeDirekturUtama.addEventListener('change', function() {
            if (this.checked) {
                testKerjaSection.style.display = 'none';
                tandaTanganKontrakSection.style.display = 'none';
                keteranganSection.style.display = 'none';

                startDate.required = false;
                endDate.required = false;
                schedule.required = false;
                locationInput.required = false;
            }
        })
    </script>
@endsection
