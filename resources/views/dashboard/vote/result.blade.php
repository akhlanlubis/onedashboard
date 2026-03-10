@extends('dashboard.partials.layouts.master')

@section('title', 'Leaderboard ' . $category->name)
@section('title-sub', 'Results')
@section('pagetitle', 'Leaderboard')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --gold: #fbbf24;
            --silver: #94a3b8;
            --bronze: #cd7f32;
            --emerald: #10b981;
            --deep-slate: #0f172a;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* ===== PODIUM SECTION ===== */
        .podium-container {
            padding: 4rem 0 2rem 0;
            background: linear-gradient(180deg, var(--emerald) 0%, #10b981 100%);
            border-radius: 0 0 60px 60px;
            margin-bottom: 4rem;
            position: relative;
        }

        .back-pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 100px;
            color: #fff;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .back-pill:hover {
            background: #fff;
            color: var(--deep-slate);
        }

        /* ===== CANDIDATE CARDS ===== */
        .rank-card {
            background: white;
            border-radius: 30px;
            border: 1px solid #f1f5f9;
            padding: 1.5rem;
            transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            position: relative;
        }

        .rank-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.05);
        }

        .photo-wrapper {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto 1.5rem auto;
        }

        .rank-photo {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f8fafc;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .medal-badge {
            position: absolute;
            bottom: 0;
            right: 5px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            border: 4px solid white;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .bg-gold {
            background: linear-gradient(135deg, #fbbf24, #d97706);
            color: white;
        }

        .bg-silver {
            background: linear-gradient(135deg, #cbd5e1, #64748b);
            color: white;
        }

        .bg-bronze {
            background: linear-gradient(135deg, #ed8936, #9c4221);
            color: white;
        }

        .bg-normal {
            background: #f1f5f9;
            color: #64748b;
        }

        .vote-count-pill {
            display: inline-block;
            padding: 6px 20px;
            background: #f0fdf4;
            color: #166534;
            border-radius: 100px;
            font-weight: 800;
            font-size: 0.9rem;
            border: 1px solid #dcfce7;
        }

        /* ===== WINNER MODAL PREMIUM ===== */
        .modal-winner-content {
            border-radius: 50px;
            border: none;
            background: #fff;
            overflow: hidden;
        }

        .winner-gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 3rem 2rem;
            color: white;
            text-align: center;
        }

        .winner-avatar-lg {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 8px solid rgba(255, 255, 255, 0.2);
            object-fit: contain;
            margin-bottom: 1.5rem;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .floating-anim {
            animation: float 3s ease-in-out infinite;
        }
    </style>
@endsection

@section('content')
    <div class="podium-container">
        <div class="container text-center">
            <a href="{{ route('vote.report', ['tab' => 'profile']) }}" class="back-pill mb-4">
                <i class="bi bi-arrow-left me-2"></i> Gallery Kategori
            </a>
            <h1 class="display-5 fw-800 text-white mb-2" style="font-family: 'Syne';">{{ $category->name }}</h1>
            <p class="text-white-50 fs-6">Klasemen hasil voting suara karyawan terpilih</p>
        </div>
    </div>

    <div class="container px-4" style="margin-top: -2rem;">
        <div class="row g-4 justify-content-center">
            @forelse ($users as $index => $user)
                @php
                    $rank = $index + 1;
                    $nik = $user->nik;
                    $localPath = public_path("assets/images/voting/{$nik}.jpg");
                    $foto = file_exists($localPath)
                        ? asset("assets/images/voting/{$nik}.jpg")
                        : ($user->employee && $user->employee->foto
                            ? asset('storage/' . $user->employee->foto)
                            : asset('assets/images/avatar.jpg'));

                    $medalClass =
                        $rank == 1 ? 'bg-gold' : ($rank == 2 ? 'bg-silver' : ($rank == 3 ? 'bg-bronze' : 'bg-normal'));
                    $medalIcon = $rank == 1 ? '🥇' : ($rank == 2 ? '🥈' : ($rank == 3 ? '🥉' : $rank));
                @endphp

                <div class="col-xxl-3 col-xl-4 col-md-6 mb-4">
                    <div class="rank-card text-center">
                        <div class="photo-wrapper {{ $rank == 1 ? 'floating-anim' : '' }}">
                            <img src="{{ $foto }}" class="rank-photo" alt="{{ $user->name }}">
                            <div class="medal-badge {{ $medalClass }}">
                                {!! is_numeric($medalIcon) ? '<span class="fw-bold small">#' . $medalIcon . '</span>' : $medalIcon !!}
                            </div>
                        </div>

                        <h4 class="fw-800 text-dark mb-1" style="font-family: 'Syne'; letter-spacing: -0.5px;">
                            {{ $user->name ?? '-' }}
                        </h4>
                        <p class="text-muted small mb-3 text-uppercase fw-bold" style="letter-spacing: 1px;">
                            {{ $user->employee->JABATAN ?? '-' }}
                        </p>

                        <div class="mb-4">
                            <div class="vote-count-pill shadow-sm">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ $user->total_vote }} Suara
                            </div>
                        </div>

                        <div class="pt-3 border-top">
                            <small class="text-muted fw-semibold">
                                <i class="bi bi-building me-1"></i> {{ $user->employee->BAGIAN ?? '-' }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="analytics-card p-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <h4 class="mt-3 text-muted">Belum ada data voting</h4>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="winnerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-winner-content shadow-2xl">
                <div class="winner-gradient-bg">
                    <div class="mb-2 fs-1">🏆</div>
                    <h2 class="fw-800 mb-4 text-white" style="font-family: 'Syne';">The Grand Winner</h2>

                    @if ($topWinner)
                        @php
                            $winNik = $topWinner->nik;
                            $winLocal = public_path("assets/images/voting/{$winNik}.jpg");
                            $winFoto = file_exists($winLocal)
                                ? asset("assets/images/voting/{$winNik}.jpg")
                                : ($topWinner->employee->foto
                                    ? asset('storage/' . $topWinner->employee->foto)
                                    : asset('assets/images/avatar.jpg'));
                        @endphp

                        <img src="{{ $winFoto }}" class="winner-avatar-lg shadow-lg floating-anim">
                        <h3 class="text-white fw-bold mb-0">{{ $topWinner->name }}</h3>
                        <p class="text-white-50 mb-4 text-uppercase fw-bold small">{{ $topWinner->employee->JABATAN }}</p>

                        <div class="d-inline-block px-4 py-2 bg-white text-success rounded-pill fw-800 shadow-sm">
                            Total {{ $topWinner->total_vote }} Suara Terkumpul
                        </div>
                    @endif
                </div>

                <div class="modal-body p-5 text-center">
                    <p class="text-muted mb-4">
                        Selamat kepada pemenang kategori <strong>{{ $category->name }}</strong>. Teruslah menginspirasi
                        rekan-rekan kerja yang lain!
                    </p>
                    <button class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow-lg" data-bs-dismiss="modal">
                        Tutup & Beri Selamat 🎉
                    </button>
                </div>
            </div>
        </div>
    </div>

    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    @if ($topWinner)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const winnerModal = new bootstrap.Modal(document.getElementById('winnerModal'));

                // Munculkan modal setelah 1 detik halaman load
                setTimeout(() => {
                    winnerModal.show();
                }, 1000);

                document.getElementById('winnerModal').addEventListener('shown.bs.modal', function() {
                    // Efek Confetti Mewah
                    const duration = 3 * 1000;
                    const end = Date.now() + duration;

                    (function frame() {
                        confetti({
                            particleCount: 5,
                            angle: 60,
                            spread: 55,
                            origin: {
                                x: 0
                            },
                            colors: ['#fbbf24', '#10b981', '#ffffff']
                        });
                        confetti({
                            particleCount: 5,
                            angle: 120,
                            spread: 55,
                            origin: {
                                x: 1
                            },
                            colors: ['#fbbf24', '#10b981', '#ffffff']
                        });

                        if (Date.now() < end) {
                            requestAnimationFrame(frame);
                        }
                    }());
                });
            });
        </script>
    @endif
@endsection
