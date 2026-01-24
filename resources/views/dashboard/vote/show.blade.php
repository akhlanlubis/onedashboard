@extends('dashboard.partials.layouts.master')

@section('title', 'Vote')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Vote')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        .candidate-card {
            min-height: 460px;
            transition: transform 1.2s ease, opacity 0.8s ease;
            z-index: 1;
            border: 2px solid transparent;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            position: top;
        }

        .candidate-card.move-center {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1050;

            width: 320px;
            max-width: 90vw;
            height: auto !important;
            max-height: 85vh;

            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 3px solid #198754;
            background: #fff;
            box-shadow: 0 20px 40px rgba(25, 135, 84, 0.6);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }

        .candidate-card.hide {
            opacity: 0;
            transform: scale(0.9);
            pointer-events: none;
        }

        .vote-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: flex-end;
            justify-content: center;
            z-index: 1040;
            backdrop-filter: blur(4px);
        }

        .vote-overlay.show {
            display: flex;
        }

        .vote-footer {
            background: #fff;
            width: 100%;
            padding: 16px;
            text-align: center;
            animation: slideUp 0.4s ease;
        }

        .candidate-card img {
            height: 220px;
            object-fit: cover;
        }

        /* card terpilih */
        .selected-card {
            border: 3px solid #198754 !important;
            box-shadow: 0 0 20px rgba(25, 135, 84, 0.4);
            position: relative;
            animation: selectedPulse 0.8s ease;
        }

        /* badge */
        .selected-card::after {
            content: "✔ Dipilih";
            position: absolute;
            top: 12px;
            right: 12px;
            background: #198754;
            color: #fff;
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* animasi sekali */
        @keyframes selectedPulse {
            0% {
                box-shadow: 0 0 0 rgba(25, 135, 84, 0.0);
            }

            50% {
                box-shadow: 0 0 30px rgba(25, 135, 84, 0.6);
            }

            100% {
                box-shadow: 0 0 20px rgba(25, 135, 84, 0.4);
            }
        }

        /* kandidat lain (opsional) */
        .has-voted .candidate-card:not(.selected-card) {
            opacity: 0.7;
        }

        .modal-body img {
            animation: popIn 0.4s ease;
        }

        @keyframes popIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-content {
            background-image:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.15) 1px, transparent 1px),
                radial-gradient(circle at 80% 40%, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .vote-form button {
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .vote-form button:disabled {
            transform: scale(1.05);
        }

        /* Tombol animasi */
        .vote-form button {
            transition: background-color 0.3s ease, transform 0.2s ease;
            cursor: pointer;
        }

        .vote-form button:disabled {
            transform: scale(1.05);
        }

        /* Efek klik tombol */
        .vote-form button.clicked {
            animation: pop 0.3s ease forwards;
        }
    </style>


@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="container-fluid py-4">
            <div class="mb-3">
                <a href="{{ route('vote.index') }}" class="btn btn-outline-secondary btn-xl">
                    ← Kembali
                </a>
            </div>


            <div class="mb-4">
                <h3 class="fw-bold">{{ $category->name }}</h3>
                <p class="text-muted">Silakan pilih satu kandidat terbaik</p>
            </div>
            @if ($hasVoted)
                <div class="alert alert-success d-flex align-items-center">
                    <i class="bi bi-check-circle me-2"></i>
                    Voting telah dilakukan. Jika berubah pikiran bisa voting ulang dengan memilih kandidat yang lain.
                </div>
            @endif

            <div class="row {{ $hasVoted ? 'has-voted' : '' }}">

                @forelse ($users as $user)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div
                            class="card h-100 shadow-sm candidate-card {{ $hasVoted && $selectedEmployeeId == $user->id ? 'selected-card' : '' }}">

                            {{-- <img src="{{ $user->employee && $user->employee->foto
                                ? asset('storage/' . $user->employee->foto)
                                : asset('assets/img/avatar.jpg') }}"
                                class="card-img-top" style="height:250px; object-fit:cover;"> --}}
                            @php
                                $nik = $user->nik; // pastikan field nik ada di tabel users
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
                                <small class="text-muted">{{ $user->employee->JABATAN }}</small>
                                <hr>
                                <small class="text-muted">{{ $user->employee->BAGIAN }}</small>
                                <div class="mt-3">
                                    <form action="{{ route('vote.store') }}" method="POST" class="vote-form">
                                        @csrf
                                        <input type="hidden" name="employee_id" value="{{ $user->id }}">
                                        <input type="hidden" name="category_id" value="{{ $category->id }}">

                                        @php
                                            $isSelected =
                                                $hasVoted && optional($selectedVote)->employee_id == $user->id;
                                        @endphp

                                        <button type="submit"
                                            class="btn btn-sm w-100 {{ $isSelected ? 'btn-secondary' : 'btn-success' }}"
                                            {{ $isSelected ? 'disabled' : '' }}>
                                            @if ($isSelected)
                                                Sudah Dipilih
                                            @else
                                                <i class="bi bi-hand-thumbs-up me-1"></i> Pilih
                                            @endif
                                        </button>
                                    </form>
                                </div>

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
    @if ($hasVoted && $selectedVote)
        <div class="modal fade" id="alreadyVotedModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold text-success">
                            ✅ Anda Sudah Melakukan Voting
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        @if ($hasVoted && $selectedVote)
                            @php
                                $user = $selectedVote->selectedUser;
                                $nik = $user->nik;
                                $localPath = public_path("assets/img/voting/{$nik}.jpg");

                                if (file_exists($localPath)) {
                                    $foto = asset("assets/img/voting/{$nik}.jpg");
                                } elseif ($user->foto) {
                                    $foto = asset('storage/' . $user->foto);
                                } else {
                                    $foto = asset('assets/img/avatar.jpg');
                                }
                            @endphp

                            <img src="{{ $foto }}" class="rounded-circle mb-3 shadow" width="120" height="120"
                                style="object-fit:contain; object-position:center;">
                            <h5 class="fw-bold mb-1">
                                {{ $selectedVote->selectedUser->name }}
                            </h5>
                        @endif
                        <div class="text-center">
                            <p class="text-muted mb-2">
                                Pilihan Anda dalam rangka perayaan
                                <strong>Ulang Tahun Perusahaan</strong>
                                untuk kategori
                                <strong>{{ $category->name }}</strong>.
                            </p>

                            <div
                                class="alert alert-success d-inline-flex align-items-center gap-2 mt-3 px-4 py-2 shadow-sm">
                                <span style="font-size:1.2rem;">🎉</span>
                                <span class="fw-semibold">
                                    Terima kasih atas partisipasi Anda!!
                                </span>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer border-0 justify-content-center gap-2">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>

                        @if ($hasVoted && $selectedVote)
                            <button type="button" class="btn btn-warning" data-bs-dismiss="modal"
                                onclick="enableEditVote()">
                                ✏️ Edit Vote
                            </button>
                        @endif
                    </div>


                </div>
            </div>
        </div>
    @endif
    <div class="modal fade" id="voteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-success">
                        ✅ Kamu Memilih
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="selectedCandidateInfo"></div>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-success" id="confirmVote">Konfirmasi & Lanjut</button>
                </div>
            </div>
        </div>
    </div>

    </main>

@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        function enableEditVote() {
            document.querySelectorAll('.vote-form button').forEach(btn => {
                btn.disabled = false;
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-success');
            });

            document.querySelector('.vote-form')
                ?.scrollIntoView({
                    behavior: 'smooth'
                });
        }
    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('alreadyVotedModal');
            if (modal) {
                modal.addEventListener('shown.bs.modal', function() {
                    confetti({
                        particleCount: 100,
                        angle: 60,
                        spread: 55,
                        origin: {
                            x: 0
                        }
                    });
                    confetti({
                        particleCount: 100,
                        angle: 120,
                        spread: 55,
                        origin: {
                            x: 1
                        }
                    });
                });
            }
        });
    </script>

    @if ($hasVoted)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('alreadyVotedModal');
                if (modal) {
                    modal.addEventListener('shown.bs.modal', function() {
                        confetti({
                            particleCount: 150,
                            spread: 70,
                            origin: {
                                y: 0.6
                            }
                        });
                    });
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                const modalEl = document.getElementById('alreadyVotedModal');
                if (modalEl) {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });
        </script>
    @endif

    <script>
        let selectedForm = null;

        // Fungsi mainkan suara pop
        function playPopSound() {
            const audioCtx = new(window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();
            oscillator.type = 'triangle';
            oscillator.frequency.setValueAtTime(600, audioCtx.currentTime);
            gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);
            oscillator.start();
            oscillator.stop(audioCtx.currentTime + 0.1);
        }

        // Event submit vote form → muncul modal
        document.querySelectorAll('.vote-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                selectedForm = this;
                const selectedCard = this.closest('.candidate-card');

                // --- Masukkan info kandidat ke modal ---
                const candidateName = selectedCard.querySelector('h5').textContent;
                const candidatePhoto = selectedCard.querySelector('img') ?
                    selectedCard.querySelector('img').src :
                    '{{ asset('assets/img/avatar.jpg') }}';

                const candidateJabatan = selectedCard.querySelector('small.text-muted:nth-of-type(1)')
                    ?.textContent ?? '-';
                const candidateBagian = selectedCard.querySelector('small.text-muted:nth-of-type(2)')
                    ?.textContent ?? '-';

                const infoContainer = document.getElementById('selectedCandidateInfo');
                infoContainer.innerHTML = `
    <div class="text-center">
    <i class="bi bi-crown-fill text-warning fs-3 mb-2"></i>
    <img 
        src="${candidatePhoto}" 
        class="rounded-circle mb-3 shadow" width="120" height="120" style="object-fit:contain; object-position:center;">

        <h4 class="fw-bold text-black mb-1">
            ${candidateName}
        </h4>

        <p class="text-muted mb-1">
            Kandidat pilihan Anda
        </p>

        <div class="card border-0 bg-white mb-3">
            <div class="card-body py-3">
                <div class="mb-2">
                    <small class="text-muted d-block">Jabatan</small>
                    <span class="fw-semibold">${candidateJabatan}</span>
                </div>
                <hr class="my-2">
                <div>
                    <small class="text-muted d-block">Bagian</small>
                    <span class="fw-semibold">${candidateBagian}</span>
                </div>
                <hr class="my-2">
            </div>
        </div>

        <div class="alert alert-success py-2 px-3">
            🎉 <strong>Pilihan yang luar biasa!</strong><br>
            Pastikan pilihan Anda sudah benar sebelum melanjutkan proses voting.
        </div>

        <p class="small text-muted mb-0">
            Klik <strong>Konfirmasi & Lanjut</strong> untuk mengunci pilihan Anda
        </p>
    </div>
`;


                const voteModal = new bootstrap.Modal(document.getElementById('voteModal'));
                voteModal.show();
                const colors = ['#bb0000', '#ffffff', '#28a745', '#ffc107', '#007bff'];

                confetti({
                    particleCount: 150,
                    spread: 90,
                    origin: {
                        x: 0.5,
                        y: 0.7
                    },
                    colors: colors
                });

                confetti({
                    particleCount: 60,
                    angle: 60,
                    spread: 55,
                    origin: {
                        x: 0,
                        y: 0.6
                    },
                    shapes: ['line'],
                    scalar: 1.5,
                    gravity: 0.3,
                    colors: ['#28a745', '#ffc107', '#007bff'],
                });

                confetti({
                    particleCount: 60,
                    angle: 120,
                    spread: 55,
                    origin: {
                        x: 1,
                        y: 0.6
                    },
                    shapes: ['line'],
                    scalar: 1.5,
                    gravity: 0.3,
                    colors: ['#28a745', '#ffc107', '#007bff'],
                });

                playPopSound();
            });
        });

        document.getElementById('confirmVote').addEventListener('click', function() {
            if (selectedForm) {
                const btn = selectedForm.querySelector('button');
                btn.innerHTML = 'Terpilih 🎉';
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-success');
                btn.disabled = true;
                selectedForm.submit();
            }
        });

        document.getElementById('btnKembali').addEventListener('click', function() {
            if (selectedForm) {
                selectedForm.submit();
            }
        });
    </script>
@endsection
