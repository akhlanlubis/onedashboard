@extends('dashboard.partials.layouts.master')

@section('title', 'Tes Beton')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Tes Beton')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<style>
.table.border,
.table.border th,
.table.border td {
    border: 1px solid black !important;
}

.table.border thead th {
    border: 1px solid black !important;
}
</style>

@endsection

@section('content')

    <div id="testPrint" class="row">
        <div class="col-lg-12" style="max-width:1170px;">
            <div class="card">
                <div class="card-body">
                    {{-- HEADER / KOP --}}
                    <div class="invoice-title mobileHide">
                        <div id="container-kop" class="d-flex justify-content-between">
                            <div id="kopSuratKiri" class="mb-0">
                                <img src="{{ asset('assets/images/logo_frp_Indonesia.png') }}" width="120"
                                    alt="Logo FRP">
                            </div>
                            <div id="kopMid" class="text-center">
                                <h1 class="mb-0" style="color:red;font-size:36px;">
                                    PT. FARIKA RIAU PERKASA
                                </h1>
                                <h5 class="mb-0" style="color:blue;font-size:20px">
                                    ONE STOP CONCRETE SOLUTION
                                </h5>
                                <h5 class="mb-0" style="color:blue;font-size:18px">
                                    READYMIX & PRECAST CONCRETE
                                </h5>
                                <p class="mb-0" style="color:blue;font-size:14px;">
                                    Jl. Soekarno Hatta Komp. SKA No. 62 E Pekanbaru
                                </p>
                                <p class="mb-0" style="color:blue;">
                                    Email : customer@farikariauperkasa.com,
                                    Telp. (0761) 571672,
                                    Website : www.farikariauperkasa.com
                                </p>
                            </div>
                            <div id="kopSuratKanan" class="mb-0">
                                <img src="{{ asset('assets/images/logo-kan.png') }}" width="205" alt="Logo KAN">
                            </div>
                        </div>
                    </div>
                    <p class="mb-3 mobileHide"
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
                        <div class="col-sm-12">
                            <table>
                                <tr>
                                    <td style="width:150px"><b>NAMA</b></td>
                                    <td style="width:50px">:</td>
                                    <td style="width:500px;">
                                        {{ $beton->NAMAPELANGGAN }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:150px"><b>PROYEK</b></td>
                                    <td style="width:50px">:</td>
                                    <td style="width:500px;">
                                        {{ $beton->NAMAPROYEK }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width:150px"><b>LOKASI</b></td>
                                    <td style="width:50px">:</td>
                                    <td style="width:500px;">
                                        {{ $beton->LOKASIPROYEK }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 150px"><b>MUTU BETON</td>
                                    <td style="width: 50px">:</td>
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
                                    <td style=""><b>JENIS TEST</td>
                                    <td style="width: 50px">:</td>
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
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">TANGGAL<br>COR</th>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">TANGGAL<br>TES</th>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">UMUR</th>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">BERAT (KG)</th>
                                            <th colspan="2" class="text-center">TEGANGAN TEKAN</th>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                PREDIKSI<br>(28 Hari)<br>FC (MPA)
                                            </th>

                                            <?php if ($jenis->JENISTEST == 'Silinder'): ?>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">
                                                PREDIKSI<br>(28 Hari)<br>K (KG/CM2)
                                            </th>
                                            <?php endif; ?>

                                            <th rowspan="2" class="text-center" style="vertical-align:middle">Percentage<br>to Design</th>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">NAMA PEMBUAT</th>
                                            <th rowspan="2" class="text-center" style="vertical-align:middle">KETERANGAN</th>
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
                                            <td class="text-center"><?= $row->UMUR ?></td>
                                            <td class="text-center"><?= (int) $row->BERAT ?></td>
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
                <div class="row">
                    <div class="row mt-3">
                        {{-- <p class="mb-0 mt-5">Pekanbaru, <?= $day . ' ' . $monthArr[$month] . ' ' . $year ?></p> --}}
                        <div class="d-flex justify-content-between mb-3 me-3">
                            <div>Mengetahui</div>
                            <div style="text-align:right">PT. FARIKA RIAU PERKASA<br>Laboratorium Beton</div>
                        </div>
                        {{-- <div class="d-flex justify-content-between mb-3">
                            <div><?= $data_acc->ACC_DIREK > 0 ? '<img src="' . base_url('temp/KAMIN.png') . '" alt="" width="80" height="80">' : '<button id="btnReqOtorisasiDirek" data-acc="Direktur" class="btn btn-primary waves-effect waves-light"><i class="bx bxs-lock"></i> REQUEST</button>' ?></div>
                            <div><?= $data_acc->ACC_QC > 0 ? '<img src="' . base_url('temp/KAMIN.png') . '" alt="" width="80" height="80">' : '<button id="btnReqOtorisasiQC" data-acc="QC" class="btn btn-primary waves-effect waves-light"><i class="bx bxs-lock"></i> REQUEST</button>' ?></div>
                        </div> --}}
                        <div class="d-flex justify-content-between">
                            <div>
                                <u>{{ $namaCheckedBy->name }}</u>
                            </div>
                            <div style="text-align:right">
                                <u>{{ $namaPreparedBy->name }}</u>
                            </div>
                        </div>
                        <div>
                            <span>Direktur</span>
                        </div>
                    </div>
                    <div class="d-print-none mt-3">
                        <div class="float-end">
                            <button id="btnCopyLinkDirek" class="btn btn-primary btn-sm waves-light waves-effect"><i class="bx bx-copy"></i> LINK DIREKTUR</button>
                            <button id="btnCopyLinkQC" class="btn btn-primary btn-sm waves-light waves-effect"><i class="bx bx-copy"></i> LINK QC</button>
                            <button id="btnWrapTable" class="btn btn-primary btn-sm waves-light waves-effect"><i class="bx bx-table"></i> WRAP</button>
                            <button onclick="history.back()" class="btn btn-light btn-sm waves-effect waves-light">KEMBALI</button>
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
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
