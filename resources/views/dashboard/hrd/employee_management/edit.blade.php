@extends('dashboard.partials.layouts.master')

@section('title', 'Nama Karyawan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Nama Karyawan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="mb-6">
                    <ul class="nav nav-pills" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="riwayat_pengajuan_cuti-tab" data-bs-toggle="tab"
                                data-bs-target="#riwayat_pengajuan_cuti-tab-pane" type="button" role="tab"
                                aria-controls="riwayat_pengajuan_cuti-tab-pane" aria-selected="true">Data Pribadi</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="riwayat_pengajuan_resign-tab" data-bs-toggle="tab"
                                data-bs-target="#riwayat_pengajuan_resign-tab-pane" type="button" role="tab"
                                aria-controls="riwayat_pengajuan_resign-tab-pane" aria-selected="true">Data
                                Pekerjaan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="data_penilai-tab" data-bs-toggle="tab"
                                data-bs-target="#data_penilai-tab-pane" type="button" role="tab"
                                aria-controls="data_penilai-tab-pane" aria-selected="true">Data
                                Penilai</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="myTabContent">
                    {{-- Data Pribadi --}}
                    <div class="tab-pane fade show active" id="riwayat_pengajuan_cuti-tab-pane" role="tabpanel"
                        aria-labelledby="riwayat_pengajuan_cuti-tab" tabindex="0">
                        <div class="card">
                            <div class="card-body p-6">
                                <form action="/dashboard/users/{{ $employee->user->id }}" method="POST" class="py-4">
                                    @csrf
                                    @method('PUT')

                                    <div class="row g-5">
                                        <h5 class="mb-3">🧍 Data Pribadi</h5>

                                        <div class="col-lg-6">
                                            <div class="tab-pane fade show active" id="html-label-input-required"
                                                role="tabpanel" aria-labelledby="html-label-input-required-tab"
                                                tabindex="0">
                                                <label for="name" class="form-label">Nama<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" placeholder="Nama" class="form-control" id="name"
                                                    required name="name" value="{{ $employee->user->name }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="tab-pane fade show active" id="html-label-input-required"
                                                role="tabpanel" aria-labelledby="html-label-input-required-tab"
                                                tabindex="0">
                                                <label for="email" class="form-label">Email<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" placeholder="Email" class="form-control"
                                                    id="email" required name="email"
                                                    value="{{ $employee->user->email }}">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="role" class="form-label">Role</label>
                                            <select id="gender-choice" name="role_id">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->id }}"
                                                        {{ $role->id == $employee->user->role->id ? 'selected' : '' }}>
                                                        {{ Str::ucfirst($role->name) }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="status" class="form-label">Status</label>
                                            <select id="lokasi" name="status">
                                                <option value="1" {{ $employee->user->status == 1 ? 'selected' : '' }}>
                                                    Aktif
                                                </option>
                                                <option value="0" {{ $employee->user->status == 0 ? 'selected' : '' }}>
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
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

                    {{-- Data Pekerjaan --}}
                    <div class="tab-pane fade" id="riwayat_pengajuan_resign-tab-pane" role="tabpanel"
                        aria-labelledby="riwayat_pengajuan_resign-tab" tabindex="0">
                        <div class="card">
                            <div class="card-body p-6">
                                <form action="/dashboard/employees/{{ $employee->ID }}" method="POST" class="py-4"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row g-5">
                                        <h5 class="mb-3">🏢 Data Pekerjaan & Gaji</h5>

                                        <div class="col-lg-4">
                                            <label class="form-label">Perusahaan</label>
                                            <select id="status-choice" name="company_id">
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->id }}"
                                                        {{ $company->id == $employee->company_id ? 'selected' : '' }}>
                                                        {{ Str::ucfirst($company->nama_company) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <label class="form-label">Jabatan</label>
                                            <select id="state-choice" name="position_id">
                                                @foreach ($positions as $position)
                                                    <option value="{{ $position->id }}"
                                                        {{ $position->id == $employee->position_id ? 'selected' : '' }}>
                                                        {{ Str::ucfirst($position->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <label class="form-label">Divisi</label>
                                            <select id="experience_level" name="division_id">
                                                @foreach ($divisions as $division)
                                                    <option value="{{ $division->id }}"
                                                        {{ $division->id == $employee->division_id ? 'selected' : '' }}>
                                                        {{ Str::ucfirst($division->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="BKNKARYAWAN" class="form-label">Status Karyawan</label>
                                            <select class="form-select" id="BKNKARYAWAN" name="BKNKARYAWAN">
                                                <option value="">Pilih</option>
                                                <option value="N"
                                                    {{ $employee->BKNKARYAWAN == 'N' ? 'selected' : '' }}>Bukan
                                                </option>
                                                <option value="Y"
                                                    {{ $employee->BKNKARYAWAN == 'Y' ? 'selected' : '' }}>Iya
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="BAGIAN" class="form-label">Bagian</label>
                                            <input type="text" class="form-control" id="BAGIAN" name="BAGIAN"
                                                placeholder="Bagian" value="{{ $employee->BAGIAN }}">
                                        </div>

                                        {{-- <div class="col-lg-4">
                                            <label for="JABATAN" class="form-label">Jabatan</label>
                                            <input type="text" class="form-control" id="JABATAN" name="JABATAN"
                                                placeholder="Jabatan" value="{{ $employee->JABATAN }}">
                                        </div> --}}

                                        <div class="col-lg-4">
                                            <label for="STATUS" class="form-label">Status</label>
                                            <select class="form-select" id="STATUS" name="STATUS">
                                                <option value="">Pilih</option>
                                                <option value="TK/0"
                                                    {{ $employee->STATUS == 'TK/0' ? 'selected' : '' }}>TK/0
                                                </option>
                                                <option value="TK/1"
                                                    {{ $employee->STATUS == 'TK/1' ? 'selected' : '' }}>TK/1
                                                </option>
                                                <option value="TK/2"
                                                    {{ $employee->STATUS == 'TK/2' ? 'selected' : '' }}>TK/2
                                                </option>
                                                <option value="K/0" {{ $employee->STATUS == 'K/0' ? 'selected' : '' }}>
                                                    K/0
                                                </option>
                                                <option value="K/1" {{ $employee->STATUS == 'K/1' ? 'selected' : '' }}>
                                                    K/1
                                                </option>
                                                <option value="K/2" {{ $employee->STATUS == 'K/2' ? 'selected' : '' }}>
                                                    K/2
                                                </option>
                                                <option value="K/3" {{ $employee->STATUS == 'K/3' ? 'selected' : '' }}>
                                                    K/3
                                                </option>
                                                <option value="K/4" {{ $employee->STATUS == 'K/4' ? 'selected' : '' }}>
                                                    K/4
                                                </option>
                                                <option value="K/I/0"
                                                    {{ $employee->STATUS == 'K/I/0' ? 'selected' : '' }}>K/I/0
                                                </option>
                                                <option value="K/I/1"
                                                    {{ $employee->STATUS == 'K/I/1' ? 'selected' : '' }}>K/I/1
                                                </option>
                                                <option value="K/I/2"
                                                    {{ $employee->STATUS == 'K/I/2' ? 'selected' : '' }}>K/I/2
                                                </option>
                                                <option value="K/I/3"
                                                    {{ $employee->STATUS == 'K/I/3' ? 'selected' : '' }}>K/I/3
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="GOLONGAN" class="form-label">Golongan</label>
                                            <input type="text" class="form-control" id="GOLONGAN" name="GOLONGAN"
                                                placeholder="Golongan" value="{{ $employee->GOLONGAN }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="TGLMASUKKARYAWAN" class="form-label">Tanggal Masuk</label>
                                            <input type="date" class="form-control" id="TGLMASUKKARYAWAN"
                                                name="TGLMASUKKARYAWAN" value="{{ $employee->TGLMASUKKARYAWAN }}">
                                        </div>

                                        {{-- <div class="col-lg-4">
                                            <label for="GAJIPOKOK" class="form-label">Gaji Pokok</label>
                                            <input type="number" step="0.01" class="form-control" id="GAJIPOKOK"
                                                name="GAJIPOKOK" placeholder="0.00" value="{{ $employee->GAJIPOKOK }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="TJJABATAN" class="form-label">Tunjangan Jabatan</label>
                                            <input type="number" step="0.01" class="form-control" id="TJJABATAN"
                                                name="TJJABATAN" placeholder="0.00" value="{{ $employee->TJJABATAN }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="UANGMAKAN" class="form-label">Uang Makan</label>
                                            <input type="number" step="0.01" class="form-control" id="UANGMAKAN"
                                                name="UANGMAKAN" placeholder="0.00" value="{{ $employee->UANGMAKAN }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="TJLEMBUR" class="form-label">Tunjangan Lembur</label>
                                            <input type="number" step="0.01" class="form-control" id="TJLEMBUR"
                                                name="TJLEMBUR" placeholder="0.00" value="{{ $employee->TJLEMBUR }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="TJNATURA" class="form-label">Tunjangan Natura</label>
                                            <input type="number" step="0.01" class="form-control" id="TJNATURA"
                                                name="TJNATURA" placeholder="0.00" value="{{ $employee->TJNATURA }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="GAJIJAMSOSTEK" class="form-label">Gaji Jamsostek</label>
                                            <input type="number" name="GAJIJAMSOSTEK" id="GAJIJAMSOSTEK"
                                                placeholder="Gaji Jamsostek" class="form-control"
                                                value="{{ $employee->GAJIJAMSOSTEK }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="NILAIJAMSOSTEK" class="form-lable">Nilai Jamsostek</label>
                                            <input type="number" name="NILAIJAMSOSTEK" id="NILAIJAMSOSTEK"
                                                class="form-control" placeholder="0.00"
                                                value="{{ $employee->NILAIJAMSOSTEK }}">
                                        </div> --}}

                                        <div class="col-lg-4">
                                            <label for="KELOMPOK" class="form-label">Kelompok</label>
                                            <select class="form-select" id="KELOMPOK" name="KELOMPOK">
                                                <option value="">Pilih</option>
                                                <option value="Borongan"
                                                    {{ $employee->KELOMPOK == 'Borongan' ? 'selected' : '' }}>Borongan
                                                </option>
                                                <option value="Bukan Karyawan"
                                                    {{ $employee->KELOMPOK == 'Bukan Karyawan' ? 'selected' : '' }}>Bukan
                                                    Karyawan
                                                </option>
                                                <option value="Karyawan Tetap"
                                                    {{ $employee->KELOMPOK == 'Karyawan Tetap' ? 'selected' : '' }}>
                                                    Karyawan Tetap
                                                </option>
                                                <option value="Karyawan Tidak Tetap"
                                                    {{ $employee->KELOMPOK == 'Karyawan Tidak Tetap' ? 'selected' : '' }}>
                                                    Karyawan
                                                    Tidak Tetap</option>
                                                <option value="Kontrak"
                                                    {{ $employee->KELOMPOK == 'Kontrak' ? 'selected' : '' }}>
                                                    Kontrak</option>
                                            </select>
                                        </div>

                                        {{-- <div class="col-lg-4">
                                            <label for="BONUSPRODUKSI" class="form-label">Bonus Produksi</label>
                                            <input type="number" step="0.01" class="form-control" id="BONUSPRODUKSI"
                                                name="BONUSPRODUKSI" placeholder="0.00"
                                                value="{{ $employee->BONUSPRODUKSI }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="TJTRANSPORT" class="form-label">Tunjangan Transportasi</label>
                                            <input type="number" step="0.01" class="form-control" id="TJTRANSPORT"
                                                name="TJTRANSPORT" placeholder="0.00"
                                                value="{{ $employee->TJTRANSPORT }}">
                                        </div> --}}

                                        <div class="col-lg-4">
                                            <label for="PTKP" class="form-label">PTKP</label>
                                            <input type="number" class="form-control" id="PTKP" name="PTKP"
                                                placeholder="0.00" value="{{ $employee->PTKP }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="JKS" class="form-label">JKS</label>
                                            <input type="number" class="form-control" id="JKS" name="JKS"
                                                placeholder="0.00" value="{{ $employee->JKS }}">
                                        </div>

                                        {{-- <div class="col-lg-4">
                                            <label for="TANPAJHT" class="form-label">Tanpa JHT</label>
                                            <select class="form-select" id="TANPAJHT" name="TANPAJHT">
                                                <option value="">Pilih</option>
                                                <option value="N" {{ $employee->TANPAJHT == 'N' ? 'selected' : '' }}>
                                                    N
                                                </option>
                                                <option value="Y" {{ $employee->TANPAJHT == 'Y' ? 'selected' : '' }}>
                                                    Y
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="ASURANSI" class="form-label">ASURANSI</label>
                                            <input type="number" class="form-control" id="ASURANSI" name="ASURANSI"
                                                placeholder="0.00" value="{{ $employee->ASURANSI }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="INSENTIFHARIAN" class="form-label">Insentif Harian</label>
                                            <input type="number" class="form-control" id="INSENTIFHARIAN"
                                                name="INSENTIFHARIAN" placeholder="0.00"
                                                value="{{ $employee->INSENTIFHARIAN }}">
                                        </div> --}}

                                        <div class="col-lg-4">
                                            <label for="POTJKS" class="form-label">Potongan JKS</label>
                                            <input type="number" class="form-control" id="POTJKS" name="POTJKS"
                                                placeholder="0.00" value="{{ $employee->POTJKS }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="JKM" class="form-label">JKM</label>
                                            <input type="number" class="form-control" id="JKM" name="JKM"
                                                placeholder="0.00" value="{{ $employee->JKM }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="JKK" class="form-label">JKK</label>
                                            <input type="number" class="form-control" id="JKK" name="JKK"
                                                placeholder="0.00" value="{{ $employee->JKK }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="GAJIJP" class="form-label">Gaji JP</label>
                                            <input type="number" class="form-control" id="GAJIJP" name="GAJIJP"
                                                placeholder="0.00" value="{{ $employee->GAJIJP }}">
                                        </div>

                                        {{-- <div class="col-lg-4">
                                            <label for="GAJIBULANAN" class="form-label">Gaji Bulanan</label>
                                            <input type="number" class="form-control" id="GAJIBULANAN"
                                                name="GAJIBULANAN" placeholder="0.00"
                                                value="{{ $employee->GAJIBULANAN }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="NILAIKONTRAK" class="form-lable">Nilai Kontrak</label>
                                            <input type="number" name="NILAIKONTRAK" id="NILAIKONTRAK"
                                                class="form-control" placeholder="0.00"
                                                value="{{ $employee->NILAIKONTRAK }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="GAJIUMR" class="form-lable">Gaji UMR</label>
                                            <select class="form-select" id="GAJIUMR" name="GAJIUMR">
                                                <option value="">Pilih</option>
                                                <option value="N" {{ $employee->GAJIUMR == 'N' ? 'selected' : '' }}>
                                                    N
                                                </option>
                                                <option value="Y" {{ $employee->GAJIUMR == 'Y' ? 'selected' : '' }}>
                                                    Y
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="GAJIHARIAN" class="form-lable">Gaji Harian</label>
                                            <input type="number" name="GAJIHARIAN" id="GAJIHARIAN" class="form-control"
                                                placeholder="0.00" value="{{ $employee->GAJIHARIAN }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="TJKEAHLIAN" class="form-lable">Tunjangan Keahlian</label>
                                            <input type="number" name="TJKEAHLIAN" id="TJKEAHLIAN" class="form-control"
                                                placeholder="0.00" value="{{ $employee->TJKEAHLIAN }}">
                                        </div> --}}

                                        <hr class="my-4">
                                        <h5 class="mb-3">📄 Dokumen & File Uploads</h5>

                                        <input type="hidden" name="STATUSUPDATE" value="N">

                                        <div class="col-lg-4">
                                            <label for="NOKTP" class="form-label">Nomor KTP</label>
                                            <input type="text" class="form-control" id="NOKTP" name="NOKTP"
                                                placeholder="Nomor KTP" value="{{ $employee->NOKTP }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="NOMORBPJS" class="form-label">Nomor BPJS</label>
                                            <input type="text" class="form-control" id="NOMORBPJS" name="NOMORBPJS"
                                                placeholder="Nomor BPJS" value="{{ $employee->NOMORBPJS }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="NOMORJAMSOSTEK" class="form-label">Nomor JAMSOSTEK</label>
                                            <input type="text" class="form-control" id="NOMORJAMSOSTEK"
                                                name="NOMORJAMSOSTEK" placeholder="Nomor JAMSOSTEK"
                                                value="{{ $employee->NOMORJAMSOSTEK }}">
                                        </div>

                                        <div class="col-lg-3">
                                            <label for="AKTIF" class="form-label">Status Karyawan</label>
                                            <select id="AKTIF" name="AKTIF" class="form-select">
                                                <option value="">Pilih</option>
                                                <option value="Y"
                                                    {{ $employee->AKTIF == 'Y' ? 'selected' : '' }}>Aktif
                                                </option>
                                                <option value="N"
                                                    {{ $employee->AKTIF == 'N' ? 'selected' : '' }}>
                                                    Nonaktif</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-3">
                                            <label for="BANK" class="form-label">Bank</label>
                                            <input type="text" class="form-control" id="BANK" name="BANK"
                                                placeholder="Nama Bank" value="{{ $employee->BANK }}">
                                        </div>

                                        <div class="col-lg-3">
                                            <label for="NOREKENING" class="form-label">Nomor Rekening</label>
                                            <input type="text" class="form-control" id="NOREKENING" name="NOREKENING"
                                                placeholder="Nomor Rekening" value="{{ $employee->NOREKENING }}">
                                        </div>

                                        <div class="col-lg-3">
                                            <label for="ATASNAMA" class="form-label">Atas Nama Rekening</label>
                                            <input type="text" class="form-control" id="ATASNAMA" name="ATASNAMA"
                                                placeholder="Nama Pemilik Rekening" value="{{ $employee->ATASNAMA }}">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="FOTO" class="form-label">Foto Karyawan</label>
                                            <input type="hidden" name="FOTO" value="{{ $employee->FOTO }}">
                                            <input type="file" class="form-control" id="FOTO" name="FOTO"
                                                accept="image/*">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="KTP" class="form-label">Upload KTP</label>
                                            <input type="hidden" name="KTP" value="{{ $employee->KTP }}">
                                            <input type="file" class="form-control" id="KTP" name="KTP"
                                                accept="image/*,application/pdf">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="SIM" class="form-label">Upload SIM</label>
                                            <input type="hidden" name="SIM" value="{{ $employee->SIM }}">
                                            <input type="file" class="form-control" id="SIM" name="SIM"
                                                accept="image/*,application/pdf">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="JAMSOSTEK" class="form-label">Upload JAMSOSTEK</label>
                                            <input type="hidden" name="JAMSOSTEK" value="{{ $employee->JAMSOSTEK }}">
                                            <input type="file" class="form-control" id="JAMSOSTEK" name="JAMSOSTEK"
                                                accept="image/*,application/pdf">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="BPJS" class="form-label">Upload BPJS</label>
                                            <input type="hidden" name="BPJS" value="{{ $employee->BPJS }}">
                                            <input type="file" class="form-control" id="BPJS" name="BPJS"
                                                accept="image/*,application/pdf">
                                        </div>

                                        <div class="col-lg-4">
                                            <label for="NPWP" class="form-label">Upload NPWP</label>
                                            <input type="hidden" name="NPWP" value="{{ $employee->NPWP }}">
                                            <input type="file" class="form-control" id="NPWP" name="NPWP"
                                                accept="image/*,application/pdf">
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">👨 Data Lainnya</h5>

                                        <div class="col-lg-6">
                                            <label for="NOSIM" class="form-label">Nomor SIM</label>
                                            <input type="text" class="form-control" id="NOSIM" name="NOSIM"
                                                placeholder="Nomor SIM" value="{{ $employee->NOSIM }}">
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="SIO" class="form-label">SIO</label>
                                            <input type="text" class="form-control" id="SIO" name="SIO"
                                                placeholder="SIO" value="{{ $employee->SIO }}">
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="STATUSKERJA" class="form-label">Status Kerja</label>
                                            <select id="STATUSKERJA" name="STATUSKERJA" class="form-select">
                                                <option value="">Pilih</option>
                                                <option value="Kerja"
                                                    {{ $employee->STATUSKERJA == 'Kerja' ? 'selected' : '' }}>
                                                    Kerja</option>
                                                <option value="Berhenti"
                                                    {{ $employee->STATUSKERJA == 'Berhenti' ? 'selected' : '' }}>Berhenti
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="KELOMPOKPAJAK" class="form-label">Kelompok Pajak</label>

                                            <select id="KELOMPOKPAJAK" name="KELOMPOKPAJAK" class="form-select">
                                                <option value="">Pilih</option>
                                                <option value="DUMAI"
                                                    {{ $employee->KELOMPOKPAJAK == 'DUMAI' ? 'selected' : '' }}>
                                                    DUMAI</option>
                                                <option value="PALEMBANG"
                                                    {{ $employee->KELOMPOKPAJAK == 'PALEMBANG' ? 'selected' : '' }}>PALEMBANG
                                                </option>
                                                <option value="PEKANBARU"
                                                    {{ $employee->KELOMPOKPAJAK == 'PEKANBARU' ? 'selected' : '' }}>PEKANBARU
                                                </option>
                                                <option value="PERAWANG"
                                                    {{ $employee->KELOMPOKPAJAK == 'PERAWANG' ? 'selected' : '' }}>PERAWANG
                                                </option>
                                            </select>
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

                    {{-- Data Penilai --}}
                    <div class="tab-pane fade" id="data_penilai-tab-pane" role="tabpanel"
                        aria-labelledby="data_penilai-tab" tabindex="0">
                        <div class="card">
                            <div class="card-body p-6">
                                <form action="/dashboard/employees/{{ $employee->ID }}" method="POST" class="py-4">
                                    @csrf
                                    @method('PUT')

                                    <div class="row g-5">
                                        <h5 class="mb-3">🧍 Data Penilai</h5>

                                        <div class="col-lg-6">
                                            <label for="pendidikan-minimal" class="form-label">Penilai 1</label>
                                            <select id="pendidikan-minimal" name="PENILAI_1">
                                                @foreach ($employees as $person)
                                                    <option value="{{ $person->user->nik }}"
                                                        {{ old('PENILAI_1', $employee->PENILAI_1) == $person->user->nik ? 'selected' : '' }}>
                                                        {{ ucwords(strtolower($person->user->name)) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="jenis_pekerjaan" class="form-label">Penilai 3</label>
                                            <select id="jenis_pekerjaan" name="PENILAI_3">
                                                @foreach ($employees as $person)
                                                    <option value="{{ $person->user->nik }}"
                                                        {{ old('PENILAI_3', $employee->PENILAI_3) == $person->user->nik ? 'selected' : '' }}>
                                                        {{ ucwords(strtolower($person->user->name)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>

                                        {{-- Nanti Hapus --}}
                                        <div class="col-lg-6">
                                            <label for="filer-lokasi" class="form-label">Level Managerial</label>
                                            <select id="filer-lokasi" name="managerial_level_id">
                                                @foreach ($managerials as $managerial)
                                                    <option value="{{ $managerial->id }}">
                                                        {{ ucwords(strtolower($managerial->code)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                Silahkan Pilih.
                                            </div>
                                        </div>
                                        {{-- End --}}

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
