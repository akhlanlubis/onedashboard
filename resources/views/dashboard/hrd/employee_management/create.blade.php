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
                <div class="card">
                    <div class="card-body p-6">
                        <form action="{{ route('employee_management.store') }}" method="POST" class="py-4"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row g-5">
                                <div class="col-lg-4">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="name" class="form-label">Nama<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Nama" class="form-control" id="name"
                                            required name="name">
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="email" class="form-label">Email<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Email" class="form-control" id="email"
                                            required name="email">
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="avatar" class="form-label">Avatar<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <input type="file" id="avatar" name="avatar"
                                            class="form-control form-control-icon @error('avatar') is-invalid @enderror"
                                            accept="image/*">

                                        @error('avatar')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label class="form-label">Perusahaan</label>
                                    <select class="filer-lokasi" name="company_id">
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}">{{ Str::ucfirst($company->nama_company) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label class="form-label">Divisi</label>
                                    <select class="filer-lokasi" name="division_id">
                                        @foreach ($divisions as $division)
                                            <option value="{{ $division->id }}">{{ Str::ucfirst($division->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label class="form-label">Posisi atau Jabatan</label>
                                    <select class="filer-lokasi" name="position_id">
                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}">{{ Str::ucfirst($position->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <label for="role" class="form-label">Role</label>
                                    <select id="gender-choice" name="role_id">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ Str::ucfirst($role->name) }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">🧍 Data Pribadi</h5>

                                <div class="col-lg-6">
                                    <label for="BKNKARYAWAN" class="form-label">Status Karyawan</label>
                                    <select class="form-select" id="BKNKARYAWAN" name="BKNKARYAWAN">
                                        <option value="">Pilih</option>
                                        <option value="N">Bukan</option>
                                        <option value="Y">Iya</option>
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <label for="AKTIF" class="form-label">Status Aktif</label>
                                    <select id="AKTIF" name="AKTIF" class="form-select">
                                        <option value="">Pilih</option>
                                        <option value="Y">Aktif</option>
                                        <option value="N">Nonaktif</option>
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <label for="TEMPATLAHIR" class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control" id="TEMPATLAHIR" name="TEMPATLAHIR"
                                        placeholder="Tempat Lahir">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TGLLAHIR" class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="TGLLAHIR" name="TGLLAHIR">
                                </div>

                                <div class="col-lg-6">
                                    <label class="form-label d-block">Jenis Kelamin</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="JENISKELAMIN"
                                            id="laki" value="LAKI-LAKI">
                                        <label class="form-check-label" for="laki">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="JENISKELAMIN"
                                            id="perempuan" value="PEREMPUAN">
                                        <label class="form-check-label" for="perempuan">Perempuan</label>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="AGAMA" class="form-label">Agama</label>
                                    <select class="form-select" id="Agama" name="AGAMA">
                                        <option value="">Pilih</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Protestan">Protestan</option>
                                        <option value="Katolik">Katolik</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Buddha">Buddha</option>
                                        <option value="Konghucu">Konghucu</option>
                                    </select>
                                </div>

                                 <div class="col-lg-6">
                                    <label for="ALAMAT" class="form-label">Alamat Domisili</label>
                                    <input type="text" class="form-control" id="ALAMAT" name="ALAMAT"
                                        placeholder="Alamat Sekarang">
                                </div>

                                <div class="col-lg-6">
                                    <label for="ALAMATKTP" class="form-label">Alamat KTP</label>
                                    <input type="text" class="form-control" id="ALAMATKTP" name="ALAMATKTP"
                                        placeholder="Alamat sesuai KTP">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TELEPON" class="form-label">Nomor HP</label>
                                    <input type="text" class="form-control" id="TELEPON" name="TELEPON"
                                        placeholder="08xxxx">
                                </div>

                                <div class="col-lg-6">
                                    <label for="CITA" class="form-label">Cita-cita</label>
                                    <input type="text" class="form-control" id="CITA" name="CITA"
                                        placeholder="Cita-cita">
                                </div>

                                <div class="col-lg-6">
                                    <label for="HOBI" class="form-label">Hobi</label>
                                    <input type="text" class="form-control" id="HOBI" name="HOBI"
                                        placeholder="Hobi">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TELEPONRUMAH" class="form-label">Telepon Rumah</label>
                                    <input type="text" class="form-control" id="TELEPONRUMAH" name="TELEPONRUMAH" placeholder="Telepon Rumah">
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">🏢 Data Pekerjaan & Gaji</h5>

                                <div class="col-lg-6">
                                    <label for="BAGIAN" class="form-label">Bagian</label>
                                    <input type="text" class="form-control" id="BAGIAN" name="BAGIAN"
                                        placeholder="Bagian">
                                </div>

                                <div class="col-lg-6">
                                    <label for="JABATAN" class="form-label">Jabatan</label>
                                    <input type="text" class="form-control" id="JABATAN" name="JABATAN"
                                        placeholder="Jabatan">
                                </div>

                                <div class="col-lg-6">
                                    <label for="STATUS" class="form-label">Status</label>
                                    <select class="form-select" id="STATUS" name="STATUS">
                                        <option value="">Pilih</option>
                                        <option value="TK/0">TK/0</option>
                                        <option value="TK/1">TK/1</option>
                                        <option value="TK/2">TK/2</option>
                                        <option value="K/0">K/0</option>
                                        <option value="K/1">K/1</option>
                                        <option value="K/2">K/2</option>
                                        <option value="K/3">K/3</option>
                                        <option value="K/4">K/4</option>
                                        <option value="K/I/0">K/I/0</option>
                                        <option value="K/I/1">K/I/1</option>
                                        <option value="K/I/2">K/I/2</option>
                                        <option value="K/I/3">K/I/3</option>
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <label for="GOLONGAN" class="form-label">Golongan</label>
                                    <input type="text" class="form-control" id="GOLONGAN" name="GOLONGAN"
                                        placeholder="Golongan">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TGLMASUKKARYAWAN" class="form-label">Tanggal Masuk</label>
                                    <input type="date" class="form-control" id="TGLMASUKKARYAWAN"
                                        name="TGLMASUKKARYAWAN">
                                </div>

                                <div class="col-lg-6">
                                    <label for="GAJIPOKOK" class="form-label">Gaji Pokok</label>
                                    <input type="number" step="0.01" class="form-control" id="GAJIPOKOK"
                                        name="GAJIPOKOK" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TJJABATAN" class="form-label">Tunjangan Jabatan</label>
                                    <input type="number" step="0.01" class="form-control" id="TJJABATAN"
                                        name="TJJABATAN" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="UANGMAKAN" class="form-label">Uang Makan</label>
                                    <input type="number" step="0.01" class="form-control" id="UANGMAKAN"
                                        name="UANGMAKAN" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TJLEMBUR" class="form-label">Tunjangan Lembur</label>
                                    <input type="number" step="0.01" class="form-control" id="TJLEMBUR"
                                        name="TJLEMBUR" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TJNATURA" class="form-label">Tunjangan Natura</label>
                                    <input type="number" step="0.01" class="form-control" id="TJNATURA"
                                        name="TJNATURA" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="GAJIJAMSOSTEK" class="form-label">Gaji Jamsostek</label>
                                    <input type="number" name="GAJIJAMSOSTEK" id="GAJIJAMSOSTEK" placeholder="Gaji Jamsostek" class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label for="NILAIJAMSOSTEK" class="form-lable">Nilai Jamsostek</label>
                                    <input type="number" name="NILAIJAMSOSTEK" id="NILAIJAMSOSTEK" class="form-control" placeholder="0.00">
                                </div>   

                                <div class="col-lg-6">
                                    <label for="KELOMPOK" class="form-label">Kelompok</label>
                                    <select class="form-select" id="KELOMPOK" name="KELOMPOK">
                                        <option value="">Pilih</option>
                                        <option value="Borongan">Borongan</option>
                                        <option value="Bukan Karyawan">Bukan Karyawan</option>
                                        <option value="Karyawan Tetap">Karyawan Tetap</option>
                                        <option value="Karyawan Tidak Tetap">Karyawan Tidak Tetap</option>
                                        <option value="Kontrak">Kontrak</option>
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <label for="BONUSPRODUKSI" class="form-label">Bonus Produksi</label>
                                    <input type="number" step="0.01" class="form-control" id="BONUSPRODUKSI"
                                        name="BONUSPRODUKSI" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TJTRANSPORT" class="form-label">Tunjangan Transportasi</label>
                                    <input type="number" step="0.01" class="form-control" id="TJTRANSPORT"
                                        name="TJTRANSPORT" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="PTKP" class="form-label">PTKP</label>
                                    <input type="number" class="form-control" id="PTKP" name="PTKP" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="JKS" class="form-label">JKS</label>
                                    <input type="number" class="form-control" id="JKS" name="JKS" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="TANPAJHT" class="form-label">Tanpa JHT</label>
                                    <select class="form-select" id="TANPAJHT" name="TANPAJHT">
                                        <option value="">Pilih</option>
                                        <option value="N">N</option>
                                        <option value="Y">Y</option>
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <label for="ASURANSI" class="form-label">ASURANSI</label>
                                    <input type="number" class="form-control" id="ASURANSI" name="ASURANSI" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="INSENTIFHARIAN" class="form-label">Insentif Harian</label>
                                    <input type="number" class="form-control" id="INSENTIFHARIAN" name="INSENTIFHARIAN" placeholder="0.00">
                                </div> 

                                <div class="col-lg-6">
                                    <label for="POTJKS" class="form-label">Potongan JKS</label>
                                    <input type="number" class="form-control" id="POTJKS" name="POTJKS" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="JKM" class="form-label">JKM</label>
                                    <input type="number" class="form-control" id="JKM" name="JKM" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="JKK" class="form-label">JKK</label>
                                    <input type="number" class="form-control" id="JKK" name="JKK" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="GAJIJP" class="form-label">Gaji JP</label>
                                    <input type="number" class="form-control" id="GAJIJP" name="GAJIJP" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="GAJIBULANAN" class="form-label">Gaji Bulanan</label>
                                    <input type="number" class="form-control" id="GAJIBULANAN" name="GAJIBULANAN" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="NILAIKONTRAK" class="form-lable">Nilai Kontrak</label>
                                    <input type="number" name="NILAIKONTRAK" id="NILAIKONTRAK" class="form-control" placeholder="0.00">
                                </div>

                                <div class="col-lg-6">
                                    <label for="GAJIUMR" class="form-lable">Gaji UMR</label>
                                    <select class="form-select" id="GAJIUMR" name="GAJIUMR">
                                        <option value="">Pilih</option>
                                        <option value="N">N</option>
                                        <option value="Y">Y</option>
                                    </select>
                                </div>

                                <div class="col-lg-6">
                                    <label for="GAJIHARIAN" class="form-lable">Gaji Harian</label>
                                    <input type="number" name="GAJIHARIAN" id="GAJIHARIAN" class="form-control" placeholder="0.00">
                                </div>

                                <div class="col-lg-12">
                                    <label for="TJKEAHLIAN" class="form-lable">Tunjangan Keahlian</label>
                                    <input type="number" name="TJKEAHLIAN" id="TJKEAHLIAN" class="form-control" placeholder="0.00">
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">👨‍👩‍👧 Data Keluarga</h5>

                                <div class="col-lg-4">
                                    <label for="NAMAAYAH" class="form-label">Nama Ayah</label>
                                    <input type="text" class="form-control" id="NAMAAYAH" name="NAMAAYAH">
                                </div>

                                <div class="col-lg-4">
                                    <label for="TEMPATLAHIRAYAH" class="form-label">Tempat Lahir Ayah</label>
                                    <input type="text" class="form-control" id="TEMPATLAHIRAYAH" name="TEMPATLAHIRAYAH">
                                </div>

                                <div class="col-lg-4">
                                    <label for="TGLLAHIRAYAH" class="form-label">Tanggal Lahir Ayah</label>
                                    <input type="date" class="form-control" id="TGLLAHIRAYAH" name="TGLLAHIRAYAH">
                                </div>

                                <div class="col-lg-4">
                                    <label for="PEKERJAANAYAH" class="form-label">Pekerjaan Ayah</label>
                                    <input type="text" class="form-control" id="PEKERJAANAYAH" name="PEKERJAANAYAH">
                                </div>

                                <div class="col-lg-4">
                                    <label for="PDDKAYAH" class="form-label">Pendidikan Ayah</label>
                                    <input type="text" class="form-control" id="PDDKAYAH" name="PDDKAYAH">
                                </div>

                                <div class="col-lg-4">
                                    <label for="PENGHASILANAYAH" class="form-label">Penghasilan Ayah</label>
                                    <input type="number" class="form-control" id="PENGHASILANAYAH" name="PENGHASILANAYAH">
                                </div>

                                <div class="col-lg-12">
                                    <label for="ALAMATAYAH" class="form-label">Alamat Ayah<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="ALAMATAYAH" id="ALAMATAYAH" cols="30" rows="10"></textarea>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="NAMAIBU" class="form-label">Nama Ibu</label>
                                    <input type="text" class="form-control" id="NAMAIBU" name="NAMAIBU">
                                </div>

                                <div class="col-lg-4">
                                    <label for="TEMPATLAHIRIBU" class="form-label">Tempat Lahir Ibu</label>
                                    <input type="text" class="form-control" id="TEMPATLAHIRIBU" name="TEMPATLAHIRIBU">
                                </div>

                                <div class="col-lg-4">
                                    <label for="TGLLAHIRIBU" class="form-label">Tanggal Lahir Ibu</label>
                                    <input type="date" class="form-control" id="TGLLAHIRIBU" name="TGLLAHIRIBU">
                                </div>

                                <div class="col-lg-4">
                                    <label for="PEKERJAANIBU" class="form-label">Pekerjaan Ibu</label>
                                    <input type="text" class="form-control" id="PEKERJAANIBU" name="PEKERJAANIBU">
                                </div>

                                <div class="col-lg-4">
                                    <label for="PDDKIBU" class="form-label">Pendidikan Ibu</label>
                                    <input type="text" class="form-control" id="PDDKIBU" name="PDDKIBU">
                                </div>

                                <div class="col-lg-4">
                                    <label for="PENGHASILANIBU" class="form-label">Penghasilan Ibu</label>
                                    <input type="number" class="form-control" id="PENGHASILANIBU" name="PENGHASILANIBU">
                                </div>

                                <div class="col-lg-12">
                                    <label for="ALAMATIBU" class="form-label">Alamat Ibu<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="ALAMATIBU" id="ALAMATIBU" cols="30" rows="10"></textarea>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">📄 Dokumen & File Uploads</h5>

                                <div class="col-lg-6">
                                    <label for="FOTO" class="form-label">Foto Karyawan</label>
                                    <input type="file" class="form-control" id="FOTO" name="FOTO"
                                        accept="image/*">
                                </div>

                                <div class="col-lg-6">
                                    <label for="KTP" class="form-label">Upload KTP</label>
                                    <input type="file" class="form-control" id="KTP" name="KTP"
                                        accept="image/*,application/pdf">
                                </div>

                                <div class="col-lg-6">
                                    <label for="SIM" class="form-label">Upload SIM</label>
                                    <input type="file" class="form-control" id="SIM" name="SIM"
                                        accept="image/*,application/pdf">
                                </div>

                                <div class="col-lg-6">
                                    <label for="JAMSOSTEK" class="form-label">Upload JAMSOSTEK</label>
                                    <input type="file" class="form-control" id="JAMSOSTEK" name="JAMSOSTEK"
                                        accept="image/*,application/pdf">
                                </div>

                                <input type="hidden" name="STATUSUPDATE" value="N">

                                <div class="col-lg-6">
                                    <label for="NOKTP" class="form-label">Nomor KTP</label>
                                    <input type="text" class="form-control" id="NOKTP" name="NOKTP"
                                        placeholder="Nomor KTP">
                                </div>

                                <div class="col-lg-6">
                                    <label for="NOMORBPJS" class="form-label">Nomor BPJS</label>
                                    <input type="text" class="form-control" id="NOMORBPJS" name="NOMORBPJS"
                                        placeholder="Nomor BPJS">
                                </div>

                                <div class="col-lg-6">
                                    <label for="NOMORJAMSOSTEK" class="form-label">Nomor JAMSOSTEK</label>
                                    <input type="text" class="form-control" id="NOMORJAMSOSTEK" name="NOMORJAMSOSTEK"
                                        placeholder="Nomor JAMSOSTEK">
                                </div>

                                

                                <div class="col-lg-6">
                                    <label for="BANK" class="form-label">Bank</label>
                                    <input type="text" class="form-control" id="BANK" name="BANK"
                                        placeholder="Nama Bank">
                                </div>

                                <div class="col-lg-6">
                                    <label for="NOREKENING" class="form-label">Nomor Rekening</label>
                                    <input type="text" class="form-control" id="NOREKENING" name="NOREKENING"
                                        placeholder="Nomor Rekening">
                                </div>

                                <div class="col-lg-6">
                                    <label for="ATASNAMA" class="form-label">Atas Nama Rekening</label>
                                    <input type="text" class="form-control" id="ATASNAMA" name="ATASNAMA"
                                        placeholder="Nama Pemilik Rekening">
                                </div>

                                <div class="col-lg-6">
                                    <label for="BPJS" class="form-label">Upload BPJS</label>
                                    <input type="file" class="form-control" id="BPJS" name="BPJS"
                                        accept="image/*,application/pdf">
                                </div>

                                <div class="col-lg-6">
                                    <label for="NPWP" class="form-label">Upload NPWP</label>
                                    <input type="file" class="form-control" id="NPWP" name="NPWP"
                                        accept="image/*,application/pdf">
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">👨 Data Lainnya</h5>

                                <div class="col-lg-6">
                                    <label for="NOSIM" class="form-label">Nomor SIM</label>
                                    <input type="text" class="form-control" id="NOSIM" name="NOSIM"
                                        placeholder="Nomor SIM">
                                </div>

                                <div class="col-lg-6">
                                    <label for="SIO" class="form-label">SIO</label>
                                    <input type="text" class="form-control" id="SIO" name="SIO"
                                        placeholder="SIO">
                                </div>

                                <div class="col-lg-6">
                                    <label for="STATUSKERJA" class="form-label">Status Kerja</label>
                                    <select id="STATUSKERJA" name="STATUSKERJA" class="form-select">
                                        <option value="">Pilih</option>
                                        <option value="Kerja">Kerja</option>
                                        <option value="Berhenti">Berhenti</option>
                                    </select>
                                </div> 

                                <div class="col-lg-6">
                                    <label for="KELOMPOKPAJAK" class="form-label">Kelompok Pajak</label>
                                    <input type="text" class="form-control" id="KELOMPOKPAJAK" name="KELOMPOKPAJAK"
                                        placeholder="Kelompok Pajak">
                                </div>
{{--
                                <div class="col-lg-6">
                                    <label for="KEBANGSAAN" class="form-label">Kebangsaan</label>
                                    <input type="text" class="form-control" id="KEBANGSAAN" name="KEBANGSAAN"
                                        placeholder="Kebangsaan">
                                </div>

                                <div class="col-lg-6">
                                    <label for="SUKU" class="form-label">Suku</label>
                                    <input type="text" class="form-control" id="SUKU" name="SUKU"
                                        placeholder="Suku">
                                </div> --}}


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
