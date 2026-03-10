<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Permohonan Izin</title>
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
        }
    </style>
</head>

<body>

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
                <td colspan="3">:</td>
            </tr>
            <tr>
                <td class="label">Nama Karyawan</td>
                <td colspan="3">:</td>
            </tr>
            <tr>
                <td class="label">Departemen</td>
                <td colspan="3">:</td>
            </tr>
        </table>

        <!-- Jenis Izin -->
        <table class="table">
            <tr class="section">
                <td colspan="4">JENIS IZIN YANG DIMOHON</td>
            </tr>
            <tr>
                <td class="label">Tanggal Izin</td>
                <td>Dari :</td>
                <td>s/d :</td>
            </tr>
            <tr>
                <td class="label">Alasan Izin</td>
                <td colspan="3" style="height:60px;"></td>
            </tr>
        </table>

        <!-- Pendelegasian -->
        <table class="table">
            <tr class="section">
                <td colspan="6">PENDELEGASIAN TUGAS & TANGGUNG JAWAB</td>
            </tr>
            <tr>
                <td class="label">Nama</td>
                <td></td>
                <td class="photo" rowspan="4">
                    <div style="height: 100%; border: 1px solid black; border-radius: 10px;"></div>
                </td>
                <td class="label">Nama</td>
                <td></td>
                <td class="photo" rowspan="4">
                    <div style="height: 100%; border: 1px solid black; border-radius: 10px;"></div>
                </td>
            </tr>
            <tr>
                <td class="label">Jabatan</td>
                <td></td>
                <td class="label">Jabatan</td>
                <td></td>
            </tr>
            <tr>
                <td class="label">Tugas</td>
                <td></td>
                <td class="label">Tugas</td>
                <td></td>
            </tr>
            <tr>
                <td class="label">Departemen</td>
                <td></td>
                <td class="label">Departemen</td>
                <td></td>
            </tr>
        </table>

        <!-- Pernyataan -->
        <div class="statement">
            <p>Dengan ini saya menyatakan telah mengetahui tentang ketentuan izin, yaitu :</p>
            <ol>
                <li>
                    Saya tahu bahha pengajuan izin wajib diajukan selambat-lambatnya 1 (satu) Minggu sebelum tanggal
                    pelaksanaan izin. Izin hanya dapat dijalankan apabila telah mendapatkan persetujuan tertulis dari
                    Atasan langsung, Kepala Bagian/BP/User, serta Departemen HRD. Apabila pengajuan izin dilakukan
                    secara mendadak dan tetap di setujui, maka ketidakhadiran tersebut berlaku sebagai izin tanpa upah
                    dengan menggunakan Formulir Izin.
                </li>
                <li>
                    Saya tahu bahwa karyawan wajib kembali bekerja tepat pada tanggal yang telah disetujui dalam
                    permohonan izin. Kelebihan hariizin yang diambil tanpa persetujuan akan diperhitungkan sebagai
                    Mangkir. Pelaksanaan cuti tanpa adanya persetujuan juga dianggap sebagai Mangkir.
                </li>
                <li>
                    Saya tahu bahwa mangkir merupakan bentuk pelanggaran disiplin dengan sanksi berupa upah tidak
                    dibayarkan. Selain itu, dikenakan denda mangkir sebesar 1 (satu) kali upah harian untuk setiap 1
                    (satu) hari mangkir.
                </li>
                <li>
                    Saya tahu bahwa apabila karyawan mangkir selama 5 (lima) hari berturut-turut, maka karyawan dianggap
                    mengundurkan diri secara sepihak tanpa melalui prosedur pengunduran diri yang berlaku. Atas
                    pelanggaran tersebut, saya bersedia menerima konsekuensi berupa kewajiban membayar sisa nilai masa
                    perjanjian kerja, yang dapat dipotong langsung dari sisa upah. Atas pelanggaran tersebut, saya
                    bersedia menerima konsekuensi berupa kewajiban membayar sisa nilai masa perjanjian kerja, yang dapat
                    dipotong langsung dari sisa upah
                </li>
                <li>
                    Saya bersedia menerima setiap bentuk sanksi sesuai Peraturan Perusahaan yang berlaku, apabila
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
                <td class="sign-space">Pemohon</td>
                <td class="sign-space">Atasan</td>
                <td class="sign-space">Kadiv. GA / HRD</td>
            </tr>
        </table>
    </div>

</body>

</html>
