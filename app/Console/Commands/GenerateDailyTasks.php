<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\WlaTask;
use App\Models\WlaTaskTemplate;
use Illuminate\Console\Command;

class GenerateDailyTasks extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'wla:generate-daily {date?}';

    /**
     * The console command description.
     */
    protected $description = 'Generate daily WLA tasks for all users from active templates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Ambil tanggal (boleh manual, default hari ini)
        $tanggal = $this->argument('date')
            ? Carbon::parse($this->argument('date'))
            : Carbon::today();

        // Ambil SEMUA template aktif
        $templates = WlaTaskTemplate::where('aktif', true)->get();

        // foreach ($templates as $tpl) {

        //     // HARIAN / MINGGUAN / BULANAN / TAHUNAN
        //     if (in_array($tpl->jenis, ['H', 'M', 'B', 'T'])) {
        //         $this->createTask($tpl, $tanggal);
        //     }
        // }

        foreach ($templates as $tpl) {
            switch ($tpl->jenis) {
                case 'H':
                    $this->createTask($tpl, $tanggal);
                    break;

                case 'M':
                    $this->createTask($tpl, $tanggal);
                    // $this->createWeeklyTask($tpl, $tanggal);
                    break;

                case 'B':
                    $this->createTask($tpl, $tanggal);
                    break;

                case 'T':
                    $this->createTask($tpl, $tanggal);
                    break;
            }
        }


        $this->info("WLA Tasks berhasil digenerate untuk tanggal {$tanggal->toDateString()}");
    }

    private function createTask($tpl, $tanggal)
    {
        if (!$tpl->pic_user_id) {
            $this->warn("Template {$tpl->id} tidak punya PIC, dilewati.");
            return;
        }
        
        WlaTask::firstOrCreate(
            [
                'pic_user_id' => $tpl->pic_user_id,
                'wla_task_template_id' => $tpl->id,
                'tanggal' => $tanggal->toDateString(),
            ],
            [
                'position_id' => $tpl->jabatan_id,
                'aktivitas' => $tpl->uraian_tugas,
                'status' => 'todo',
                'punishment_nominal' => $tpl->punishment_nominal,
                'reward_nominal' => $tpl->reward_nominal,
            ]
        );
    }

    private function createWeeklyTask($tpl, $tanggal)
    {
        $startOfWeek = $tanggal->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek   = $tanggal->copy()->endOfWeek(Carbon::SUNDAY);

        // Ambil SEMUA task minggu ini untuk template + user tsb
        $weeklyTasks = WlaTask::where('pic_user_id', $tpl->pic_user_id)
            ->where('wla_task_template_id', $tpl->id)
            ->whereBetween('tanggal', [
                $startOfWeek->toDateString(),
                $endOfWeek->toDateString(),
            ])
            ->get();

        // Kalau ada SATU AJA yang sudah dikerjakan → STOP generate
        $sudahDikerjakan = $weeklyTasks->contains(function ($task) {
            return !is_null($task->durasi);
        });

        if ($sudahDikerjakan) {
            return;
        }

        // Kalau belum ada yg dikerjakan (atau belum ada task sama sekali)
        WlaTask::create([
            'pic_user_id' => $tpl->pic_user_id,
            'wla_task_template_id' => $tpl->id,
            'tanggal' => $tanggal->toDateString(),
            'position_id' => $tpl->jabatan_id,
            'aktivitas' => $tpl->uraian_tugas,
            'status' => 'todo',
            'punishment_nominal' => $tpl->punishment_nominal,
            'reward_nominal' => $tpl->reward_nominal,
        ]);
    }
}
