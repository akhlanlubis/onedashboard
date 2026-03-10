<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3.5px 5px;
        }

        th {
            background: #f2f2f2;
            text-align: center;
        }

        .total {
            background: #d9d9d9;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h3 style="text-align:center">
        Penilaian Karyawan PT Farika Riau Perkasa <br>
        Bulan {{ $bulan }}
    </h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>KPI</th>
                <th>Target</th>
                <th>Realisasi</th>
                <th>Formula</th>
                <th>Score</th>
                <th>Bobot</th>
                <th>Total Score</th>
                <th>Verifikator</th>
            </tr>
        </thead>

        <tbody>

            @php
                $groupLokasi = collect($datas)->groupBy('LOKASI');

                $targetLokasi = [];

                foreach ($groupLokasi as $lokasi => $items) {
                    $avg = $items->avg('POINRITASI');
                    $targetLokasi[$lokasi] = ($avg * 1.05) * 1.1;
                }
            @endphp

            @foreach($datas as $data)

                @php
                    $targetRitasi = $targetLokasi[$data->LOKASI];
                    ;
                    $realisasiRitasi = $data->POINRITASI;

                    $scoreRitasi = ($realisasiRitasi / $targetRitasi) * 100;
                    $totalScoreRitasi = $scoreRitasi * 0.9;

                    $targetAbsensi = 25;
                    $realisasiAbsensi = $data->ABSENSI;

                    $scoreAbsensi = ($realisasiAbsensi / $targetAbsensi) * 100;
                    $totalScoreAbsensi = $scoreAbsensi * 0.1;

                    $totalScore = $totalScoreAbsensi + $totalScoreRitasi;

                    if ($totalScore >= 100) {
                        $grade = 'A';
                    } elseif ($totalScore >= 85) {
                        $grade = 'B';
                    } elseif ($totalScore >= 70) {
                        $grade = 'C';
                    } elseif ($totalScore >= 60) {
                        $grade = 'D';
                    } else {
                        $grade = 'E';
                    }
                @endphp

                <tr>
                    <td rowspan="3">{{ $loop->iteration }}</td>
                    <td rowspan="3">{{ $data->NIK }}</td>
                    <td rowspan="3">{{ $data->NAMA }}</td>
                    <td rowspan="3">{{ $data->LOKASI }}</td>
                    <td>% Ritasi</td>
                    <td>{{ number_format($targetLokasi[$data->LOKASI], 2) }}</td>
                    <td>{{ $data->POINRITASI }}</td>
                    <td>Realisasi/Target</td>
                    <td>{{ number_format($scoreRitasi, 2) }}</td>
                    <td>90%</td>
                    <td>{{ number_format($totalScoreRitasi, 2) }}</td>
                    <td>Laporan Ritasi</td>
                </tr>

                <tr>
                    <td>Jumlah Hari Masuk</td>
                    <td>25</td>
                    <td>{{ $data->ABSENSI }}</td>
                    <td>Realisasi/Target</td>
                    <td>{{ number_format($scoreAbsensi, 2) }}</td>
                    <td>10%</td>
                    <td>{{ number_format($totalScoreAbsensi, 2) }}</td>
                    <td>Absensi</td>
                </tr>

                <tr class="total">
                    <td colspan="4"></td>
                    <td>Total</td>
                    <td>100%</td>
                    <td>{{ number_format($totalScore, 2) }}</td>
                    <td>{{ $grade }}</td>
                </tr>

            @endforeach

        </tbody>
    </table>

</body>

</html>