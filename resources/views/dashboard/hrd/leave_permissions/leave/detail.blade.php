@extends('dashboard.partials.layouts.master')

@section('title', 'Detail Pengajuan Cuti')

@section('title-sub', 'Pages')
@section('pagetitle', 'Detail Pengajuan Cuti')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
            color: #222;
        }

        .container {
            width: 900px;
            margin: auto;
            background: #fff;
            border: 2px solid #000;
            padding: 16px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 13px;
            vertical-align: top;
        }

        /* ===== Header ===== */
        .header-table td {
            border: 1px solid #000;
            vertical-align: middle;
        }

        .logo {
            width: 140px;
            text-align: center;
        }

        .logo img {
            max-width: 90px;
        }

        .company {
            text-align: center;
        }

        .company h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .company h3 {
            margin: 6px 0 0;
            font-size: 14px;
            font-weight: normal;
        }

        /* ===== Section ===== */
        .section td {
            background: #e9ecef;
            font-weight: bold;
            text-align: center;
            font-size: 14px;
        }

        .label {
            width: 190px;
            font-weight: bold;
            background: #f8f9fa;
        }

        /* ===== Photo ===== */
        .photo {
            width: 90px;
            height: 120px;
            text-align: center;
            font-size: 11px;
            color: #666;
        }

        /* ===== Statement ===== */
        .statement {
            border: 1px solid #000;
            padding: 12px 14px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .statement ol {
            padding-left: 18px;
            margin: 0 0 8px;
        }

        .statement li {
            margin-bottom: 4px;
            line-height: 1.4;
        }

        .statement p {
            margin: 0;
        }

        /* ===== Signature ===== */
        .signature td {
            text-align: center;
            height: 90px;
            vertical-align: bottom;
            font-size: 13px;
        }

        .sign-space {
            padding-top: 40px;
            font-weight: bold;
        }



        /* ===== Print Button ===== */
        .print-wrapper {
            width: 900px;
            margin: 0 auto 16px;
            text-align: right;
        }

        .btn-print {
            background: #000;
            color: #fff;
            border: none;
            padding: 8px 18px;
            font-size: 13px;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-print:hover {
            background: #333;
        }

        /* ===== Print ===== */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .container {
                border: none;
                width: 100%;
            }

            .print-wrapper {
                display: none;
            }
        }
    </style>
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Detail</h6>

                        <div class="mb-8">
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Nama Karyawan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $leaveRequest->user->name }}</p>
                                </div>
                            </div>
                            <div class="row mb-6">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Deskripsi:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{!! $leaveRequest->reason !!}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-3">
                                    <form action="{{ route('leave_request.update_status', $leaveRequest->id) }}"
                                        method="post">
                                        @csrf
                                        @method('patch')

                                        <button type="submit" class="badge bg-success border text-light"
                                            name="status_supervisor" value="approved">
                                            Approved
                                        </button>

                                        <button type="submit" class="badge bg-danger border text-light"
                                            name="status_supervisor" value="rejected">
                                            Rejected
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-12 mb-4">
                <div class="container">
                    <!-- Header -->
                    <table class="table header-table">
                        <tr>
                            <td class="logo">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Perusahaan">
                            </td>
                            <td class="company">
                                <h2>PT. FARIKA RIAU PERKASA</h2>
                                <h3>FORM PERMOHONAN IZIN</h3>
                            </td>
                        </tr>
                    </table>

                    <!-- Pemohon -->
                    <table class="table">
                        <tr class="section">
                            <td colspan="4">DATA PEMOHON</td>
                        </tr>
                        <tr>
                            <td class="label">NIK</td>
                            <td colspan="3">: {{ $leaveRequest->user->nik }}</td>
                        </tr>
                        <tr>
                            <td class="label">Nama Karyawan</td>
                            <td colspan="3">: {{ ucwords(strtolower($leaveRequest->user->name)) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Departemen</td>
                            <td colspan="3">: {{ $leaveRequest->user->employee->division->name }}</td>
                        </tr>
                    </table>

                    <!-- Jenis Izin -->
                    <table class="table">
                        <tr class="section">
                            <td colspan="4">JENIS IZIN YANG DIMOHON</td>
                        </tr>
                        <tr>
                            <td class="label">Tanggal Izin</td>
                            <td>Dari : {{ Carbon\Carbon::parse($leaveRequest->start_date)->format('d F Y') }}</td>
                            <td>s/d : {{ Carbon\Carbon::parse($leaveRequest->end_date)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Alasan Izin</td>
                            <td colspan="3" style="height:60px;">
                                {!! $leaveRequest->reason !!}
                            </td>
                        </tr>
                    </table>

                    <!-- Pendelegasian -->
                    @foreach ($leaveRequest->delegations->chunk(2) as $pair)
                        <table class="table">
                            <tr class="section">
                                <td colspan="6">PENDELEGASIAN TUGAS & TANGGUNG JAWAB</td>
                            </tr>

                            <tr>
                                <td class="label">Nama</td>
                                <td>{{ $pair[0]->delegatedUser->name ?? '-' }}</td>
                                <td class="photo" rowspan="4">
                                    <div style="height: 100%; border: 1px solid black; border-radius: 10px;"></div>
                                </td>

                                <td class="label">Nama</td>
                                <td>{{ $pair[1]->delegatedUser->name ?? '-' }}</td>
                                <td class="photo" rowspan="4">
                                    <div style="height: 100%; border: 1px solid black; border-radius: 10px;"></div>
                                </td>
                            </tr>

                            <tr>
                                <td class="label">Jabatan</td>
                                <td>{{ $pair[0]->delegatedUser->employee->JABATAN ?? '-' }}</td>

                                <td class="label">Jabatan</td>
                                <td>{{ $pair[1]->delegatedUser->employee->JABATAN ?? '-' }}</td>
                            </tr>

                            <tr>
                                <td class="label">Tugas</td>
                                <td>{{ $pair[0]->task_title ?? '-' }}</td>

                                <td class="label">Tugas</td>
                                <td>{{ $pair[1]->task_title ?? '-' }}</td>
                            </tr>

                            <tr>
                                <td class="label">Departemen</td>
                                <td>{{ $pair[0]->delegatedUser->employee->division->name ?? '-' }}</td>

                                <td class="label">Departemen</td>
                                <td>{{ $pair[1]->delegatedUser->employee->division->name ?? '-' }}</td>
                            </tr>
                        </table>
                    @endforeach


                    <!-- Pernyataan -->
                    <div class="statement">
                        <p>Dengan ini saya menyatakan telah mengetahui tentang ketentuan izin, yaitu :</p>
                        <ol>
                            <li>
                                Saya tahu bahha pengajuan izin wajib diajukan selambat-lambatnya 1 (satu) Minggu sebelum
                                tanggal
                                pelaksanaan izin. Izin hanya dapat dijalankan apabila telah mendapatkan persetujuan tertulis
                                dari
                                Atasan langsung, Kepala Bagian/BP/User, serta Departemen HRD. Apabila pengajuan izin
                                dilakukan
                                secara mendadak dan tetap di setujui, maka ketidakhadiran tersebut berlaku sebagai izin
                                tanpa upah
                                dengan menggunakan Formulir Izin.
                            </li>
                            <li>
                                Saya tahu bahwa karyawan wajib kembali bekerja tepat pada tanggal yang telah disetujui dalam
                                permohonan izin. Kelebihan hariizin yang diambil tanpa persetujuan akan diperhitungkan
                                sebagai
                                Mangkir. Pelaksanaan cuti tanpa adanya persetujuan juga dianggap sebagai Mangkir.
                            </li>
                            <li>
                                Saya tahu bahwa mangkir merupakan bentuk pelanggaran disiplin dengan sanksi berupa upah
                                tidak
                                dibayarkan. Selain itu, dikenakan denda mangkir sebesar 1 (satu) kali upah harian untuk
                                setiap 1
                                (satu) hari mangkir.
                            </li>
                            <li>
                                Saya tahu bahwa apabila karyawan mangkir selama 5 (lima) hari berturut-turut, maka karyawan
                                dianggap
                                mengundurkan diri secara sepihak tanpa melalui prosedur pengunduran diri yang berlaku. Atas
                                pelanggaran tersebut, saya bersedia menerima konsekuensi berupa kewajiban membayar sisa
                                nilai masa
                                perjanjian kerja, yang dapat dipotong langsung dari sisa upah. Atas pelanggaran tersebut,
                                saya
                                bersedia menerima konsekuensi berupa kewajiban membayar sisa nilai masa perjanjian kerja,
                                yang dapat
                                dipotong langsung dari sisa upah
                            </li>
                            <li>
                                Saya bersedia menerima setiap bentuk sanksi sesuai Peraturan Perusahaan yang berlaku,
                                apabila
                                melakukan pelanggaran sebagaimana dimaksud di atas
                            </li>
                        </ol>
                        <p>Demikian pernyataan izin ini saya buat dengan sadar tanpa paksaan dari pihak manapun untuk dapat
                            dipergunakan sebagimana mestinya.</p>
                    </div>

                    <!-- Tanda Tangan -->
                    <table class="table signature">
                        <tr>
                            <td>Diajukan Oleh</td>
                            <td>Disetujui Oleh</td>
                            <td>Mengetahui</td>
                        </tr>
                        <tr>
                            <td class="sign-space">
                                @if ($leaveRequest->barcode_text)
                                    <div style="margin-bottom: 6px;">
                                        <img src="{{ $leaveRequest->barcode_text }}" width="150">
                                    </div>
                                @endif
                                <div>Pemohon</div>
                            </td>
                            <td class="sign-space">
                                @if ($leaveRequest->barcode_text_supervisor)
                                    <div style="margin-bottom: 6px;">
                                        <img src="{{ $leaveRequest->barcode_text_supervisor }}" width="150">
                                    </div>
                                @endif
                                <div>Atasan</div>
                            </td>

                            <td class="sign-space">
                                @if ($leaveRequest->barcode_text_hr)
                                    <div style="margin-bottom: 6px;">
                                        <img src="{{ $leaveRequest->barcode_text_hr }}" width="150">
                                    </div>
                                @endif
                                <div>Kadiv. GA / HRD</div>
                            </td>
                        </tr>
                    </table>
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
