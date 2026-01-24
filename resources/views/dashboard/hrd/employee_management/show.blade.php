@extends('dashboard.partials.layouts.master')

@section('title', 'Detail Karyawan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Detail Karyawan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

<div id="layout-wrapper">
    <div class="row">
        <div class="col-12 col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="fs-16 mb-5">Informasi Detail Karyawan</h6>

                    <div class="mb-8">
                        <div class="row">
                            @php
                                $fields = [
                                    'NIK', 'NAMA', 'BAGIAN', 'JABATAN', 'GOLONGAN', 'STATUS', 'ALAMAT', 'TELEPON',
                                    'GAJIPOKOK', 'TJNATURA', 'TJLEMBUR', 'UANGMAKAN', 'BONUSPRODUKSI', 'PTKP',
                                    'TEMPATLAHIR', 'TGLLAHIR', 'NOKTP', 'JENISKELAMIN', 'AGAMA', 'KEBANGSAAN',
                                    'SUKU', 'ALAMATKTP', 'TELEPONRUMAH', 'EMAIL', 'CITA', 'HOBI', 'NAMAAYAH',
                                    'TEMPATLAHIRAYAH', 'TGLLAHIRAYAH', 'PDDKAYAH', 'PEKERJAANAYAH', 'ALAMATAYAH',
                                    'PENGHASILANAYAH', 'NAMAIBU', 'TEMPATLAHIRIBU', 'TGLLAHIRIBU', 'PDDKIBU',
                                    'PEKERJAANIBU', 'ALAMATIBU', 'PENGHASILANIBU', 'TGLMASUKKARYAWAN', 'AKTIF',
                                    'TJJABATAN', 'GAJIJAMSOSTEK', 'KELOMPOK', 'NILAIJAMSOSTEK', 'NOREKENING', 'NONPWP',
                                    'JKS', 'TANPAJHT', 'ASURANSI', 'BKNKARYAWAN', 'INSENTIFHARIAN', 'KETERANGAN',
                                    'POTJKS', 'BANK', 'ATASNAMA', 'JKM', 'JKK', 'NOSIM', 'SIO', 'STATUSKERJA',
                                    'NOMORBPJS', 'NOMORJAMSOSTEK', 'KELOMPOKPAJAK', 'CLEARINGCODE', 'TJTRANSPORT',
                                    'OPERAT', 'GAJIJP', 'GAJIBULANAN', 'KATEGORIJABATAN', 'NILAIKONTRAK',
                                    'STATUSUPDATE', 'NOODNER', 'STATUSKONTRAK', 'GAJIUMR', 'GAJIHARIAN',
                                    'LEVELMANAJERIAL', 'GOLONGANGAJI', 'KLASIFIKASIKERJA', 'STATUSFULLHK', 'PASSWORD',
                                    'DEVICEID', 'TJKEAHLIAN', 'FASKES', 'INISIAL', 'PENJAMIN', 'NOKK', 'SKILL',
                                    'IDJABATAN', 'LOKASIGAJI', 'EXPSIM', 'PENILAI_3', 'TOKEN_FCM', 'EXPSIO',
                                    'PENILAI_1', 'PENILAI_2', 'NOKTA', 'MASABERLAKUKTA', 'LOKASI'
                                ];
                            @endphp

                            @foreach ($fields as $field)
                                <div class="col-3 mb-3">
                                    <h6 class="text-muted mb-1">{{ $field }}</h6>
                                    <p class="fw-medium">
                                        {{ $employee->$field ?? '-' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Bagian File --}}
                        <hr>
                        <h6 class="fs-14 mt-4 mb-3">Berkas dan Dokumen</h6>
                        <div class="row">
                            @php
                                $files = [
                                    'FOTO' => 'Foto',
                                    'KTP' => 'KTP',
                                    'SIM' => 'SIM',
                                    'JAMSOSTEK' => 'Jamsostek',
                                    'BPJS' => 'BPJS',
                                    'IDCARD' => 'ID Card',
                                    'KK' => 'Kartu Keluarga',
                                    'VAKSIN1' => 'Vaksin 1',
                                    'VAKSIN2' => 'Vaksin 2',
                                    'VAKSIN3' => 'Vaksin 3',
                                    'NPWP' => 'NPWP',
                                    'SURATSEHAT' => 'Surat Sehat',
                                    'SKCK' => 'SKCK',
                                    'SKBN' => 'SKBN',
                                ];
                            @endphp

                            @foreach ($files as $key => $label)
                                <div class="col-3 mb-3">
                                    <h6 class="text-muted mb-1">{{ $label }}</h6>
                                    @if (!empty($employee->$key))
                                        <a href="{{ asset('storage/' . $employee->$key) }}" target="_blank" class="fw-medium text-success">
                                            Lihat File
                                        </a>
                                    @else
                                        <p class="fw-medium text-muted">-</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <hr>
                        <div class="row mt-4">
                            <div class="col-3">
                                <a href="#" class="btn btn-light-success border-success text-body">
                                    Ubah Data
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
