<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Farika Web App" name="description" />
    <meta content="Farika Web App" name="Sakti Prawira Negara" />
    <link rel="shortcut icon" href="https://customer.farikariauperkasa.com/assets/images/favicon.png">
    <link href="https://customer.farikariauperkasa.com/assets/css/bootstrap.min.css" id="bootstrap-style"
        rel="stylesheet" type="text/css" />
    <link href="https://customer.farikariauperkasa.com/assets/css/icons.min.css" rel="stylesheet" type="text/css"
        media="all" />
    <link href="https://customer.farikariauperkasa.com/assets/css/app.min.css" id="app-style" rel="stylesheet"
        type="text/css" />

    <link href="https://customer.farikariauperkasa.com/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />
    <link
        href="https://customer.farikariauperkasa.com/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link
        href="https://customer.farikariauperkasa.com/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />
    <script src="https://customer.farikariauperkasa.com/assets/libs/jquery/jquery.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/node-waves/waves.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/feather-icons/feather.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js">
    </script>
    <script
        src="https://customer.farikariauperkasa.com/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js">
    </script>
    <script
        src="https://customer.farikariauperkasa.com/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js">
    </script>

    <title>Report Karyawan</title>

</head>

<body>
    <style>
        .wrapper {
            position: relative;
            width: 400px;
            height: 200px;
            -moz-user-select: none;
            -webkit-user-select: none;
            -ms-user-select: none;
            user-select: none;
            border: 1px solid #ced4da;
            border-radius: .25rem;
        }

        .signature-pad {
            position: absolute;
            left: 0;
            top: 0;
            width: 400px;
            height: 200px;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            background-color: white;
        }

        @media screen and (max-width: 796px) {

            #kopSuratKiri,
            #kopSuratKanan,
            .penanda,
            .frp-barcode {
                display: none;
            }

            .text-top {
                vertical-align: text-top;
            }
        }
    </style>


    <!-- Sweetalert2 CSS -->
    <link href="https://customer.farikariauperkasa.com/assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet"
        type="text/css" />

    <div class="row">
        <div class="col-lg-12" style="max-width:1000px;">
            <div class="card">
                <div class="card-body">
                    <div class="invoice-title">
                        <div class="text-center">
                            <h5 class="mb-0 fs-4">PT. FARIKA RIAU PERKASA</h5>
                            <h5 class="mb-0 fs-5">LAPORAN HASIL WAWANCARA</h5>
                            <h5 class="mb-4 fs-6">FR-FRP-28-00</h5>
                        </div>
                    </div>
                    <hr style="border: 3px solid;border-color:black">
                    <div class="text-center">
                        <h5 class="mb-0 fs-6">LAPORAN HASIL WAWANCARA</h5>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-12">

                            @php
                                $tglLahir = new DateTime($employee_applicant->TGLLAHIR ?? '2000-01-01');
                                $umur = $tglLahir->diff(new DateTime())->y;
                            @endphp

                            <center>
                                <table class="top-table">
                                    <tr class="text-top">
                                        <input type="hidden" id="noPGW" value="PGW2654">
                                        <td style="width: 170px"><b>NAMA CALON</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px;">{{ $data->nama }}</td>
                                        <td style="width: 170px"><b>JENIS KELAMIN</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px;">{{ $data->jenis_kelamin }}</td>
                                    </tr>
                                    <tr class="text-top">
                                        <td style="width: 170px"><b>UNTUK JABATAN</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px;">{{ $data->untuk_jabatan ?? '-' }}</td>
                                        <td style="width: 170px"><b>LOKASI</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px;">{{ $data->lokasijabatan ?? '-' }}</td>
                                    </tr>
                                    <tr class="text-top">
                                        <td style="width: 170px"><b>UNTUK DEPT.</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px">{{ $data->untuk_debt }}</td>
                                        <td style="width: 170px"><b>TGL WAWANCARA</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px">{{ $data->tgl_wawancara }}</td>
                                    </tr>
                                    <tr class="text-top">
                                        <td style="width: 170px"><b>USIA</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px">
                                            {{ $umur }} Tahun
                                        </td>
                                        <td style="width: 170px"><b>PENDIDIKAN(IPK/NILAI)</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 250px">SMK IPA(81)</td>
                                    </tr>
                                    <tr class="text-top">
                                        <td style="width: 170px"><b>
                                                SEKOLAH </td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 150px">SMK N 5 PADANG</td>
                                        <td style="width: 170px"><b>TAHUN STUDI</td>
                                        <td style="width: 20px">:</td>
                                        <td style="width: 150px">
                                            2017 - 2020 </td>
                                    </tr>
                                </table>
                                <hr>
                                <div class="col-sm-12 p-0">
                                    <div class="table-responsive ms-2">
                                        <table
                                            class="table table-bordered dt-responsive table-nowrap align-middle mb-0 tableProduk"
                                            style="border-width:2px solid;border-color:gray">
                                            <thead style="border-width:2px solid;border-color:gray">
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <th colspan="12" class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        ASPEK YG DINILAI</th>
                                                    <th class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        90-100</th>
                                                    <th class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px;width:200px">
                                                        80-89</td>
                                                    <th class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px;width:200px">
                                                        70-79</td>
                                                    <th class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px;width:200px">
                                                        <70< /td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>PENAMPILAN/SIKAP</b>(Rapi, Sopan, Percaya Diri, Keadaan
                                                        Fisik)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">78.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>PENGETAHUAN/PENGUASAAN PEKERJAAN</b><br>(Kesesuaian
                                                        pengetahuan dengan jabatan yang akan diisi, kemampuan
                                                        menangkap<br> masalah dan ketepatan memberi jawaban yang logis)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>MOTIVASI</b>(Alasan dan Minat Melamar Pekerjaan)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>DRIVE/AMBISI</b>(Semangat, hasrat berprestasi, enerjik,
                                                        keuletan untuk mencapai tujuan)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>INISIATIF/KREATIFITAS</b>(Tindakan untuk memulai sesuatu)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>KOMUNIKASI</b>(Pengungkapan ide/fikiran yang teratur dan
                                                        dapat dimengerti orang lain)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>KONSEP BERPIKIR</b>(Sistematik dan Analitis)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>KEPEMIMPINAN</b>(Pengalaman sebagai pemimpin, kemampuan
                                                        mengkoordinasi, <br>mengorganisir, mengendalikan, dan mengambil
                                                        keputusan)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan="12"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>TES TEKNIS</b>(Kemampuan atau keterampilan yang sesuai dengan
                                                        bidang pekerjaan <br>yang dikehendaki)
                                                    </td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                    <td style="border-width:2px solid;border-color:gray">75.00</td>
                                                    <td style="border-width:2px solid;border-color:gray"></td>
                                                </tr>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan = "12" class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>RATA - RATA</b>
                                                    </td>
                                                    <td colspan = "4" class="text-center"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>75.33</b>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan = "16" class="text-center"
                                                        style="border-width:2px solid;border-color:gray"><b>LAPORAN TES
                                                            TERTULIS </b></td>
                                                </tr>
                                                <tr>
                                                    <td colspan = "5"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px"
                                                        contenteditable="true"><b>Hitungan : </b>
                                                        98.00 </td>
                                                    <td colspan = "5"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>WPT/Pengetahuan Umum : </b>
                                                        20.00
                                                    </td>
                                                    <td colspan = "2"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>IQ : </b>
                                                        115
                                                    </td>
                                                    <td colspan = "6"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>Kognitif/Pengetahuan : </b>
                                                        42.86
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan = "5"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>Konatif/Perilaku : </b>
                                                        46.94
                                                    </td>
                                                    <td colspan = "5"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>Afektif/Perasaan : </b>
                                                        50.00
                                                    </td>
                                                    <td colspan = "3"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>Kepemimpinan : </b>
                                                        50.00
                                                    </td>
                                                    <td colspan = "3"
                                                        style="border-width:2px solid;border-color:gray;font-size:12px">
                                                        <b>DISC : </b>
                                                        C S D I
                                                    </td>
                                                </tr>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan = "16"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        <b>Ekspektasi Gaji : </b>Rp. {{ $data->gaji }}
                                                    </td>
                                                </tr>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan = "16"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        <b>Ringkasan Komentar Pewawancara : </b>
                                                    </td>
                                                </tr>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan = "16"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        {!! str_replace('-', '<br>- ', $data->ringkasan_wawancara) !!}
                                                    </td>
                                                </tr>
                                                <tr style="border-width:2px solid;border-color:gray">
                                                    <td colspan="13"
                                                        style="border-width:2px solid;border-color:gray">Kesimpulan :
                                                    </td>
                                                    <td colspan="3" rowspan="5"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        Dengan ini saya menyatakan <br> bahwa benar saya <br> melakukan
                                                        sesi wawancara <br> pada hari ini <br>dan seluruh pernyataan
                                                        saya <br> yang ditulis dalam <br> kolom komentar adalah <br>
                                                        benar tanpa ada <br>paksaan, bujuk rayu, <br> intimidasi dan
                                                        dalam <br>kondisi sadar dan sehat <br> sehingga saya siap untuk
                                                        <br> mempertanggungjawabkannya
                                                        <div style="text-align:right;clear:right">
                                                            <br>
                                                            Yang Diwawancarai
                                                            <br>
                                                            <img src="{{ $data->ttdwawancara }}" alt="TTD Wawancara"
                                                                id="btnttdwawancara" class=" signaturewawancara"
                                                                style="width:60px;height:60px;float:right">
                                                            <br>
                                                            <br>
                                                            <br>
                                                            <br>
                                                            RIDHO YUSNALDI
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center" colspan = "3"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        <b>PEWAWANCARA</b>
                                                    </td>
                                                    <td class="text-center" colspan = "3"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        <b>USER</b>
                                                    </td>
                                                    <td class="text-center" colspan="3"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        <b>DIPERIKSA
                                                    </td>
                                                    <td class="text-center" colspan="2"
                                                        style="border-width:2px solid;border-color:gray;font-size:11px">
                                                        <b>DISETUJUI
                                                    </td>
                                                    <td class="text-center" colspan="2"
                                                        style="border-width:2px solid;border-color:gray;width:200px;font-size:11px">
                                                        <b>DIKETAHUI
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center" colspan = "3"
                                                        style="border-width:2px solid;border-color:gray"><img
                                                            src="#" style="width:110px;height:110px"></td>
                                                    <td class="text-center" colspan = "3"
                                                        style="border-width:2px solid;border-color:gray"><img
                                                            src="{{ $data->ttduser }}"
                                                            style="width:110px;height:110px"></td>
                                                    <td colspan="3" class="text-center"
                                                        style="border-width:2px solid;border-color:gray"></td>
                                                    <td colspan="2" class="text-center"
                                                        style="border-width:2px solid;border-color:gray">
                                                        <img src="{{ $data->ttd_user }}"
                                                            style="width:60px;height:60px">
                                                    </td>
                                                    <td colspan="2" class="text-center"
                                                        style="border-width:2px solid;border-color:gray"><img
                                                            src="{{ $data->ttddirektur }}"
                                                            style="width:60px;height:60px"></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center" colspan="3"
                                                        style="border-width:2px solid;border-color:gray;height:10px;font-size:9px">
                                                        <b>NADYA INGRIDA</b>
                                                    </td>
                                                    <td class="text-center" colspan="3"
                                                        style="border-width:2px solid;border-color:gray;font-size:9px">
                                                        <b>ETI RATNAWATI</b>
                                                    </td>
                                                    <td class="text-center" colspan="3"
                                                        style="border-width:2px solid;border-color:gray;font-size:9px">
                                                        <b>DESRI LAILI, S.Psi
                                                    </td>
                                                    <td class="text-center" colspan="2"
                                                        style="border-width:2px solid;border-color:gray;font-size:9px">
                                                        <b>RUSLINDA D, M.Psi
                                                    </td>
                                                    <td class="text-center" colspan="2"
                                                        style="border-width:2px solid;border-color:gray;font-size:9px">
                                                        <b>KAMIN S.T., M. Const.MGT.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center" colspan = "3"
                                                        style="border-width:2px solid;border-color:gray;height:10px;font-size:9px">
                                                        <b>Kasi. HRD</b>
                                                    </td>
                                                    <td class="text-center" colspan = "3"
                                                        style="border-width:2px solid;border-color:gray;height:10px;font-size:9px">
                                                        <b>
                                                            KADIV. MARKETING <br> & OPERASIONAL
                                                    </td>
                                                    <td class="text-center" colspan="3"
                                                        style="border-width:2px solid;border-color:gray;height:10px;font-size:9px">
                                                        <b>Ka.Dept HRD
                                                    </td>
                                                    <td class="text-center" colspan="2"
                                                        style="border-width:2px solid;border-color:gray;height:10px;font-size:9px">
                                                        <b>Ka.Div HRD
                                                    </td>
                                                    <td class="text-center" colspan="2"
                                                        style="border-width:2px solid;border-color:gray;height:10px;font-size:9px">
                                                        <b>DIREKTUR/WADIR
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="d-print-none mt-3">
                        <div class="float-end">
                            <button onclick="window.print()"
                                class="btn btn-warning btn-sm waves-effect waves-light"><i class="bx bx-printer"></i>
                                PRINT</button>
                            <button onclick="history.back()"
                                class="btn btn-sm btn-light waves-effect waves-light">KEMBALI</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- signature modal -->
    <form id="signatureForm" method="post" action="" class="needs-validation">
        <div class="modal fade" id="signatureModal" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="signatureModalLabel">TANDA TANGAN</h5>
                        <button id="signatureCancelDraw" type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div id="signatureData" class="modal-body">

                        <div class="wrapper m-auto">
                            <canvas id="signature-pad" class="signature-pad" width="400" height="200"></canvas>
                        </div>


                    </div>

                    <div class="modal-footer">
                        <input type="hidden" id="dataId" name="dataId">
                        <button id="btnSimpanDraw" type="button"
                            class="btn btn-primary waves-effect waves-primary">SIMPAN</button>
                        <button id="clearDraw" type="button"
                            class="btn btn-light waves-effect waves-light">RESET</button>
                    </div>
                </div>
            </div>
    </form>
    </div>
    <!-- end signature modal -->

    <!-- Sweetalert2 JS -->
    <script src="https://customer.farikariauperkasa.com/assets/libs/sweetalert2/sweetalert2.min.js"></script>
    <script src="https://customer.farikariauperkasa.com/assets/signature_pad/signature_pad.umd.js"></script>
    <script src="https://unpkg.com/qrious@4.0.2/dist/qrious.min.js"></script>


    <script type="text/javascript">
        var canvas = $('#signature-pad')[0];
        let clearDraw = $('#clearDraw');
        let saveDraw = $('#btnSimpanDraw');
        let signatureCancelDraw = $('#signatureCancelDraw');


        const iconLoad = '<i id="iconLoad" class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>';
        const loader =
            '<div class="text-center"><div class="spinner-border text-primary m-1" role="status"><span class="sr-only">Loading...</span></div></div>';

        $('#btnACC').click(function(e) {
            e.preventDefault();

            const btn = $(this);

            const noPGW = 'PGW2654';
            const defaultIcon = '<i class="bx bxs-lock"></i> ';

            $.ajax({
                url: 'https://customer.farikariauperkasa.com/direktur/acc_karyawan',
                method: 'POST',
                data: {
                    noPGW
                },
                dataType: 'JSON',
                beforeSend: function() {
                    btn.empty();
                    btn.text('memproses');
                    btn.prepend(iconLoad);
                },
            }).done(res => {
                // console.log(res);

                if (!res.status) {
                    Swal.fire({
                        title: 'Error!',
                        text: res.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    btn.empty();
                    btn.text('ACC');
                    btn.prepend(defaultIcon);
                    return;
                }

                Swal.fire({
                    title: 'Success!',
                    text: res.message,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    location.reload();
                });

                btn.empty();
                btn.text('ACC');
                btn.prepend(defaultIcon);

            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const qrCanvas = document.getElementById('qrCodeCanvas');
            const qrData = qrCanvas.getAttribute('data-qr-value');

            const qrSize = Math.min(qrCanvas.width, qrCanvas
                .height); // Ambil nilai yang lebih kecil agar QR code tidak terpotong

            if (qrData) {
                // Buat instance QRious dan gambar QR Code
                new QRious({
                    element: qrCanvas, // Elemen canvas target
                    value: qrData, // Data yang akan dienkode dalam QR Code
                    size: qrSize, // Ukuran QR Code dalam piksel, disesuaikan dengan canvas
                    padding: 15 // Jarak padding di sekitar QR Code
                });
            } else {
                console.error("Tidak ada data QR yang ditemukan.");
                qrCanvas.style.display = 'none'; // Sembunyikan canvas jika tidak ada data
                const errorMsg = document.createElement('p');
                errorMsg.style.color = 'red';
                errorMsg.textContent = 'Gagal membuat QR Code: Data tidak tersedia.';
                qrCanvas.parentNode.insertBefore(errorMsg, qrCanvas.nextSibling);
            }
        });
    </script>
</body>

</html>
