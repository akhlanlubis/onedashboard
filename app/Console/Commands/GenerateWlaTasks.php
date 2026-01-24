<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\WlaTask;
use App\Models\WlaTaskTemplate;
use Illuminate\Console\Command;

class GenerateWlaTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'wla:generate';
    protected $signature = 'wla:generate {user_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate WLA Tasks berdasarkan template (H/M/B)';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     $today = Carbon::today();
    //     $dayName = strtolower($today->locale('id')->dayName); // senin, sabtu
    //     $dayNumber = $today->day; // 1–31

    //     $templates = WlaTaskTemplate::where('aktif', true)->get();

    //     foreach ($templates as $tpl) {

    //         // =========================
    //         // HARIAN
    //         // =========================
    //         if ($tpl->jenis === 'H' || $tpl->jenis === 'M' || $tpl->jenis === 'B' || $tpl->jenis === 'T') {
    //             $this->createTask($tpl, $today);
    //         }

    //         // =========================
    //         // MINGGUAN
    //         // =========================
    //         if ($tpl->jenis === 'M' && $tpl->hari) {
    //             if (strtolower($tpl->hari) === $dayName) {
    //                 $this->createTask($tpl, $today);
    //             }
    //         }

    //         // =========================
    //         // BULANAN
    //         // =========================
    //         if ($tpl->jenis === 'B' && $tpl->tanggal) {
    //             if ((int)$tpl->tanggal === $dayNumber) {
    //                 $this->createTask($tpl, $today);
    //             }
    //         }

    //         // =========================
    //         // TENTATIVE
    //         // =========================
    //         // T = manual only, skip scheduler
    //     }

    //     $this->info('WLA Tasks generated successfully.');
    // }

    public function handle()
    {
        $today = Carbon::today();
        $dayName = strtolower($today->locale('id')->dayName);
        $dayNumber = $today->day;

        $userId = $this->argument('user_id'); // ambil user yang absen

        // Ambil template hanya untuk user itu jika ada user_id
        $query = WlaTaskTemplate::where('aktif', true);

        if ($userId) {
            $query->where('pic_user_id', $userId);
        }

        $templates = $query->get();

        foreach ($templates as $tpl) {

            // HARIAN
            if (in_array($tpl->jenis, ['H', 'M', 'B', 'T'])) {
                $this->createTask($tpl, $today);
            }

            // // MINGGUAN
            // if ($tpl->jenis === 'M' && $tpl->hari && strtolower($tpl->hari) === $dayName) {
            //     $this->createTask($tpl, $today);
            // }

            // // BULANAN
            // if ($tpl->jenis === 'B' && $tpl->tanggal && (int)$tpl->tanggal === $dayNumber) {
            //     $this->createTask($tpl, $today);
            // }
        }

        $this->info('WLA Tasks generated successfully.');
    }


    private function createTask($tpl, $tanggal)
    {
        // Jangan dobel task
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
}
