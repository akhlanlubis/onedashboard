<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class PenilaianDtktExportExcel implements FromCollection, ShouldAutoSize, WithHeadings, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */

    protected $datas;

    public function __construct($datas)
    {
        $this->datas = $datas;
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama Supir',
            'Lokasi',
            'KPI',
            'Target',
            'Realisasi',
            'Formula',
            'Score',
            'Bobot',
            'Total Score',
            'Verifikator'
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle('A1:L1')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center'
                    ]
                ]);

                $sheet->getStyle("A1:L$highestRow")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin'
                        ]
                    ]
                ]);

                $row = 2;

                while ($row <= $highestRow) {

                    $sheet->mergeCells("A$row:A" . ($row + 2));
                    $sheet->mergeCells("B$row:B" . ($row + 2));
                    $sheet->mergeCells("C$row:C" . ($row + 2));
                    $sheet->mergeCells("D$row:D" . ($row + 2));

                    $row += 3;
                }

                $sheet->getStyle("A2:D$highestRow")->applyFromArray([
                    'alignment' => [
                        'vertical' => 'center'
                    ]
                ]);

                $row = 4; // baris TOTAL pertama (header = row 1, data mulai row 2)
    
                while ($row <= $highestRow) {

                    $sheet->getStyle("E$row:L$row")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'D9D9D9' // abu-abu
                            ]
                        ],
                        'font' => [
                            'bold' => true
                        ]
                    ]);

                    $row += 3;
                }

                return [
                    AfterSheet::class => function (AfterSheet $event) {

                        $sheet = $event->sheet->getDelegate();
                        $highestRow = $sheet->getHighestRow();

                        // AUTO WIDTH
                        foreach (range('A', 'L') as $column) {
                            $sheet->getColumnDimension($column)->setAutoSize(true);
                        }

                    }
                ];
            }
        ];
    }

    public function collection()
    {
        $rows = [];

        $groupLokasi = collect($this->datas)->groupBy('LOKASI');

        $targetLokasi = [];

        foreach ($groupLokasi as $lokasi => $items) {
            $avg = $items->avg('POINRITASI');
            $targetLokasi[$lokasi] = ($avg * 1.05) * 1.1;
        }

        $no = 1;

        foreach ($this->datas as $data) {
            $targetRitasi = $targetLokasi[$data->LOKASI];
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

            $rows[] = [
                'No' => $no,
                'NIK' => $data->NIK,
                'Nama' => $data->NAMA,
                'Lokasi' => $data->LOKASI,
                'KPI' => '% Ritasi',
                'Target' => round($targetRitasi, 2),
                'Realisasi' => $realisasiRitasi,
                'Formula' => 'Realisasi/Target',
                'Score' => round($scoreRitasi, 2),
                'Bobot' => '90%',
                'Total Score' => round($totalScoreRitasi, 2),
                'Verifikator' => 'Laporan Ritasi'
            ];

            $rows[] = [
                'No' => '',
                'NIK' => '',
                'Nama' => '',
                'Lokasi' => '',
                'KPI' => 'Jumlah Hari Masuk',
                'Target' => $targetAbsensi,
                'Realisasi' => $realisasiAbsensi,
                'Formula' => 'Realisasi/Target',
                'Score' => round($scoreAbsensi, 2),
                'Bobot' => '10%',
                'Total Score' => round($totalScoreAbsensi, 2),
                'Verifikator' => 'Absensi'
            ];

            $rows[] = [
                'No' => '',
                'NIK' => '',
                'Nama' => '',
                'Lokasi' => '',
                'KPI' => 'TOTAL',
                'Target' => '',
                'Realisasi' => '',
                'Formula' => '',
                'Score' => '',
                'Bobot' => '100%',
                'Total Score' => round($totalScore, 2),
                'Verifikator' => $grade
            ];

            $no++;
        }

        return new Collection($rows);
    }
}
