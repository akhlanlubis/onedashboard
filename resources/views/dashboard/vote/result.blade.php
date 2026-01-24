@extends('dashboard.partials.layouts.master')

@section('title', 'Vote')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Vote')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        @keyframes winnerPop {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .winner-animate {
            animation: winnerPop 0.6s ease-out;
        }

        .winner-glow {
            box-shadow: 0 0 25px rgba(25, 135, 84, .6);
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="container-fluid py-4">
            <div class="mb-3">
<a href="{{ route('vote.report', ['tab' => 'profile']) }}"
   class="btn btn-outline-secondary btn-xl">

                    ← Kembali
                </a>
            </div>
            <div class="mb-4">
                <h3 class="fw-bold">{{ $category->name }}</h3>
                <p class="text-muted">Daftar Hasil kandidat terbaik</p>
            </div>
            <div class="row">
                @forelse ($users as $user)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm candidate-card ">
                            @php
                                $nik = $user->nik;
                                $localPath = public_path("assets/img/voting/{$nik}.jpg");
                                if (file_exists($localPath)) {
                                    $foto = asset("assets/img/voting/{$nik}.jpg");
                                } elseif ($user->employee && $user->employee->foto) {
                                    $foto = asset('storage/' . $user->employee->foto);
                                } else {
                                    $foto = asset('assets/img/avatar.jpg');
                                }
                            @endphp
                            <img src="{{ $foto }}" class="card-img-top" style="height:300px; object-fit:contain;">
                            <div class="card-body text-center">
                                <h5 class="fw-bold mb-1">{{ $user->name ?? '-' }}</h5>
                                <hr>
                                @php
                                    $rank = $loop->iteration;
                                @endphp

                                <span
                                    class="badge 
                                    @if ($rank == 1) bg-warning text-dark
                                    @elseif ($rank == 2) bg-secondary
                                    @elseif ($rank == 3) bg-danger
                                    @else bg-primary @endif
                                    mb-2 px-3 py-2">

                                    @if ($rank == 1)
                                        🥇 {{ $user->total_vote }} Vote
                                    @elseif ($rank == 2)
                                        🥈 {{ $user->total_vote }} Vote
                                    @elseif ($rank == 3)
                                        🥉 {{ $user->total_vote }} Vote
                                    @else
                                        🗳 {{ $user->total_vote }} Vote
                                    @endif
                                </span>

                                <hr>
                                <small class="text-muted">{{ $user->employee->JABATAN }}</small>
                                <hr>
                                <small class="text-muted">{{ $user->employee->BAGIAN }}</small>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning">
                            Tidak ada kandidat untuk kategori ini
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    </main>
    <div class="modal fade" id="winnerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-success">
                        🏆 Nominasi Terbaik
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    @if ($topWinner)
                        @php
                            $nik = $topWinner->nik;
                            $localPath = public_path("assets/img/voting/{$nik}.jpg");

                            if (file_exists($localPath)) {
                                $foto = asset("assets/img/voting/{$nik}.jpg");
                            } elseif ($topWinner->employee && $topWinner->employee->foto) {
                                $foto = asset('storage/' . $topWinner->employee->foto);
                            } else {
                                $foto = asset('assets/img/avatar.jpg');
                            }
                        @endphp

                        <div class="fs-1 mb-2">🥇</div>

                        <img src="{{ $foto }}" class="rounded-circle mb-3 shadow winner-animate winner-glow"
                            width="130" height="130" style="object-fit:contain;">


                        <h5 class="fw-bold mb-1">
                            {{ $topWinner->name }}
                        </h5>

                        <small class="text-muted d-block mb-2">
                            {{ $topWinner->employee->JABATAN ?? '-' }}
                        </small>

                        <span class="badge bg-success px-4 py-2 fs-6">
                            🗳 {{ $topWinner->total_vote }} Suara
                        </span>
                    @else
                        <div class="alert alert-warning">
                            Belum ada voting untuk kategori ini
                        </div>
                    @endif

                    <div class="text-center mt-4">
                        <p class="text-muted mb-2">
                            Nominasi terbaik dalam rangka
                            <strong>Perayaan Ulang Tahun Perusahaan</strong>
                            untuk kategori
                            <strong>{{ $category->name }}</strong>.
                        </p>

                        <div class="alert alert-success d-inline-flex align-items-center gap-2 mt-3 px-4 py-2 shadow-sm">
                            🎉 <span class="fw-semibold">
                                Selamat kepada karyawan terpilih!
                            </span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 justify-content-center">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>

@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    @if ($topWinner)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalEl = document.getElementById('winnerModal');
                if (!modalEl) return;

                const winnerModal = new bootstrap.Modal(modalEl);
                winnerModal.show();

                modalEl.addEventListener('shown.bs.modal', function() {
                    confetti({
                        particleCount: 120,
                        spread: 80,
                        origin: {
                            y: 0.6
                        }
                    });

                    setTimeout(() => {
                        confetti({
                            particleCount: 80,
                            spread: 100,
                            origin: {
                                y: 0.4
                            }
                        });
                    }, 400);
                });

            });
        </script>
    @endif

@endsection
