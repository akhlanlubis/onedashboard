<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;

class WlaTask extends Model
{
    protected $guarded = ['id'];

    public function wlaFile(): BelongsTo
    {
        return $this->belongsTo(WlaFile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_user_id', 'id');
    }

    public function picUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(WlaTaskSubmission::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(WlaTaskAssessment::class);
    }

    public function wlaTaskTemplate(): BelongsTo
    {
        return $this->belongsTo(WlaTaskTemplate::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function wlaTaskTime(): HasOne
    {
        return $this->hasOne(WlaTaskTime::class);
    }

    // ==========================
    // PARSE WLA TIME
    // ==========================
    // protected function parseWlaTime(string $value, ?Carbon $baseTime = null): Carbon
    // {
    //     if (is_null($value) || trim($value) === '') {
    //         return $baseTime;
    //     }

    //     $baseTime = $baseTime ?? Carbon::now();
    //     $value = trim($value);

    //     // ====== FORMAT: "H + 1 jam 13.00" / "H+1 jam 13.00" ======
    //     if (preg_match('/H\s*\+\s*(\d+)\s*jam\s*(\d{2})\.(\d{2})/i', $value, $match)) {
    //         return $baseTime->copy()
    //             ->addHours((int) $match[1])
    //             ->setTime((int) $match[2], (int) $match[3]);
    //     }

    //     // ====== FORMAT: "40 menit" ======
    //     if (preg_match('/(\d+)\s*menit/i', $value, $match)) {
    //         return $baseTime->copy()->addMinutes((int) $match[1]);
    //     }

    //     // ====== FORMAT: "Tanggal 10" ======
    //     if (preg_match('/Tanggal\s*(\d+)/i', $value, $match)) {
    //         return $baseTime->copy()->day((int) $match[1]);
    //     }

    //     // ====== FORMAT: "Setiap hari, 08.10 WIB" ======
    //     if (preg_match('/(\d{2})\.(\d{2})/', $value, $match)) {
    //         return $baseTime->copy()->setTime((int) $match[1], (int) $match[2]);
    //     }

    //     // ====== FORMAT: "Sabtu, 08.30 WIB" ======
    //     if (preg_match('/(Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu).*?(\d{2})\.(\d{2})/i', $value, $match)) {
    //         return $baseTime->copy()->setTime((int) $match[2], (int) $match[3]);
    //     }

    //     // ====== FORMAT: "Senin" / "Selasa" / etc ======
    //     if (preg_match('/^(Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu)$/i', $value, $match)) {
    //         $hariMap = [
    //             'Senin' => 1,
    //             'Selasa' => 2,
    //             'Rabu' => 3,
    //             'Kamis' => 4,
    //             'Jumat' => 5,
    //             'Sabtu' => 6,
    //             'Minggu' => 0,
    //         ];

    //         $targetDay = $hariMap[ucfirst(strtolower($match[1]))];
    //         $new = $baseTime->copy()->next($targetDay);

    //         // Kalau hari ini sama, jangan ke next
    //         if ($new->dayOfWeek === $baseTime->dayOfWeek) {
    //             return $baseTime->copy();
    //         }

    //         return $new;
    //     }

    //     // ====== FORMAT: "Jam 8:45" / "Jam 09:00" ======
    //     if (preg_match('/jam\s*(\d{1,2})[:.](\d{2})/i', $value, $match)) {
    //         return $baseTime->copy()->setTime(
    //             (int) $match[1],
    //             (int) $match[2]
    //         );
    //     }

    //     // ====== FORMAT: "50 Menit/hari" / "60 menit / hari" ======
    //     if (preg_match('/(\d+)\s*menit\s*(\/|per)?\s*hari/i', $value, $match)) {
    //         return $baseTime->copy()->addMinutes((int) $match[1]);
    //     }

    //     // ====== fallback: biarkan Carbon meng-handle ======
    //     try {
    //         return Carbon::parse($value);
    //     } catch (\Exception $e) {
    //         return $baseTime;
    //     }
    // }

    protected function parseWlaTime(?string $value, ?Carbon $baseTime = null): Carbon
    {
        $baseTime = $baseTime ?? Carbon::now();

        if (empty($value)) {
            return $baseTime;
        }

        $value = trim($value);

        if (preg_match('/H\s*\+\s*(\d+)\s*jam\s*(\d{2})\.(\d{2})/i', $value, $match)) {
            return $baseTime->copy()
                ->addHours((int) $match[1])
                ->setTime((int) $match[2], (int) $match[3]);
        }

        if (preg_match('/(\d+)\s*menit/i', $value, $match)) {
            return $baseTime->copy()->addMinutes((int) $match[1]);
        }

        if (preg_match('/Tanggal\s*(\d+)/i', $value, $match)) {
            return $baseTime->copy()->day((int) $match[1]);
        }

        if (preg_match('/(\d{2})\.(\d{2})/', $value, $match)) {
            return $baseTime->copy()->setTime((int) $match[1], (int) $match[2]);
        }

        if (preg_match('/(Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu).*?(\d{2})\.(\d{2})/i', $value, $match)) {
            return $baseTime->copy()->setTime((int) $match[2], (int) $match[3]);
        }

        if (preg_match('/^(Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu)$/i', $value, $match)) {
            $hariMap = [
                'Senin' => 1,
                'Selasa' => 2,
                'Rabu' => 3,
                'Kamis' => 4,
                'Jumat' => 5,
                'Sabtu' => 6,
                'Minggu' => 0,
            ];

            return $baseTime->copy()->next($hariMap[ucfirst(strtolower($match[1]))]);
        }

        if (preg_match('/jam\s*(\d{1,2})[:.](\d{2})/i', $value, $match)) {
            return $baseTime->copy()->setTime((int) $match[1], (int) $match[2]);
        }

        if (preg_match('/(\d+)\s*menit\s*(\/|per)?\s*hari/i', $value, $match)) {
            return $baseTime->copy()->addMinutes((int) $match[1]);
        }

        try {
            return Carbon::parse($value);
        } catch (\Exception) {
            return $baseTime;
        }
    }

    // ==========================
    // TENTUKAN GRADE
    // ==========================

    public function calculateGrade(?Carbon $submittedAt = null): string
    {
        $submittedAt = $submittedAt ?? Carbon::now();

        $source = $this->wlaTaskTemplate ?? $this;
        $baseTime = $this->getTaskStartTime(); // 🔥 penting

        $target = $source->target
            ? $this->parseWlaTime($source->target, $baseTime)
            : $baseTime;

        $kpi = $source->kpi
            ? $this->parseWlaTime($source->kpi, $baseTime)
            : $target;

        $benchmark = $source->benchmark
            ? $this->parseWlaTime($source->benchmark, $baseTime)
            : $kpi;

        if ($submittedAt->lte($target)) {
            return 'A';
        }
        if ($submittedAt->lte($kpi)) {
            return 'B';
        }
        if ($submittedAt->lte($benchmark)) {
            return 'C';
        }

        return 'D';
    }

    // ==========================
    // RENTANG NILAI
    // ==========================
    protected function scoreRanges(): array
    {
        return [
            'A' => [90, 100],
            'B' => [80, 89],
            'C' => [70, 79],
            'D' => [60, 69],
        ];
    }

    // ==========================
    // NILAI ADIL (LINEAR)
    // ==========================

    public function calculateFairScore(?Carbon $submittedAt = null): int
    {
        $submittedAt = $submittedAt ?? Carbon::now();

        $grade = $this->calculateGrade($submittedAt);
        [$min, $max] = $this->scoreRanges()[$grade];

        $source = $this->wlaTaskTemplate ?? $this;
        $baseTime = $this->getTaskStartTime();

        $target = $this->parseWlaTime($source->target, $baseTime);
        $kpi = $this->parseWlaTime($source->kpi, $baseTime);
        $benchmark = $this->parseWlaTime($source->benchmark, $baseTime);

        [$rangeStart, $rangeEnd] = match ($grade) {
            'A' => [$baseTime, $target],
            'B' => [$target, $kpi],
            'C' => [$kpi, $benchmark],
            'D' => [$benchmark, $benchmark->copy()->addMinutes(1)],
        };

        if ($rangeStart->equalTo($rangeEnd)) {
            return $max;
        }

        $progress = $submittedAt->diffInSeconds($rangeStart)
            / max(1, $rangeEnd->diffInSeconds($rangeStart));

        $progress = min(max($progress, 0), 1);

        $score = $max - (($max - $min) * $progress);

        return (int) round($score);
    }

    // ==========================
    // KONVERSI SCORE → GRADE
    // ==========================
    public function convertScoreToGrade(int $score): string
    {
        foreach ($this->scoreRanges() as $grade => [$min, $max]) {
            if ($score >= $min && $score <= $max) {
                return $grade;
            }
        }

        // Fallback safety
        if ($score >= 90) {
            return 'A';
        }

        if ($score >= 80) {
            return 'B';
        }

        if ($score >= 70) {
            return 'C';
        }

        return 'D';
    }

    protected function getTaskStartTime(): Carbon
    {
        return $this->wlaTaskTime
            ? Carbon::parse($this->wlaTaskTime->start_time)
            : Carbon::parse($this->created_at);
    }

    // Booted
    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->pic_user_id = Auth::id();
            }
        });
    }
}
