<!-- @extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian Karyawan')
@section('title-sub', 'Pages')
@section('pagetitle', 'Detail Penilaian Karyawan')

@section('css')
    <style>
        .glass-card {
            background: rgba(255, 255, 255, .75);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .08);
            border: 1px solid rgba(255, 255, 255, .4);
        }

        .label {
            font-size: 12px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #6c757d;
        }

        .value {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }

        .score-card {
            border-radius: 16px;
            padding: 24px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .score-card::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, .15);
            border-radius: 50%;
            top: -40px;
            right: -40px;
        }

        .score-1 {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
        }

        .score-2 {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .score-3 {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .note-card {
            background: #f9fafb;
            border-radius: 14px;
            padding: 20px;
            border: 1px solid #e5e7eb;
        }
    </style>
@endsection


@section('content')

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="glass-card p-4 mb-4">
            <div class="d-flex align-items-center gap-4">
                <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center"
                    style="width:70px;height:70px;">
                    @if ($attendance['AVATAR'] == null)
                        <i class="bi bi-person-circle fs-3"></i>
                    @else
                        <img src="{{ asset('storage/' . $attendance['AVATAR']) }}" alt="{{ $attendance['NAMA'] }}">
                    @endif
                </div>

                <div>
                    <h4 class="mb-1">{{ $attendance['NAMA'] }}</h4>
                    <span class="text-muted">
                        {{ $attendance['JABATAN'] }} • {{ $attendance['LOKASI'] }}
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="glass-card p-4 mb-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="label">NIK</div>
                    <div class="value">{{ $attendance['NIK'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="label">Absensi</div>
                    <div class="value">{{ $attendance['ABSENSI'] }}</div>
                </div>
            </div>
        </div>

        {{-- SCORE --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="score-card score-1">
                    <div class="label text-white">Penilai 1</div>
                    <h2 class="mt-2 text-white">{{ number_format($attendance['P1']) }}</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="score-card score-2">
                    <div class="label text-white">Penilai 2</div>
                    <h2 class="mt-2 text-white">{{ number_format($attendance['P2']) }}</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="score-card score-3">
                    <div class="label text-white">Penilai 3</div>
                    <h2 class="mt-2 text-white">{{ number_format($attendance['P3']) }}</h2>
                </div>
            </div>
        </div>

        {{-- CATATAN --}}
        <div class="glass-card p-4">
            <h6 class="mb-3">Catatan Penilai</h6>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="note-card">
                        <div class="label mb-2">Penilai 1</div>
                        <p class="mb-0">{{ $attendance['CATATANP1'] ?: '-' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="note-card">
                        <div class="label mb-2">Penilai 2</div>
                        <p class="mb-0">{{ $attendance['CATATANP2'] ?: '-' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="note-card">
                        <div class="label mb-2">Penilai 3</div>
                        <p class="mb-0">{{ $attendance['CATATANP3'] ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    </main>
@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
@endsection -->
