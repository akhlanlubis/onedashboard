@extends('dashboard.partials.layouts.master')

@section('title', 'Tes Beton')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Tes Beton')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .table.border,
        .table.border th,
        .table.border td {
            border: 1px solid black !important;
        }

        .table.border thead th {
            border: 1px solid black !important;
        }

        .table {
            font-size: 12px;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .table thead th {
            font-weight: 600;
        }

        .table td {
            font-weight: 400;
        }

        .company-header {
            font-family: "Segoe UI", Arial, sans-serif;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .company-header img {
            object-fit: contain;
        }

        .company-name {
            font-family: "Bookman Old Style", Georgia, serif;
            color: #d00000;
            font-size: 34px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .company-tagline {
            font-family: "Bookman Old Style", Georgia, serif;
            color: #003366;
            font-size: 18px;
            font-weight: bold;
        }

        .company-info {
            color: #003366;
            font-size: 13px;
            font-weight: 500;
        }

        .header-divider {
            border-top: 3px solid #003366;
            margin-top: 10px;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #testPrint,
            #testPrint * {
                visibility: visible;
            }

            #testPrint {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>

@endsection

@section('content')
    <div class="d-flex justify-content-center">
        <div id="testPrint" class="row">
            <div class="col-lg-12" style="max-width:1000px;">
                <div class="card">
                    <div class="card-body">
                        {{-- HEADER --}}
                        <div class="d-flex justify-content-between align-items-center company-header">
                            <div>
                                <img src="{{ asset('assets/images/logo_frp_Indonesia.png') }}" width="120"
                                    alt="Logo FRP">
                            </div>
                            <div class="text-center">
                                <h1 class="company-name mb-0">
                                    PT. FARIKA RIAU PERKASA
                                </h1>
                                <div class="company-tagline">
                                    ONE STOP CONCRETE SOLUTION
                                </div>
                                <div class="company-tagline" style="font-size:16px;">
                                    READYMIX & PRECAST CONCRETE
                                </div>
                                <div class="company-info mt-0">
                                    Jl. Soekarno Hatta Komp. SKA No. 62 E Pekanbaru
                                </div>
                                <div class="company-info">
                                    Email : customer@farikariauperkasa.com |
                                    Telp. (0761) 571672 |
                                    Website : www.farikariauperkasa.com
                                </div>
                            </div>
                            <div>
                                <img src="{{ asset('assets/images/logo-kan.png') }}" width="180" alt="Logo KAN">
                            </div>
                        </div>
                        <div class="header-divider"></div>

                        <p class="mb-3"
                            style="color:blue;border-style:solid solid double solid; border-width:1px 1px 4px 1px">
                        </p>
                        {{-- JUDUL --}}
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-hover table-bordered align-middle mb-0">
                                    <tr>
                                        <td colspan="3" style="text-align:center;font-size:15px">
                                            <b>DATA HASIL TEST BETON</b>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <br>
                        {{-- INFORMASI DETAIL --}}
                        <div class="row">
                            <div class="col-sm-12 mb-4">
                                <table>
                                    <tr>
                                        <td style="width: 120px"><b>NAMA</b></td>
                                        <td style="width: 20px">:</td>
                                        <td>
                                            {{ $beton->NAMAPELANGGAN }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 120px"><b>PROYEK</b></td>
                                        <td style="width: 20px">:</td>
                                        <td>
                                            {{ $beton->NAMAPROYEK }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>LOKASI</b></td>
                                        <td style="width: 20px">:</td>
                                        <td>
                                            {{ $beton->LOKASIPROYEK }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 120px"><b>MUTU BETON</td>
                                        <td style="width: 20px">:</td>
                                        <?php
                                        $MUTUK = intval(substr($beton->MUTUBETON, 2));
                                        $NILAIFC = ($MUTUK * 0.83) / 10.197;
                                        if ($jenis->JENISTEST == 'Silinder') {
                                            echo '<td style="width: 500px;">' . $beton->MUTUBETON . ' ' . $beton->MUTUBETON1 . ' ' . $beton->MUTUBETON2 . ' SLUMP ' . intval($beton->SLUMP) . '(fc ' . number_format($NILAIFC, 2) . ' )</td>';
                                        } else {
                                            echo '<td style="width: 500px;">' . $beton->MUTUBETON . ' ' . $beton->MUTUBETON1 . ' ' . $beton->MUTUBETON2 . ' SLUMP ' . intval($beton->SLUMP) . '</td>';
                                        }
                                        ?>
                                    </tr>
                                    <tr>
                                        <td style="width: 120px"><b>JENIS TEST</td>
                                        <td style="width: 20px">:</td>
                                        <?php
                                        if ($jenis->JENISTEST == 'Silinder') {
                                            echo '<td style="width: 150px;">' . $jenis->JENISTEST . '(Luas Bidang Tekan : 176,625 cm2)</td>';
                                        } else {
                                            echo '<td style="width: 150px;">' . $jenis->JENISTEST . '(Luas Bidang Tekan : 225 cm2)</td>';
                                        }
                                        ?>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-sm-12 p-0">
                                <div class="table-responsive ms-2">
                                    <table class="table table-hover align-middle border">
                                        <thead>
                                            <tr style="border:1px solid white">
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">NO</th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                    TANGGAL<br>COR</th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                    TANGGAL<br>TES</th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">UMUR
                                                </th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">BERAT
                                                    (KG)
                                                </th>
                                                <th colspan="2" class="text-center">TEGANGAN TEKAN</th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                    PREDIKSI<br>(28 Hari)<br>FC (MPA)
                                                </th>

                                                <?php if ($jenis->JENISTEST == 'Silinder'): ?>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                    PREDIKSI<br>(28 Hari)<br>K (KG/CM2)
                                                </th>
                                                <?php endif; ?>

                                                <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                    Percentage<br>to Design</th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">NAMA
                                                    PEMBUAT</th>
                                                <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                    KETERANGAN
                                                </th>
                                            </tr>
                                            <tr>
                                                <th class="text-center">KN</th>
                                                <?php if ($jenis->JENISTEST == 'Silinder'): ?>
                                                <th class="text-center">FC (MPA)</th>
                                                <?php else: ?>
                                                <th class="text-center">KG/CM2</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $MUTUK   = intval(substr($beton->MUTUBETON, 2));
                                            $NILAIFC = $MUTUK * 0.83 / 10.197;
                                            $datasets = [
                                                $detailTes7,
                                                $detailTes14,
                                                $detailTes28
                                            ];
                                            $noGlobal = 1;
                                            foreach ($datasets as $dataTes):
                                                if (count($dataTes) == 0) continue;
                                                $totalPrediksi = 0;
                                                foreach ($dataTes as $row):
                                                    $tglCor  = date('d M, Y', strtotime($row->TANGGAL));
                                                    $tglTes  = date('d M, Y', strtotime($row->TANGGALTEST));
                                                    $prediksi28K = ($row->PREDIKSI / 0.83) * 10.197;
                                                    if ($jenis->JENISTEST == 'Kubus') {
                                                        $valP = ($row->KG / $MUTUK) * 100;
                                                    } else {
                                                        $valP = ($row->KG / $NILAIFC) * 100;
                                                    }
                                            ?>
                                            <tr>
                                                <td class="text-center"><?= $noGlobal++ ?></td>
                                                <td class="text-center"><?= $tglCor ?></td>
                                                <td class="text-center"><?= $tglTes ?></td>
                                                <td class="text-center"><?= (int) $row->UMUR ?></td>
                                                <td class="text-center"><?= $row->BERAT ?></td>
                                                <td class="text-center"><?= $row->KN ?></td>
                                                <td class="text-center"><?= $row->KG ?></td>
                                                <td class="text-center"><?= $row->PREDIKSI ?></td>

                                                <?php if ($jenis->JENISTEST == 'Silinder'): ?>
                                                <td class="text-center"><?= number_format($prediksi28K, 2, '.', '') ?></td>
                                                <?php endif; ?>

                                                <td class="text-center"><?= number_format($valP, 2, '.', '') ?></td>
                                                <td class="text-center"><?= $row->NAMA ?></td>
                                                <td class="text-center"><?= $row->KET ?></td>
                                            </tr>
                                            <?php
                                            $totalPrediksi += $row->PREDIKSI;
                                            endforeach;
                                            $avg = $totalPrediksi / count($dataTes);
                                        ?>
                                            <tr>
                                                <td colspan="<?= $jenis->JENISTEST == 'Silinder' ? 12 : 11 ?>"
                                                    style="text-align:center">
                                                    Nilai Rata - Rata :
                                                    <?= number_format($avg, 2, '.', '') ?>
                                                    <?= $jenis->JENISTEST == 'Silinder' ? ' fc Mpa' : ' KG/CM2' ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @php
                            $nikLogin = auth()->user()->nik ?? null;
                        @endphp

                        <div class="row mt-8">
                            {{-- <div class="col-12 text-end mb-0">
                                Pekanbaru, {{ $tanggal }}
                            </div> --}}
                            {{-- <div class="col-6 text-start">
                                Checked By
                            </div>
                            <div class="col-6 text-end">
                                Prepared By
                            </div>
                            <div class="col-6 text-start mt-4 d-flex align-items-center">
                                @if (!empty($beton->TTD_CHECKEDBY))
                                    <img src="{{ $beton->TTD_CHECKEDBY }}" width="90">
                                @elseif ($nikLogin == $beton->CHECKEDBY)
                                    <form action="{{ route('concrete.approval', encrypt($beton->KODEJADWAL)) }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" name="field" value="TTD_CHECKEDBY">
                                        <button type="button" class="btn btn-sm btn-success"
                                            data-alert="approveConfirm">
                                            Approve
                                        </button>
                                    </form>
                                @else
                                    <td>
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>
                                            <i class="bi bi-lock-fill me-1"></i> Approve
                                        </button>
                                @endif
                            </div>
                            <div class="col-6 text-end mt-4 d-flex align-items-center justify-content-end">
                                @if (!empty($beton->TTD_PREPAREDBY))
                                    <img src="{{ $beton->TTD_PREPAREDBY }}" width="90">
                                @elseif ($nikLogin == $beton->PREPAREDBY)
                                    <form action="{{ route('concrete.approval', encrypt($beton->KODEJADWAL)) }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" name="field" value="TTD_PREPAREDBY">
                                        <button type="button" class="btn btn-sm btn-success"
                                            data-alert="approveConfirm">Approve</button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary" disabled>
                                        <i class="bi bi-lock-fill me-1"></i> Approve
                                    </button>
                                @endif
                            </div>
                            <div class="col-6 text-start mt-4">
                                {{ $namaCheckedBy->name ?? '-' }}
                            </div>
                            <div class="col-6 text-end mt-4">
                                {{ $namaPreparedBy->name ?? '-' }}
                            </div> --}}
                        </div>
                        <table class="table table-borderless text-center align-middle m-0">

                            <tbody>
                                <tr class="text-center">
                                    <td></td>
                                    <td></td>
                                    <td class="pb-0 fs-6 text-end" width="30%">Pekanbaru, {{ $tanggal }}</td>
                                </tr>
                                <tr class="text-center">
                                    <td class="p-0 fs-6" width="32%">Checked By</td>
                                    <td></td>
                                    <td class="p-0 fs-6" width="32%">Prepared By</td>
                                </tr>

                                <tr class="text-center">
                                    <td class="p-2" width="32%">
                                        @if (!empty($beton->TTD_CHECKEDBY))
                                            <img src="{{ $beton->TTD_CHECKEDBY }}" width="90">
                                        @elseif ($nikLogin == $beton->CHECKEDBY)
                                            <form action="{{ route('concrete.approval', encrypt($beton->KODEJADWAL)) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="field" value="TTD_CHECKEDBY">
                                                <button type="button" class="btn btn-sm btn-success"
                                                    data-alert="approveConfirm">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                <i class="bi bi-lock-fill me-1"></i> Approve
                                            </button>
                                        @endif
                                    </td>

                                    <td></td>

                                    <td class="p-2" width="32%">
                                        @if (!empty($beton->TTD_PREPAREDBY))
                                            <img src="{{ $beton->TTD_PREPAREDBY }}" width="90">
                                        @elseif ($nikLogin == $beton->PREPAREDBY)
                                            <form action="{{ route('concrete.approval', encrypt($beton->KODEJADWAL)) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="field" value="TTD_PREPAREDBY">
                                                <button type="button" class="btn btn-sm btn-success"
                                                    data-alert="approveConfirm">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                <i class="bi bi-lock-fill me-1"></i> Approve
                                            </button>
                                        @endif
                                    </td>
                                </tr>

                                <tr class="text-center">
                                    <td class="p-2 fs-6" width="32%">{{ $namaCheckedBy->name ?? '-' }}</td>
                                    <td></td>
                                    <td class="p-2 fs-6" width="32%">{{ $namaPreparedBy->name ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>


                        {{-- <div class="card-group">
                            <div class="card">
                                <div class="card-body text-center">
                                    <P>Checked By</P>
                                    <div>
                                        @if (!empty($beton->TTD_CHECKEDBY))
                                            <img src="{{ $beton->TTD_CHECKEDBY }}" width="90">
                                        @elseif ($nikLogin == $beton->CHECKEDBY)
                                            <form action="{{ route('concrete.approval', encrypt($beton->KODEJADWAL)) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="field" value="TTD_CHECKEDBY">
                                                <button type="button" class="btn btn-sm btn-success"
                                                    data-alert="approveConfirm">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                    <i class="bi bi-lock-fill me-1"></i> Approve
                                                </button>
                                        @endif
                                    </div>
                                    <p class="mt-5">{{ $namaCheckedBy->name ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="card">
                            </div>
                            <div class="card">
                            </div>
                            <div class="card">
                                <div class="card-body text-center">
                                    <p>Prepared By</p>
                                    <div>
                                        @if (!empty($beton->TTD_PREPAREDBY))
                                            <img src="{{ $beton->TTD_PREPAREDBY }}" width="90">
                                        @elseif ($nikLogin == $beton->PREPAREDBY)
                                            <form action="{{ route('concrete.approval', encrypt($beton->KODEJADWAL)) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="field" value="TTD_PREPAREDBY">
                                                <button type="button" class="btn btn-sm btn-success"
                                                    data-alert="approveConfirm">Approve</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                <i class="bi bi-lock-fill me-1"></i> Approve
                                            </button>
                                        @endif
                                    </div>
                                    <p class="mt-5">{{ $namaPreparedBy->name ?? '-' }}</p>
                                </div>
                            </div>
                        </div> --}}
                        <div class="d-print-none mt-3">
                            <div class="float-end">
                                <button type="button" onclick="window.history.back();"
                                    class="btn btn-light btn-sm waves-effect waves-light">
                                    <i class="bi bi-arrow-left"></i> KEMBALI
                                </button>
                                <button onclick="window.print()"
                                    class="btn btn-primary btn-sm waves-effect waves-light ms-2">
                                    <i class="bi bi-printer me-1"></i> PRINT
                                </button>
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
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/js/ui/sweetalert.init.js') }}"></script>


    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    @if (session('success'))
        <script>
            $(document).ready(function() {
                SuccessAlert();
            });
        </script>
    @endif
@endsection
