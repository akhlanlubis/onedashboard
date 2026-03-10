<?php

namespace App\Exports;

use App\Models\User;
use App\Models\WlaTask;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class SelectedWlaTasksExport implements
    FromArray,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    protected $users;
    protected $startDate;
    protected $endDate;

    public function __construct($users, $startDate, $endDate)
    {
        $this->users = $users;
        $this->startDate = Carbon::parse($startDate)->startOfDay();
        $this->endDate   = Carbon::parse($endDate)->endOfDay();
    }

    // Data untuk Exel
    public function array(): array
    {
        $data = [];
        $period = CarbonPeriod::create(
            $this->startDate->copy()->startOfDay(),
            '1 day',
            $this->endDate->copy()->startOfDay()
        );

        $dates = [];
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        $daysInRange = count($dates);

        foreach ($this->users as $userId) {
            $no = 1;
            $users = User::whereIn('id', $this->users)->get()->keyBy('id');
            $user = $users[$userId];

            $tasks = WlaTask::with(['wlaTaskTemplate', 'wlaTaskTime'])
                ->where('pic_user_id', $userId)
                ->whereBetween('tanggal', [$this->startDate, $this->endDate])
                ->get();

            $groupedTasks = $tasks->groupBy(function ($task) {
                return $task->wla_task_template_id
                    ? 'template_' . $task->wla_task_template_id
                    : 'task_' . $task->id;
            });

            foreach ($groupedTasks as $taskList) {
                $firstTask = $taskList->first();
                $row = [
                    $no++,
                    $user->name,
                    $user->nik,
                    $firstTask->wla_task_template_id
                        ? ($firstTask->wlaTaskTemplate?->uraian_tugas ?? '-')
                        : ($firstTask->aktivitas ?? '-')
                ];

                // Loop per tanggal di rentang
                foreach ($dates as $currentDate) {
                    $taskToday = $taskList->firstWhere('tanggal', $currentDate);
                    $value = 0;
                    if ($taskToday) {
                        if ($taskToday->durasi) {
                            $value = $taskToday->durasi;
                        } elseif ($taskToday->wlaTaskTime?->start_time && $taskToday->wlaTaskTime?->end_time) {
                            $value = Carbon::parse($taskToday->wlaTaskTime->start_time)
                                ->diffInMinutes(Carbon::parse($taskToday->wlaTaskTime->end_time), false);
                        }
                    }
                    $valueParseToInt = (int)$value;
                    $row[] = number_format($valueParseToInt, 2);
                }

                $row[] = ''; // Kolom TOTAL nanti di Excel
                $data[] = $row;
            }

            // Baris JUMLAH per user
            $totalRow = ['', $user->name, '', 'JUMLAH'];
            foreach ($dates as $d) {
                $totalRow[] = '';
            }
            $totalRow[] = '';
            $data[] = $totalRow;
        }

        return $data;
    }

    // Header Exel
    public function headings(): array
    {
        $headings = ['No', 'Nama', 'NIK', 'Uraian Tugas'];
        $period = CarbonPeriod::create(
            $this->startDate->copy()->startOfDay(),
            '1 day',
            $this->endDate->copy()->startOfDay()
        );
        foreach ($period as $date) {
            $headings[] = $date->format('m-d');
        }
        $headings[] = 'TOTAL';
        return $headings;
    }

    // Style Header (Bold)
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // baris header
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    // Border + Freeze Header
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestCol = $sheet->getHighestColumn();

                $daysInRange = count(
                    CarbonPeriod::create(
                        $this->startDate->copy()->startOfDay(),
                        '1 day',
                        $this->endDate->copy()->startOfDay()
                    )
                );
                $firstDayCol = 5;
                $lastDayCol  = $firstDayCol + $daysInRange - 1;
                $totalColIndex = $lastDayCol + 1;

                $startLetter = Coordinate::stringFromColumnIndex($firstDayCol);
                $endLetter   = Coordinate::stringFromColumnIndex($lastDayCol);
                $totalColLetter = Coordinate::stringFromColumnIndex($totalColIndex);

                // Style Header
                $sheet->getStyle("A1:{$highestCol}1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D9D9D9']
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical'   => 'center',
                    ],
                ]);

                // Border
                $sheet->getStyle("A1:{$highestCol}{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->freezePane('A2');

                // Total Per Baris
                for ($row = 2; $row <= $highestRow; $row++) {
                    $uraian = $sheet->getCell("D{$row}")->getValue();
                    if ($uraian !== 'JUMLAH') {
                        $sheet->setCellValue(
                            "{$totalColLetter}{$row}",
                            "=SUM({$startLetter}{$row}:{$endLetter}{$row})"
                        );
                    }
                }

                // Baris JUMLAH per user
                for ($row = 2; $row <= $highestRow; $row++) {
                    $uraian = $sheet->getCell("D{$row}")->getValue();
                    if ($uraian === 'JUMLAH') {
                        $r = $row - 1;
                        while ($r >= 2 && $sheet->getCell("D{$r}")->getValue() !== 'JUMLAH') {
                            $r--;
                        }
                        $dataStart = $r + 1;
                        $dataEnd   = $row - 1;

                        for ($col = $firstDayCol; $col <= $lastDayCol; $col++) {
                            $letter = Coordinate::stringFromColumnIndex($col);
                            $sheet->setCellValue(
                                "{$letter}{$row}",
                                "=SUM({$letter}{$dataStart}:{$letter}{$dataEnd})"
                            );
                        }

                        // GRAND TOTAL
                        $sheet->setCellValue(
                            "{$totalColLetter}{$row}",
                            "=SUM({$totalColLetter}{$dataStart}:{$totalColLetter}{$dataEnd})"
                        );

                        // Style baris JUMLAH
                        $sheet->getStyle("A{$row}:{$highestCol}{$row}")
                            ->applyFromArray([
                                'font' => ['bold' => true],
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => 'D9D9D9']
                                ],
                            ]);
                    }
                }
            },
        ];
    }
}
