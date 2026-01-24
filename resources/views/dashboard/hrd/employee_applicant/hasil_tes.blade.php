@extends('dashboard.partials.layouts.master')

@section('title', 'Calon Kandidat')
@section('title-sub', 'Pages')
@section('pagetitle', 'Calon Kandidat')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <style>
        .gambar-tes {
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.25s ease;
            cursor: pointer;
        }

        .gambar-tes:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .img-wrapper {
            text-align: center;
        }

        .rotate-btn {
            margin-top: 10px;
            border: none;
            background-color: #f8f9fa;
            color: #0d6efd;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .rotate-btn:hover {
            background-color: #0d6efd;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            {{-- ===================== BAGIAN 2 — REKAP NILAI TES ===================== --}}
            <div class="mb-4 text-center">
                <h4 class="fw-bold mb-1">📊 Rekap Nilai Tes Tertulis</h4>
                <p class="text-muted mb-0">Berikut rangkuman hasil tes berdasarkan waktu pelaksanaan terakhir.</p>
            </div>

            @if (!empty($all_test))
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama User</th>
                                        <th>Nama Tes</th>
                                        <th>Kelompok</th>
                                        <th>Nilai</th>
                                        <th>Mulai Tes</th>
                                        <th>Status</th>
                                        {{-- <th>Action</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($all_test as $i => $t)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $t->user_firstname }}</td>
                                            <td>{{ $t->tes_nama }}</td>
                                            <td>{{ $t->grup_nama }}</td>
                                            <td>
                                                <span class="badge bg-success px-3 py-2 fs-6">
                                                    {{ $t->nilai }}
                                                </span>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($t->tesuser_creation_time)->format('d M Y H:i') }}
                                            </td>

                                            @if (empty($t->tesuser_status))
                                                <td><span class="badge bg-danger px-3 py-2 fs-6">Belum Mulai</span></td>
                                            @else
                                                @php
                                                    $now = new DateTime();
                                                    $start = new DateTime($t->tesuser_creation_time);
                                                    $start->modify('+' . $t->tes_duration_time . ' minutes'); // batas akhir tes
                                                @endphp

                                                @if ($now > $start)
                                                    <td><span class="badge bg-success px-3 py-2 fs-6">Selesai</span></td>
                                                @else
                                                    @php
                                                        $sisa = $start->diff($now);
                                                        $menit_sisa = $sisa->h * 60 + $sisa->i;
                                                    @endphp
                                                    <td><span class="badge bg-warning px-3 py-2 fs-6">Berjalan
                                                            (-{{ $menit_sisa }} menit)
                                                        </span></td>
                                                @endif
                                            @endif

                                            {{-- <td>
                                                <a href="/{{ $t->tesuser_id }}">
                                                    <span class="badge bg-success px-3 py-2 fs-6">
                                                        <i class="bi bi-eye"></i> Lihat Data
                                                    </span>
                                                </a>
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center">
                    Belum ada hasil tes yang diunggah.
                </div>
            @endif

            <hr class="my-5" style="opacity: .15;">

            <div class="mb-4 text-center">
                <h5 class="fw-bold mb-2">Hasil Tes Menulis dan Menggambar</h5>
                <p class="text-muted mb-0">Klik gambar untuk mengunduh, atau klik tombol untuk memutarnya.</p>
            </div>

            @if ($data->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada hasil tes yang diunggah.
                </div>
            @else
                <div class="row g-4">
                    @foreach ($data as $d)
                        <div class="col-md-6 col-lg-6">
                            <div class="img-wrapper p-3 border rounded bg-light">
                                <img src="{{ $d->gambar }}" alt="Gambar Tes" class="gambar-tes"
                                    id="gambar-{{ $loop->index }}" data-name="gambar_tes_{{ $loop->index }}.png">

                                <div>
                                    <button class="rotate-btn" data-target="gambar-{{ $loop->index }}">
                                        🔄 Putar
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    </main>
@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        // ✅ Rotasi gambar tiap kali tombol ditekan
        document.querySelectorAll('.rotate-btn').forEach(button => {
            let rotation = 0;
            button.addEventListener('click', () => {
                const img = document.getElementById(button.dataset.target);
                rotation = (rotation + 90) % 360;
                img.style.transform = `rotate(${rotation}deg)`;
            });
        });

        // ✅ Klik gambar untuk download base64
        document.querySelectorAll('.gambar-tes').forEach(img => {
            img.addEventListener('click', () => {
                const link = document.createElement('a');
                link.href = img.src; // base64 data
                link.download = img.dataset.name; // nama file
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
        });
    </script>
@endsection
