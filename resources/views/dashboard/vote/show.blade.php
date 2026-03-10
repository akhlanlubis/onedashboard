@extends('dashboard.partials.layouts.master')

@section('title', 'E-Voting - Farika Riau Perkasa')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Voting')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        :root {
            --p-green: #10b981;
            --s-green: #16a34a;
            --deep-slate: #0f172a;
            --soft-emerald: #ecfdf5;
            --glass-border: rgba(255, 255, 255, 0.4);
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
        }

        /* ===== ULTRA LUXURY HEADER ===== */
        .hero-section {
            padding: 6rem 0 10rem 0;
            background: linear-gradient(135deg, var(--s-green) 0%, var(--p-green) 100%);
            border-radius: 0 0 80px 80px;
            position: relative;
            overflow: hidden;
            margin-bottom: -6rem;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -10%;
            width: 60%;
            height: 200%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
            transform: rotate(-15deg);
        }

        .back-nav-pill {
            display: inline-flex;
            align-items: center;
            padding: 10px 24px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 100px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .back-nav-pill:hover {
            background: #fff;
            color: var(--deep-slate);
            transform: translateX(-5px);
        }

        /* ===== CANDIDATE BENTO CARD ===== */
        .candidate-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 45px;
            padding: 1.5rem;
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        }

        .candidate-card:hover {
            transform: translateY(-20px) scale(1.02);
            background: #ffffff;
            box-shadow: 0 40px 80px rgba(16, 185, 129, 0.15);
            border-color: var(--p-green);
        }

        .image-container {
            position: relative;
            border-radius: 35px;
            overflow: hidden;
            height: 350px;
            background: #e2e8f0;
        }

        .candidate-photo {
            width: 100%;
            height: 100%;
            /* object-fit: cover; */
            object-fit: scale-down;
            /* Diubah ke cover agar lebih profesional & penuh */
            transition: 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .candidate-card:hover .candidate-photo {
            transform: scale(1.1) rotate(2deg);
        }

        .overlay-voted {
            position: absolute;
            inset: 0;
            background: rgba(16, 185, 129, 0.8);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.5rem;
            opacity: 0;
            transition: 0.4s;
        }

        .selected-card .overlay-voted {
            opacity: 1;
        }

        /* ===== TYPOGRAPHY & BUTTONS ===== */
        .candidate-info {
            padding: 2rem 1rem 1rem 1rem;
        }

        .candidate-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--deep-slate);
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .badge-job {
            display: inline-block;
            padding: 6px 16px;
            background: var(--soft-emerald);
            color: var(--p-green);
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .btn-vote-lux {
            width: 100%;
            padding: 16px;
            border-radius: 24px;
            border: none;
            background: var(--deep-slate);
            color: white;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: 0.4s;
        }

        .btn-vote-lux:hover:not(:disabled) {
            background: var(--p-green);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
            transform: translateY(-3px);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-in {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        /* ===== MODAL LUXURY ===== */
        .modal-content-premium {
            border-radius: 50px;
            border: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
        }
    </style>
@endsection

@section('content')
    <div class="hero-section">
        <div class="container text-center animate-in">
            <a href="{{ route('vote.index') }}" class="back-nav-pill mb-5">
                <i class="bi bi-chevron-left me-2"></i> Gallery Kategori
            </a>
            <h1 class="display-3 fw-bold text-white mb-3" style="font-family: 'Syne'; letter-spacing: -2px;">
                The Final <span>Selection</span>
            </h1>
            <p class="text-white-50 fs-5 mx-auto" style="max-width: 600px;">
                Kategori: <strong>{{ $category->name }}</strong>. Berikan apresiasi tertinggi Anda untuk mereka yang telah
                memberikan dedikasi terbaik.
            </p>
        </div>
    </div>

    <div class="container-fluid px-5 pb-5">
        <div class="row g-4 justify-content-center">
            @forelse ($users as $index => $user)
                @php
                    $nik = $user->nik;
                    $localPath = public_path("assets/images/voting/{$nik}.jpg");
                    $foto = file_exists($localPath)
                        ? asset("assets/images/voting/{$nik}.jpg")
                        : ($user->employee && $user->employee->foto
                            ? asset('storage/' . $user->employee->foto)
                            : asset('assets/images/avatar.jpg'));
                    $isSelected = $hasVoted && optional($selectedVote)->employee_id == $user->id;
                @endphp

                <div class="col-xxl-3 col-xl-4 col-md-6 animate-in" style="animation-delay: {{ $index * 0.1 }}s">
                    <div class="candidate-card {{ $isSelected ? 'selected-card' : '' }}">
                        <div class="image-container">
                            <img src="{{ $foto }}" class="candidate-photo" alt="{{ $user->name }}">
                            <div class="overlay-voted">
                                <div class="text-center">
                                    <i class="bi bi-patch-check-fill fs-1"></i>
                                    <p class="mb-0">Pilihan Anda</p>
                                </div>
                            </div>
                        </div>

                        <div class="candidate-info text-center">
                            <div class="badge-job">{{ $user->employee->JABATAN ?? 'Candidate' }}</div>
                            <h3 class="candidate-name">{{ $user->name ?? '-' }}</h3>
                            <p class="text-muted small mb-4"><i class="bi bi-building me-1"></i>
                                {{ $user->employee->BAGIAN ?? '-' }}</p>

                            <form action="{{ route('vote.store') }}" method="POST" class="vote-form">
                                @csrf
                                <input type="hidden" name="employee_id" value="{{ $user->id }}">
                                <input type="hidden" name="voting_category_id" value="{{ $category->id }}">

                                <button type="submit" class="btn-vote-lux" {{ $isSelected ? 'disabled' : '' }}>
                                    @if ($isSelected)
                                        Sudah Terpilih <i class="bi bi-check2-all"></i>
                                    @else
                                        Pilih Kandidat <i class="bi bi-arrow-right-short fs-4"></i>
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h3 class="text-muted">No candidates found.</h3>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="voteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-premium shadow-2xl">
                <div class="modal-body text-center">
                    <div class="mb-4">
                        <span class="badge bg-success-subtle text-success p-2 px-4 rounded-pill fw-bold">FINAL
                            DECISION</span>
                    </div>
                    <div id="selectedCandidateInfo"></div>
                    <div class="mt-4 d-grid gap-3">
                        <button id="confirmVote" class="btn-vote-lux py-3">Konfirmasi Pilihan Saya</button>
                        <button class="btn btn-link text-muted text-decoration-none fw-bold" data-bs-dismiss="modal">Tinjau
                            Kembali</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($hasVoted && $selectedVote)
        <div class="modal fade" id="alreadyVotedModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal-content-premium border-top border-success border-4">
                    <div class="modal-body text-center py-4">
                        <div class="mb-4">
                            <i class="bi bi-heart-fill text-danger fs-1 animate-heartbeat"></i>
                        </div>
                        <h2 class="fw-bold" style="font-family: 'Syne';">Terima Kasih!</h2>
                        <p class="text-muted mb-4">Suara Anda untuk <strong>{{ $category->name }}</strong> telah berhasil
                            kami amankan.</p>

                        @php
                            $votedUser = $selectedVote->selectedUser;
                            $votedNik = $votedUser->nik;
                            $votedLocalPath = public_path("assets/images/voting/{$votedNik}.jpg");
                            $fotoFinal = file_exists($votedLocalPath)
                                ? asset("assets/images/voting/{$votedNik}.jpg")
                                : ($votedUser->employee->foto
                                    ? asset('storage/' . $votedUser->employee->foto)
                                    : asset('assets/images/avatar.jpg'));
                        @endphp

                        <div class="bg-light p-4 rounded-5 mb-4 shadow-inner">
                            <img src="{{ $fotoFinal }}" class="rounded-circle shadow-lg mb-3" width="130"
                                height="130" style="object-fit:cover; border: 5px solid white;">
                            <h4 class="fw-bold mb-1">{{ $votedUser->name }}</h4>
                            <span class="badge bg-success px-3 rounded-pill">Pilihan Anda</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-dark w-100 py-3 rounded-pill fw-bold"
                                data-bs-dismiss="modal">Selesai</button>
                            <button class="btn btn-warning w-100 py-3 rounded-pill fw-bold" onclick="enableEditVote()"
                                data-bs-dismiss="modal">Ganti Pilihan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    </main>

@endsection

@section('js')
    <script>
        // Logic tetap sama agar sistem tidak rusak, hanya visual yang dipercantik
        function enableEditVote() {
            document.querySelectorAll('.vote-form button').forEach(btn => {
                btn.disabled = false;
                btn.innerHTML = 'Pilih Kandidat <i class="bi bi-arrow-right-short fs-4"></i>';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if ($hasVoted)
                const alVotedModal = new bootstrap.Modal(document.getElementById('alreadyVotedModal'));
                alVotedModal.show();
                // Confetti Efek Mewah
                var end = Date.now() + (2 * 1000);
                (function frame() {
                    confetti({
                        particleCount: 3,
                        angle: 60,
                        spread: 55,
                        origin: {
                            x: 0
                        },
                        colors: ['#10b981', '#ffffff']
                    });
                    confetti({
                        particleCount: 3,
                        angle: 120,
                        spread: 55,
                        origin: {
                            x: 1
                        },
                        colors: ['#10b981', '#ffffff']
                    });
                    if (Date.now() < end) {
                        requestAnimationFrame(frame);
                    }
                }());
            @endif

            let selectedForm = null;
            document.querySelectorAll('.vote-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    selectedForm = this;
                    const card = this.closest('.candidate-card');
                    const name = card.querySelector('.candidate-name').textContent;
                    const photo = card.querySelector('.candidate-photo').src;

                    document.getElementById('selectedCandidateInfo').innerHTML = `
                    <img src="${photo}" class="rounded-circle mb-3 shadow-lg" width="120" height="120" style="object-fit:cover; border: 4px solid #10b981;">
                    <h3 class="fw-bold mb-1">${name}</h3>
                    <p class="text-muted">Akan terpilih sebagai pilihan Anda</p>
                `;
                    new bootstrap.Modal(document.getElementById('voteModal')).show();
                });
            });

            document.getElementById('confirmVote').addEventListener('click', function() {
                if (selectedForm) selectedForm.submit();
            });
        });
    </script>
@endsection
