@extends('dashboard.partials.layouts.master')

@section('title', 'Detail WLA Task')
@section('pagetitle', 'Detail WLA Task')

@section('css')
    <style>
        .detail-card {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }

        .info-item {
            padding: 18px 15px;
            border-radius: 14px;
            background: #fafafa;
            border: 1px solid #eee;
            display: flex;
            gap: 14px;
            align-items: center;
            margin-bottom: 10px;
            transition: .2s;
        }

        .info-item:hover {
            transform: translateY(-2px);
            background: #fff;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.05);
        }

        .info-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f0f4ff;
            font-size: 18px;
            color: #4b61ff;
        }

        .tag-value {
            font-weight: 600;
            color: #222;
        }

        .badge-custom {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white !important;
            padding: 6px 12px;
            border-radius: 8px;
        }
    </style>
@endsection

@section('content')
    <div class="container py-4">

        <div class="mb-4">
            <h3 class="fw-bold display-6">📌 {{ $wla_task_template->uraian_tugas }}</h3>
            <p class="text-muted mb-0">Detail lengkap task dalam sistem WLA</p>
        </div>

        <div class="detail-card">

            <div class="d-flex flex-wrap gap-2 mb-4">
                @if ($wla_task_template->jenis == 'H')
                    <span class="badge-custom">Harian</span>
                @elseif ($wla_task_template->jenis == 'M')
                    <span class="badge bg-info text-white">Mingguan</span>
                @elseif ($wla_task_template->jenis == 'B')
                    <span class="badge bg-warning text-dark">Bulanan</span>
                @endif
            </div>

            @php
                function displayValue($val)
                {
                    if (!$val) {
                        return '-';
                    }
                    // Jika cuma angka → tambahkan "menit" biar informatif
                    return is_numeric($val) ? $val . ' menit' : ucwords($val);
                }
            @endphp

            <div class="row">
                <div class="col-md-6">

                    <div class="info-item">
                        <div class="info-icon">👤</div>
                        <div>
                            <small class="text-muted d-block">PIC</small>
                            <div class="tag-value">{{ $wla_task_template->picUser->name ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🎯</div>
                        <div>
                            <small class="text-muted d-block">Target</small>
                            <div class="tag-value">{{ displayValue($wla_task_template->target) ?: '-' }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📊</div>
                        <div>
                            <small class="text-muted d-block">KPI</small>
                            <div class="tag-value">{{ displayValue($wla_task_template->kpi) ?: '-' }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🏁</div>
                        <div>
                            <small class="text-muted d-block">Benchmark</small>
                            <div class="tag-value">{{ displayValue($wla_task_template->benchmark) ?: '-' }}</div>
                        </div>
                    </div>

                </div>
                <div class="col-md-6">

                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div>
                            <small class="text-muted d-block">Durasi</small>
                            <div class="tag-value">
                                {{ $wla_task_template->durasi_waktu }} {{ $wla_task_template->satuan_durasi }}
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🔁</div>
                        <div>
                            <small class="text-muted d-block">Frekuensi</small>
                            <div class="tag-value">{{ $wla_task_template->frekuensi ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🏢</div>
                        <div>
                            <small class="text-muted d-block">Departemen</small>
                            <div class="tag-value">{{ $wla_task_template->departemen }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🏢</div>
                        <div>
                            <small class="text-muted d-block">Punishment</small>
                            <div class="tag-value">{{ $wla_task_template->punishment_nominal ?? '-' }}</div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mt-4 p-4 rounded" style="background:#f8faff; border:1px dashed #dbe1ff;">
                <h6 class="fw-bold mb-2">📝 Ketentuan & Deskripsi</h6>
                <p class="mb-0">{{ $wla_task_template->ketentuan }}</p>
            </div>
        </div>

    </div>
    </main>
@endsection
