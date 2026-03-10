@extends('dashboard.partials.layouts.master')
@section('title', 'Detail Karyawan')
@section('title-sub', 'Detail Karyawan')
@section('pagetitle', 'Detail Karyawan')
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Header Profil */
        .profile-header {
            text-align: center;
            padding: 30px 20px;
            margin-bottom: 30px;
            background: linear-gradient(to right, #f37334, #ff915a);
            color: rgb(20, 2, 2);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .profile-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 4px solid #fff;
            object-fit: cover;
            margin-bottom: 15px;
            transition: transform 0.3s;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        .badge-status {
            font-size: 1em;
            margin-top: 5px;
        }

        /* Tabs */
        .nav-pills .nav-link {
            border-radius: 50px;
            margin-right: 5px;
            transition: all 0.3s;
        }

        .nav-pills .nav-link.active {
            background-color: #2F4F4F;
            color: white;
        }

        /* Card */
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .form-control {
            border-radius: 8px;
        }

        /* Tabel */
        .table thead th {
            background-color: #2F4F4F;
            color: white;
        }

        /* Checklist Dokumen */
        .form-check-input:checked {
            background-color: #2F4F4F;
            border-color: #2F4F4F;
        }
    </style>
@endsection

@section('content')

    <div class="container my-5">
        <!-- Header Profil -->
        <div class="profile-header"
            style="text-align: center; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); auto;">
            @if (!$employee->user->avatar)
                <img src="{{ asset('assets/images/test.jpg') }}" alt="Foto Karyawan" class="profile-img">
            @else
                <img src="{{ asset('storage/' . $employee->user->avatar) }}" alt="Foto Karyawan" class="profile-img">
            @endif
            <h2 class="mb-2" style="font-size: 1.5rem; font-weight: black; color: white;">
                {{ $employee->NAMA }}
            </h2>
            <span class="badge bg-success" style="font-size: 0.8rem; box-shadow: 2px 2px 6px rgba(0,0,0,0.5);">
                {{ $employee->user->name }} - {{ $employee->user->nik }}
            </span>
            <p style="margin: 5px 0 0; font-size: 1rem; color: white;">{{ $employee->position?->name ?? 'Belum di buat' }} -
                {{ $employee->BAGIAN }}
            </p>
        </div>

        <!-- Tab Navigasi -->
        <ul class="nav nav-pills mb-4" id="profileTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pribadi-tab" data-bs-toggle="tab" data-bs-target="#pribadi"
                    type="button">Data Pribadi</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button">Data
                    Pekerjaan</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orgtua-tab" data-bs-toggle="tab" data-bs-target="#orgtua" type="button">Data
                    Orang Tua</button>
            </li>
            {{-- <li class="nav-item" role="presentation">
                <button class="nav-link" id="gaji-tab" data-bs-toggle="tab" data-bs-target="#gaji" type="button">Gaji
                    & Pajak</button>
            </li> --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="bpjs-tab" data-bs-toggle="tab" data-bs-target="#bpjs" type="button">BPJS
                    & Jamsostek</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen"
                    type="button">Dokumen</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="penilai-tab" data-bs-toggle="tab" data-bs-target="#penilai"
                    type="button">Penilai</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="lainnya-tab" data-bs-toggle="tab" data-bs-target="#lainnya"
                    type="button">Lainnya</button>
            </li>
        </ul>

        <!-- Konten Tab -->
        <div class="tab-content" id="profileTabContent">
            <div class="tab-pane fade show active" id="pribadi">
                <div class="row g-3">
                    <!-- Identitas Dasar -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-person-badge"></i> Identitas Dasar</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Nama:</strong>
                                    <p class="form-control-plaintext">{{ $employee->user->name ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tempat Lahir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TEMPATLAHIR ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tanggal Lahir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TGLLAHIR ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Jenis Kelamin:</strong>
                                    <p class="form-control-plaintext">{{ $employee->JENISKELAMIN ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Agama:</strong>
                                    <p class="form-control-plaintext">{{ $employee->AGAMA ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Kebangsaan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->KEBANGSAAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Suku:</strong>
                                    <p class="form-control-plaintext">{{ $employee->SUKU ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>No KTP:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NOKTP ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>No KK:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NOKK ?? '-' }}</p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Alamat & Kontak -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-geo-alt"></i> Alamat & Kontak</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Alamat:</strong>
                                    <p class="form-control-plaintext">{{ $employee->ALAMAT ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Alamat Sesuai KTP:</strong>
                                    <p class="form-control-plaintext">{{ $employee->ALAMATKTP ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Telepon:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TELEPON ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Telepon Rumah:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TELEPONRUMAH ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Minat -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-lightning"></i> Skill, Minat & Hobi</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Skill:</strong>
                                    <p class="form-control-plaintext">{{ $employee->SKILL ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Cita-Cita:</strong>
                                    <p class="form-control-plaintext">{{ $employee->CITA ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Hobi:</strong>
                                    <p class="form-control-plaintext">{{ $employee->HOBI ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="info">
                <div class="row g-3">
                    <!-- Identitas Jabatan -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-briefcase"></i> Identitas Jabatan</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>NIK:</strong>
                                    <p class="form-control-plaintext">{{ $employee->user->nik ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Bagian:</strong>
                                    <p class="form-control-plaintext">{{ $employee->BAGIAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Jabatan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->JABATAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Golongan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->GOLONGAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Level Managerial:</strong>
                                    <p class="form-control-plaintext">{{ $employee->LEVELMANAJERIAL ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Kategori Jabatan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->KATEGORIJABATAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Golongan Gaji:</strong>
                                    <p class="form-control-plaintext">{{ $employee->GOLONGANGAJI ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Kerja & Kontrak -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-person-check"></i> Status Kerja & Kontrak</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Status:</strong>
                                    <p class="form-control-plaintext">{{ $employee->STATUS ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Status Kerja:</strong>
                                    <p class="form-control-plaintext">{{ $employee->STATUSKERJA ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Status Kontrak:</strong>
                                    <p class="form-control-plaintext">{{ $employee->STATUSKONTRAK ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nilai Kontrak:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NILAIKONTRAK ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tanggal Masuk Karyawan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TGLMASUKKARYAWAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>ID Jabatan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->IDJABATAN ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>ID Card:</strong>
                                    <p class="form-control-plaintext">{{ $employee->IDCARD ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Device ID:</strong>
                                    <p class="form-control-plaintext">{{ $employee->DEVICEID ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Klasifikasi Kerja:</strong>
                                    <p class="form-control-plaintext">{{ $employee->KLASIFIKASIKERJA ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nomor KTA:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NOKTA ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Masa Berlaku KTA:</strong>
                                    <p class="form-control-plaintext">{{ $employee->MASABERLAKUKTA ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Keterangan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->KETERANGAN ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lokasi & Operator -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-geo-alt"> </i>Lokasi & Operator</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Lokasi Gaji:</strong>
                                    <p class="form-control-plaintext">{{ $employee->LOKASIGAJI ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Lokasi:</strong>
                                    <p class="form-control-plaintext">{{ $employee->LOKASI ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Operator:</strong>
                                    <p class="form-control-plaintext">{{ $employee->OPERAT ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Orang Tua -->
            <div class="tab-pane fade" id="orgtua">
                <div class="row g-4">
                    <!-- Ayah -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-person"></i> Data Ayah</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Nama:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NAMAAYAH ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tempat Lahir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TEMPATLAHIRAYAH ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tanggal Lahir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TGLLAHIRAYAH ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Pendidikan Terakhir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PDDKAYAH ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Pekerjaan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PEKERJAANAYAH ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Alamat:</strong>
                                    <p class="form-control-plaintext">{{ $employee->ALAMATAYAH ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Penghasilan:</strong>
                                    <p class="form-control-plaintext">Rp
                                        {{ number_format($employee->PENGHASILANAYAH, 0, ',', '.') ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ibu -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-person-fill"></i> Data Ibu</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Nama:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NAMAIBU ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tempat Lahir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TEMPATLAHIRIBU ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tanggal Lahir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->TGLLAHIRIBU ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Pendidikan Terakhir:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PDDKIBU ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Pekerjaan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PEKERJAANIBU ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Alamat:</strong>
                                    <p class="form-control-plaintext">{{ $employee->ALAMATIBU ?? '-' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <strong>Penghasilan:</strong>
                                    <p class="form-control-plaintext">Rp
                                        {{ number_format($employee->PENGHASILANIBU, 0, ',', '.') ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gaji & Pajak -->
            <div class="tab-pane fade" id="gaji">
                <div class="card p-4">
                    <h5 class="mb-4"><i class="bi bi-wallet2"></i> Gaji & Pajak</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Komponen</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Gaji Pokok</td>
                                        <td>Rp {{ number_format($employee->GAJIPOKOK, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Gaji Bulanan</td>
                                        <td>Rp {{ number_format($employee->GAJIBULANAN, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Gaji Harian</td>
                                        <td>Rp {{ number_format($employee->GAJIHARIAN, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Gaji JP</td>
                                        <td>Rp {{ number_format($employee->GAJIJP, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tunjangan Jabatan</td>
                                        <td>Rp {{ number_format($employee->TJJABATAN, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tunjangan Natura</td>
                                        <td>Rp {{ number_format($employee->TJNATURA, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tunjangan Transportasi</td>
                                        <td>Rp {{ number_format($employee->TJTRANSPORT, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Tunjangan Keahlian</td>
                                        <td>Rp {{ number_format($employee->TJKEAHLIAN, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>TANPAJHT</td>
                                        <td>{{ $employee->TANPAJHT }}</td>
                                    </tr>
                                    <tr>
                                        <td>POTJKS</td>
                                        <td>Rp {{ number_format($employee->POTJKS, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Komponen</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Uang Makan</td>
                                        <td>Rp {{ number_format($employee->UANGMAKAN, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Bonus Produksi</td>
                                        <td>Rp {{ number_format($employee->BONUSPRODUKSI, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Insentif Harian</td>
                                        <td>Rp {{ number_format($employee->INSENTIFHARIAN, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>PTKP</td>
                                        <td>{{ $employee->PTKP }}</td>
                                    </tr>
                                    <tr>
                                        <td>Kelompok Pajak</td>
                                        <td>{{ $employee->KELOMPOKPAJAK }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nomor Rekening</td>
                                        <td>{{ $employee->NOREKENING }}</td>
                                    </tr>
                                    <tr>
                                        <td>Bank</td>
                                        <td>{{ $employee->BANK }}</td>
                                    </tr>
                                    <tr>
                                        <td>Atas Nama</td>
                                        <td>{{ $employee->ATASNAMA }}</td>
                                    </tr>
                                    <tr>
                                        <td>GAJIUMR</td>
                                        <td>{{ $employee->GAJIUMR }}</td>
                                    </tr>
                                    <tr>
                                        <td>STATUSFULLHK</td>
                                        <td>{{ $employee->STATUSFULLHK }}</td>
                                    </tr>
                                    <tr>
                                        <td>INISIAL</td>
                                        <td>{{ $employee->INISIAL }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BPJS & Jamsostek -->
            <div class="tab-pane fade" id="bpjs">
                <div class="row g-3">
                    <!-- Jamsostek -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-heart-pulse"></i> Jamsostek</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Gaji Jamsostek:</strong>
                                    <p class="form-control-plaintext">Rp
                                        {{ number_format($employee->GAJIJAMSOSTEK, 0, ',', '.') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nomor Jamsostek:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NOMORJAMSOSTEK }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nilai Jamsostek:</strong>
                                    <p class="form-control-plaintext">
                                        {{ number_format($employee->NILAIJAMSOSTEK, 2, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BPJS & Jaminan Sosial -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-hospital"></i> BPJS & Jaminan Sosial</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Fasilitas Kesehatan:</strong>
                                    <p class="form-control-plaintext">{{ $employee->FASKES ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nomor BPJS:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NOMORBPJS ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Asuransi:</strong>
                                    <p class="form-control-plaintext">{{ $employee->ASURANSI ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Jaminan Kematian (JKM):</strong>
                                    <p class="form-control-plaintext">Rp {{ number_format($employee->JKM, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Jaminan Kecelakaan Kerja (JKK):</strong>
                                    <p class="form-control-plaintext">Rp {{ number_format($employee->JKK, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Jaminan Kesejahteraan Sosial (JKS):</strong>
                                    <p class="form-control-plaintext">Rp {{ number_format($employee->JKS, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vaksin -->
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-shield-check"></i> Vaksinasi </h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <p>Vaksin I:</p>
                                    @if ($employee->VAKSIN1)
                                        <img src="{{ asset('storage/' . $employee->VAKSIN1) }}"
                                            class="img-thumbnail mb-1" alt="Foto">
                                    @else
                                        <p class="form-control-plaintext">-</p>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <p>Vaksin II:</p>
                                    @if ($employee->VAKSIN2)
                                        <img src="{{ asset('storage/' . $employee->VAKSIN2) }}"
                                            class="img-thumbnail mb-1" alt="Foto">
                                    @else
                                        <p class="form-control-plaintext">-</p>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <p>Vaksin III:</p>
                                    @if ($employee->VAKSIN3)
                                        <img src="{{ asset('storage/' . $employee->VAKSIN3) }}"
                                            class="img-thumbnail mb-1" alt="Foto">
                                    @else
                                        <p class="form-control-plaintext">-</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Dokumen dengan Preview Foto -->
            <div class="tab-pane fade" id="dokumen">
                <div class="card p-4">
                    <div class="row row-cols-2 row-cols-md-4 g-3">
                        <!-- Dokumen Foto -->
                        <div class="col text-center">
                            @if ($employee->FOTO)
                                <img src="{{ asset('storage/' . $employee->FOTO) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docFoto">Foto</label>
                            </div>
                        </div>
                        <!-- Dokumen KTP -->
                        <div class="col text-center">
                            @if ($employee->KTP)
                                <img src="{{ asset('storage/' . $employee->KTP) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docKTP">KTP</label>
                            </div>
                        </div>
                        <!-- Dokumen KK -->
                        <div class="col text-center">
                            @if ($employee->KK)
                                <img src="{{ asset('storage/' . $employee->KK) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docKK">KK</label>
                            </div>
                        </div>
                        <!-- Dokumen SIM -->
                        <div class="col text-center">
                            @if ($employee->SIM)
                                <img src="{{ asset('storage/' . $employee->SIM) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docSIM">SIM</label>
                            </div>
                        </div>
                        <!-- Dokumen SIO -->
                        <div class="col text-center">
                            @if ($employee->SIO)
                                <img src="{{ asset('storage/' . $employee->SIO) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docSIO">SIO</label>
                            </div>
                        </div>
                        <!-- Dokumen NPWP -->
                        <div class="col text-center">
                            @if ($employee->NPWP)
                                <img src="{{ asset('storage/' . $employee->NPWP) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docNPWP">NPWP</label>
                            </div>
                        </div>
                        <!-- Dokumen BPJS -->
                        <div class="col text-center">
                            @if ($employee->BPJS)
                                <img src="{{ asset('storage/' . $employee->BPJS) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docBPJS">BPJS</label>
                            </div>
                        </div>
                        <!-- Dokumen JAMSOSTEK -->
                        <div class="col text-center">
                            @if ($employee->JAMSOSTEK)
                                <img src="{{ asset('storage/' . $employee->JAMSOSTEK) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docJAMSOSTEK">JAMSOSTEK</label>
                            </div>
                        </div>
                        <!-- Dokumen Surat Sehat -->
                        <div class="col text-center">
                            @if ($employee->SURATSEHAT)
                                <img src="{{ asset('storage/' . $employee->SURATSEHAT) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docSURATSEHAT">SURAT SEHAT</label>
                            </div>
                        </div>
                        <!-- Dokumen SKCK -->
                        <div class="col text-center">
                            @if ($employee->SKCK)
                                <img src="{{ asset('storage/' . $employee->SKCK) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docSKCK">SKCK</label>
                            </div>
                        </div>
                        <!-- Dokumen SKBN -->
                        <div class="col text-center">
                            @if ($employee->SKBN)
                                <img src="{{ asset('storage/' . $employee->SKBN) }}" class="img-thumbnail mb-1"
                                    alt="Foto">
                            @else
                                <p class="form-control-plaintext">-</p>
                            @endif
                            <div class="form-check">
                                <label class="form-check-label" for="docSKBN">SKBN</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penilai -->
            <div class="tab-pane fade" id="penilai">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3"><i class="bi bi-pencil-square"></i> Penilai</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <strong>Penilai 1:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PENILAI_1 ?? '-' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Penilai 2:</strong>
                                    <p class="form-control-plaintext">Semua Tugas Yang Diselesaikan</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Penilai 3:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PENILAI_3 ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lainnya -->
            <div class="tab-pane fade" id="lainnya">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card shadow-sm p-4 mb-4">
                            <h5 class="mb-3">Data Lainnya</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong class="d-block">AKTIF:</strong>
                                    <span class="badge bg-{{ $employee->AKTIF == 'Y' ? 'success' : 'danger'  }} text-light">
                                        {{ $employee->AKTIF ?? '-' }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong class="d-block">BKNKARYAWAN:</strong>
                                    <span class="badge bg-{{ $employee->BKNKARYAWAN == 'N' ? 'success' : 'danger'  }} text-light">
                                        {{ $employee->BKNKARYAWAN ?? '-' }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>PENJAMIN:</strong>
                                    <p class="form-control-plaintext">{{ $employee->PENJAMIN ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>EXPSIO:</strong>
                                    <p class="form-control-plaintext">{{ $employee->EXPSIO ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>No SIM:</strong>
                                    <p class="form-control-plaintext">{{ $employee->NOSIM ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Exp SIM:</strong>
                                    <p class="form-control-plaintext">{{ $employee->EXPSIM ?? '-' }}</p>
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
    <script src="{{ asset('assets/libs/air-datepicker/air-datepicker.js') }}"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/form/form-layout.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
