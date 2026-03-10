@extends('dashboard.partials.layouts.master')

@section('title', 'Intelligence Recruitment Dashboard')
@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Base Styling - Light Mode */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fb;
            /* Light grayish blue background */
            color: #1e293b;
            min-height: 100vh;
        }

        /* Aesthetic Glassmorphism Card (Light) */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 30px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
            position: relative;
        }

        /* Gradient Text & Accents */
        .text-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #9333ea 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .bg-gradient-soft {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        /* Profile UI */
        .profile-frame {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto 1.5rem;
            padding: 4px;
            border-radius: 40px;
            background: linear-gradient(135deg, #e0e7ff 0%, #f3e8ff 100%);
            border: 1px solid #e2e8f0;
        }

        .profile-inner {
            width: 100%;
            height: 100%;
            border-radius: 38px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 800;
            color: #4f46e5;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Custom Input Score */
        .input-score-group {
            background: #ffffff;
            border-radius: 18px;
            padding: 12px 18px;
            border: 1px solid #eef2f6;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .input-score-group:focus-within {
            border-color: #6366f1;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.1);
        }

        .score-input {
            background: transparent;
            border: none;
            color: #4338ca;
            font-weight: 800;
            font-size: 1.4rem;
            text-align: right;
            width: 100%;
            outline: none;
        }

        /* Final Decision Tabs */
        .btn-decision {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #64748b;
            border-radius: 20px;
            padding: 14px 20px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
        }

        .btn-check:checked+.btn-decision {
            background: #1e293b;
            color: white;
            border-color: #1e293b;
            box-shadow: 0 10px 25px rgba(30, 41, 59, 0.3);
            transform: scale(1.03);
        }

        /* DISC Bars (Soft Pastel) */
        .disc-bar-container {
            width: 16px;
            background: #f1f5f9;
            border-radius: 20px;
            height: 150px;
            display: flex;
            align-items: flex-end;
        }

        .disc-bar-fill {
            width: 100%;
            border-radius: 20px;
            transition: height 1s ease-out;
        }

        /* Labels */
        .label-header {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            margin-bottom: 8px;
            display: block;
        }

        .glow-button {
            background: #1e293b;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .glow-button:hover {
            background: #0f172a;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
    </style>
@endsection

@section('content')


    <div class="container-fluid py-5 px-lg-5">
        <div class="row mb-5 align-items-center">
            <div class="col-md-6">
                <h6 class="label-header">Recruitment Portal v3.0</h6>
                <h1 class="display-5 fw-800">Candidate <span class="text-gradient">Analysis.</span></h1>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-inline-flex align-items-center bg-white p-2 pe-4 rounded-pill shadow-sm border">
                    <div class="bg-gradient-soft rounded-circle p-2 me-3"
                        style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-user-star-line text-white fs-5"></i>
                    </div>
                    <div class="text-start">
                        <small class="label-header mb-0" style="font-size: 9px;">Assessor</small>
                        <div class="fw-bold small text-uppercase">HR Department</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <div class="glass-card text-center">
                    <div class="profile-frame">
                        <div class="profile-inner">
                            {{ substr($data['data_user']->user_firstname ?? 'A', 0, 1) }}
                        </div>
                    </div>

                    <h2 class="fw-800 mb-1 text-dark">{{ $data['data_user']->user_firstname ?? '-' }}</h2>
                    <p class="text-muted fw-semibold small mb-4">{{ $data['nik'] }}</p>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="p-3 rounded-4 bg-white border border-light shadow-sm">
                                <label class="label-header" style="font-size: 8px;">Applied For</label>
                                <div class="fw-bold small">{{ $data['data_user']->grup_nama ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-4 bg-white border border-light shadow-sm">
                                <label class="label-header" style="font-size: 8px;">Date</label>
                                <div class="fw-bold small">{{ date('d M Y') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-5 bg-gradient-soft text-white shadow-lg">
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold small opacity-75">CBT ANALYTICS</span>
                            <i class="ri-bar-chart-2-line"></i>
                        </div>
                        <div class="row text-start">
                            <div class="col-6 border-end border-white border-opacity-25">
                                <h3 class="fw-800 mb-0">{{ $data['nilai_wpt'] ?? '0' }}</h3>
                                <small class="opacity-75" style="font-size: 10px;">IQ Score</small>
                            </div>
                            <div class="col-6 ps-4">
                                <h3 class="fw-800 mb-0">{{ $data['nilai_hitungan']['nilai_akhir'] ?? 0 }}%</h3>
                                <small class="opacity-75" style="font-size: 10px;">Numerik</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-card">
                    <label class="label-header mb-4 text-center">DISC Behavioral Profile</label>
                    <div class="d-flex justify-content-around align-items-end mb-2">
                        @foreach (['D' => '#ef4444', 'I' => '#f59e0b', 'S' => '#10b981', 'C' => '#3b82f6'] as $label => $color)
                            @php
                                $key = 'JAWABAN' . $label;
                                $val = $data['disc']->$key ?? 0;
                                $h = $val > 0 ? $val * 8 : 5;
                            @endphp
                            <div class="text-center">
                                <div class="disc-bar-container">
                                    <div class="disc-bar-fill"
                                        style="height: {{ $h }}px; background: {{ $color }}; box-shadow: 0 4px 12px {{ $color }}44;">
                                    </div>
                                </div>
                                <span class="fw-800 small mt-3 d-block">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="row g-3 mb-4 text-center">
                    @php
                        $psiko = [
                            ['n' => 'Integrity', 'v' => $data['psikogram']->KEJUJURAN ?? 0, 'c' => 'text-danger'],
                            ['n' => 'Initiative', 'v' => $data['psikogram']->INISIATIF ?? 0, 'c' => 'text-warning'],
                            [
                                'n' => 'Drive',
                                'v' => $data['psikogram']->MOTIVASIBERPRESTASI ?? 0,
                                'c' => 'text-success',
                            ],
                            ['n' => 'Teamwork', 'v' => $data['psikogram']->KERJASAMA ?? 0, 'c' => 'text-primary'],
                        ];
                    @endphp
                    @foreach ($psiko as $p)
                        <div class="col-md-3 col-6">
                            <div class="glass-card p-3 mb-0 border-0 shadow-sm">
                                <div class="h3 fw-800 mb-0 {{ $p['c'] }}">{{ round($p['v'], 1) }}</div>
                                <div class="label-header mb-0" style="font-size: 8px;">{{ $p['n'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="glass-card shadow-lg border-0">
                    <div class="d-flex align-items-center mb-5">
                        <div class="bg-primary rounded-pill me-3" style="width: 6px; height: 30px;"></div>
                        <h4 class="fw-800 mb-0">Interview Scoreboard</h4>
                    </div>

                    <form action="#" method="POST">
                        @csrf
                        <div class="row g-4 mb-5">
                            @php
                                $fields = [
                                    'val_penampilan' => 'Appearance',
                                    'val_penguasaan' => 'Work Knowledge',
                                    'val_motivasi' => 'Motivation',
                                    'val_ambisi' => 'Ambition',
                                    'val_kreatif' => 'Creativity',
                                    'val_komunikasi' => 'Communication',
                                    'val_berfikir' => 'Logical Concept',
                                    'val_kepemimpinan' => 'Leadership',
                                    'val_teknis' => 'Technical Test',
                                ];
                            @endphp
                            @foreach ($fields as $id => $name)
                                <div class="col-md-4">
                                    <div class="input-score-group">
                                        <label class="label-header">{{ $name }}</label>
                                        <input type="number" name="{{ $id }}" class="score-input"
                                            value="0">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="label-header">Manner & Behavior</label>
                                <textarea name="tambahManner" rows="3" class="form-control rounded-4 border-light bg-light p-3"
                                    placeholder="Notes on attitude..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="label-header">Work Ethics</label>
                                <textarea name="tambahEtika" rows="3" class="form-control rounded-4 border-light bg-light p-3"
                                    placeholder="Notes on ethics..."></textarea>
                            </div>
                        </div>

                        <div class="p-4 rounded-5 bg-light border border-white mb-5">
                            <label class="label-header text-center d-block mb-4">Final Recommendation</label>
                            <div class="d-flex flex-wrap justify-content-center gap-3">
                                @foreach (['DAPAT DITERIMA', 'DIREKOMENDASIKAN', 'TIDAK DAPAT DITERIMA'] as $opsi)
                                    <div class="flex-grow-1">
                                        <input type="radio" class="btn-check" name="kesimpulan"
                                            id="opt{{ $loop->index }}" value="{{ $opsi }}">
                                        <label class="btn btn-decision w-100"
                                            for="opt{{ $loop->index }}">{{ $opsi }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row align-items-center pt-4 border-top">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <label class="label-header mb-3">Applicant's E-Signature</label>
                                <div class="bg-white border rounded-4 p-3 d-inline-block shadow-sm">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d4/Signature-James-H-Quello.png"
                                        style="height: 60px; opacity: 0.8; filter: grayscale(1);">
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button type="submit" class="btn glow-button w-100 py-3 shadow-lg">
                                    FINALIZE ASSESSMENT <i class="ri-check-double-line ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
