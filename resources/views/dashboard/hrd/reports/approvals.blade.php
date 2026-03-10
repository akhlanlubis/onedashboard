@extends('dashboard.partials.layouts.master')

@section('title', 'Executive Talent Intelligence Report')

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            --primary-indigo: #4f46e5;
            --primary-purple: #9333ea;
            --dark-gradient: linear-gradient(135deg, #4f46e5 0%, #9333ea 100%);
            --accent-soft: rgba(147, 51, 234, 0.05);
            --primary-dark: #1e1b4b;
            --glass-border: rgba(231, 231, 231, 0.7);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfcfd;
            color: var(--primary-dark);
        }

        .header-premium {
            background: var(--dark-gradient);
            border-radius: 0 0 50px 50px;
            padding: 60px 0 120px 0;
            color: white;
            margin-bottom: -80px;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.2);
        }

        .profile-img-frame {
            width: 150px;
            height: 150px;
            border-radius: 40px;
            border: 5px solid rgba(255, 255, 255, 0.2);
            padding: 5px;
            background: white;
            object-fit: cover;
        }

        .intel-card {
            background: white;
            border-radius: 35px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--glass-border);
            padding: 35px;
            margin-bottom: 30px;
        }

        /* Bio Info Grid */
        .bio-item {
            padding: 15px;
            border-radius: 20px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
        }

        .bio-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            display: block;
        }

        .bio-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .score-box {
            text-align: center;
            padding: 20px;
            border-radius: 25px;
            background: var(--accent-soft);
            border: 1px solid rgba(147, 51, 234, 0.05);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .score-box:hover {
            background: var(--dark-gradient);
            color: white !important;
            transform: translateY(-8px);
        }

        .score-box:hover .lbl {
            color: white !important;
            opacity: 0.9;
        }

        .disc-pill {
            width: 45px;
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: 800;
            background: #f1f5f9;
            margin-right: 5px;
            color: #94a3b8;
        }

        .disc-pill.active {
            background: var(--dark-gradient);
            color: white;
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }

        .status-ribbon {
            position: absolute;
            top: 20px;
            right: -10px;
            background: #ef4444;
            color: white;
            padding: 8px 25px;
            border-radius: 10px 0 0 10px;
            font-weight: 800;
            font-size: 12px;
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
            z-index: 10;
        }

        .status-success {
            background: #10b981 !important;
        }

        .summary-text {
            font-size: 14px;
            line-height: 1.8;
            color: #475569;
            background: #f8fafc;
            padding: 25px;
            border-radius: 25px;
            border-left: 5px solid var(--primary-indigo);
        }

        .signature-img {
            max-height: 80px;
            filter: grayscale(1) contrast(1.2);
        }

        .text-indigo-purple {
            background: var(--dark-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-gradient {
            background: var(--dark-gradient);
            color: white;
            transition: 0.3s;
        }
    </style>
@endsection

@section('content')
    <div class="header-premium">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-2 text-center text-md-start">
                    <img src="{{ empty($datas->foto) ? $datas->foto : 'https://ui-avatars.com/api/?name=' . urlencode($datas->user_firstname) . '&background=4f46e5&color=fff&size=150' }}"
                        class="profile-img-frame shadow-lg">
                </div>
                <div class="col-md-7 ps-md-4 mt-3 mt-md-0">
                    <span class="badge bg-white bg-opacity-20 text-white fw-bold px-3 py-2 mb-3 rounded-pill"
                        style="backdrop-filter: blur(5px);">NIK: {{ $datas2->nik }}</span>
                    <h1 class="fw-800 display-5 mb-1 text-white">{{ $datas->user_firstname }}</h1>
                    <p class="opacity-75 fs-5 mb-0"><i class="ri-map-pin-user-line me-2"></i>{{ $datas->untuk_jabatan }} •
                        {{ $datas->untuk_debt }}</p>
                </div>
                <div class="col-md-3 text-md-end mt-4 mt-md-0">
                    <div class="bg-white bg-opacity-10 p-3 rounded-4" style="backdrop-filter: blur(10px);">
                        <p class="small opacity-70 mb-0 text-white">Assessment ID</p>
                        <h3 class="fw-bold mb-0 text-white">{{ $noPGW }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="intel-card mb-4">
            <h6 class="fw-800 mb-4 text-indigo-purple"><i class="ri-user-search-line me-2"></i>Candidate Profile Detail</h6>
            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <div class="bio-item">
                        <span class="bio-label">Jenis Kelamin</span>
                        <span class="bio-value">{{ $datas->jenis_kelamin }}</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="bio-item">
                        <span class="bio-label">Usia</span>
                        <span class="bio-value">{{ \Carbon\Carbon::parse($datas2->TanggalLahir)->age }} Tahun</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="bio-item">
                        <span class="bio-label">Lokasi Penempatan</span>
                        <span class="bio-value">{{ !empty($datas->lokasijabatan) ? $datas->lokasijabatan : '-' }}</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="bio-item">
                        <span class="bio-label">Tahun Studi</span>
                        <span class="bio-value">{{ $datas2->tahunStudiAwal }} - {{ $datas2->tahunStudiAwal }}</span>
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="bio-item">
                        <span class="bio-label">Institusi / Universitas</span>
                        <span class="bio-value">{{ !empty($datas2->sekolah) ? $datas2->sekolah : '-' }}</span>
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="bio-item">
                        <span class="bio-label">Pendidikan Terakhir (GPA)</span>
                        <span class="bio-value">{{ $datas2->jenjang }} {{ $datas2->jurusan }} (Score:
                            {{ $datas2->nilai }})</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="intel-card position-relative overflow-hidden">
            <div class="status-ribbon {{ $datas->kesimpulan == 'DITERIMA' ? 'status-success' : '' }}">
                {{ strtoupper($datas->kesimpulan) }}
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-8">
                    <h5 class="fw-800 mb-4"><i class="ri-bar-chart-box-line me-2 text-indigo-purple"></i>Intelligence
                        Psychogram</h5>
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <div class="score-box">
                                <span class="val">{{ $nilai_hitungan }}</span>
                                <span class="lbl">Hitungan</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="score-box">
                                <span class="val">{{ $wpt }}</span>
                                <span class="lbl">WPT/Pengetahuan Umum</span>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="score-box">
                                <span class="val">{{ $iq }}</span>
                                <span class="lbl">IQ</span>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="score-box">
                                <span class="val">{{ $kepemimpinan }}</span>
                                <span class="lbl">Kepemimpinan</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="score-box">
                                <span class="val">{{ $kognitif }}</span>
                                <span class="lbl">Kognitif/Pengetahuan</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="score-box">
                                <span class="val">{{ $konatif }}</span>
                                <span class="lbl">Konatif/Perilaku</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="score-box">
                                <span class="val">{{ $afektif }}</span>
                                <span class="lbl">Afektif/Perasaan</span>
                            </div>
                        </div>

                        <div class="col-md-12 mt-4">
                            <div class="p-4 bg-light rounded-4">
                                <p class="lbl mb-3 text-muted fw-bold" style="font-size: 10px;">PERSONALITY PROFILE (DISC)
                                </p>
                                <div class="d-flex">
                                    @foreach ($discOrder as $c)
                                        <div class="disc-pill active">{{ $c }}</div>
                                    @endforeach

                                    <span class="ms-3 align-self-center small text-muted italic">
                                        Result: {{ $discText }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 border-start ps-md-4">
                    <h5 class="fw-800 mb-4"><i class="ri-medal-line me-2 text-indigo-purple"></i>Skill Rating</h5>
                    @php
                        $ratings = [
                            ['lbl' => 'Penampilan/Sikap', 'val' => $datas->PENAMPILAN_SIKAP],
                            [
                                'lbl' => 'Pengetahuan/Penguasaan Pekerjaan',
                                'val' => $datas->PENGETAHUAN_PENGUASANPEKERJAAN,
                            ],
                            ['lbl' => 'Motivasi', 'val' => $datas->MOTIVASI],
                            ['lbl' => 'Drive & Ambisi', 'val' => $datas->DRIVE_AMBISI],
                            ['lbl' => 'Inisiatif/Kreatifitas', 'val' => $datas->INISIATIF_KREATIFITAS],
                            ['lbl' => 'Komunikasi', 'val' => $datas->KOMUNIKASI],
                            ['lbl' => 'Konsep Berpikir', 'val' => $datas->KONSEP_BERFIKIR],
                            ['lbl' => 'Kepemimpinan', 'val' => $datas->KEPEMIMPINAN],
                            ['lbl' => 'Tes Teknis', 'val' => $datas->TES_TEKNIS],
                        ];
                    @endphp
                    @foreach ($ratings as $r)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-bold opacity-75">{{ $r['lbl'] }}</span>
                                <span class="small fw-800 text-indigo-purple">{{ $r['val'] }}</span>
                            </div>
                            <div class="progress" style="height: 6px; background: #f1f5f9; border-radius: 10px;">
                                <div class="progress-bar"
                                    style="width: {{ $r['val'] }}%; background: var(--dark-gradient); border-radius: 10px;">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="intel-card h-100">
                    <h5 class="fw-800 mb-4"><i class="ri-chat-quote-line me-2 text-indigo-purple"></i>Evaluator Summary
                    </h5>
                    <div class="summary-text mb-4">
                        {!! nl2br(e($datas->ringkasan_wawancara)) !!}
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 border border-dashed rounded-4">
                                <p class="lbl mb-1 text-muted">Interview Date</p>
                                <span
                                    class="fw-bold">{{ !empty($datas->tgl_wawancara) ? $datas->tgl_wawancara : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border border-dashed rounded-4">
                                <p class="lbl mb-1 text-muted">Expected Salary</p>
                                <span class="fw-bold text-success">IDR
                                    {{ $datas->gaji }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="intel-card h-100 bg-light border-0 shadow-none">
                    <h5 class="fw-800 mb-4"><i class="ri-checkbox-circle-line me-2 text-indigo-purple"></i>Verification
                    </h5>
                    <div class="mb-4">
                        <div class="bg-white p-3 rounded-4 text-center border">
                            <p class="lbl mb-3">Evaluator (HR)</p>
                            <img src="{{ !empty($datas->ttdhrd) ? $datas->ttdhrd : '' }}" class="signature-img mb-2">
                            <p class="small fw-bold mb-0">HR Manager</p>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="bg-white p-3 rounded-4 text-center border">
                            <p class="lbl mb-3">Candidate</p>
                            <img src="{{ !empty($datas->ttdwawancara) ? $datas->ttdwawancara : '' }}"
                                class="signature-img mb-2">
                            <p class="small fw-bold mb-0">{{ $datas->nama }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="intel-card">
        <h5 class="fw-800 mb-4 text-center text-indigo-purple">
            <i class="ri-shield-check-line me-2"></i>OFFICIAL APPROVAL & VERIFICATION
        </h5>
        <div class="row g-3 text-center">
            <div class="col">
                <div class="p-3 border rounded-4 bg-light h-100">
                    <p class="lbl mb-2" style="font-size: 9px;">Diuji Oleh</p>

                    <div class="signature-area"
                        style="height: 80px; display: flex; align-items: center; justify-content: center;">
                        @if ($datas->ttd_uji != null)
                            <img src="{{ $datas->ttd_uji }}" width="60">
                        @else
                            @if (Auth::user()->nik == $datas2->nik_verifikasi)
                                <form action="{{ route('approvals.update', $datas->nik) }}" method="POST">
                                    @csrf
                                    @method('put')

                                    <input type="hidden" name="field" value="ttd_uji">
                                    <input type="hidden" name="name" value="{{ $datas->nama }}">
                                    <input type="hidden" name="nik_ttd" value="{{ Auth::user()->nik }}">
                                    <input type="hidden" name="jabatan"
                                        value="{{ Auth::user()->employee->position->name }}">

                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                        style="font-size: 10px;">
                                        <i class="ri-edit-2-line"></i> Approve
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <hr class="my-2 opacity-25">
                    <p class="small fw-800 mb-0">{{ $datas2->nama_verifikasi ?? 'Psychometrist' }}</p>
                    <p class="small text-muted" style="font-size: 10px;">
                        {{ $datas2->nik_verifikasi ?? 'HR Assessment Team' }}
                    </p>
                    @if (!empty($datas->date_psychometrist))
                        <p style="font-size: 8px;" class="text-muted mb-0">{{ $datas->date_psychometrist }}</p>
                    @endif
                </div>
            </div>

            <div class="col">
                <div class="p-3 border rounded-4 bg-light h-100">
                    <p class="lbl mb-4" style="font-size: 9px;">Diverifikasi Oleh</p>

                    <div class="signature-area"
                        style="height: 80px; display: flex; align-items: center; justify-content: center;">
                        @if ($datas->ttd_user != null)
                            <img src="{{ $datas->ttd_user }}" width="60">
                        @else
                            @if (Auth::user()->nik == $datas2->nik_user)
                                <form action="{{ route('approvals.update', $datas->nik) }}" method="POST">
                                    @csrf
                                    @method('put')

                                    <input type="hidden" name="field" value="ttd_user">
                                    <input type="hidden" name="name" value="{{ $datas->nama }}">
                                    <input type="hidden" name="nik_ttd" value="{{ Auth::user()->nik }}">
                                    <input type="hidden" name="jabatan"
                                        value="{{ Auth::user()->employee->position->name }}">

                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                        style="font-size: 10px;">
                                        <i class="ri-edit-2-line"></i> Approve
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <hr class="my-2 opacity-25">
                    <p class="small fw-800 mb-0">{{ $datas2->nama_user ?? 'HR Officer' }}</p>
                    <p class="small text-muted" style="font-size: 10px;">{{ $datas2->nik_user ?? 'Verification Dept.' }}
                    </p>
                </div>
            </div>

            <div class="col">
                <div class="p-3 border rounded-4 bg-light h-100">
                    <p class="lbl mb-4" style="font-size: 9px;">Diperiksa Oleh</p>

                    <div class="signature-area"
                        style="height: 80px; display: flex; align-items: center; justify-content: center;">
                        @if ($datas->ttd_periksa != null)
                            <img src="{{ $datas->ttd_periksa }}" width="60">
                        @else
                            @if (Auth::user()->nik == $datas2->nik_pemeriksa)
                                <form action="{{ route('approvals.update', $datas->nik) }}" method="POST">
                                    @csrf
                                    @method('put')

                                    <input type="hidden" name="field" value="ttd_periksa">
                                    <input type="hidden" name="name" value="{{ $datas->nama }}">
                                    <input type="hidden" name="nik_ttd" value="{{ Auth::user()->nik }}">
                                    <input type="hidden" name="jabatan"
                                        value="{{ Auth::user()->employee->position->name }}">

                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                        style="font-size: 10px;">
                                        <i class="ri-edit-2-line"></i> Approve
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <hr class="my-2 opacity-25">
                    <p class="small fw-800 mb-0">{{ $datas2->nama_pemeriksa ?? 'HR Manager' }}</p>
                    <p class="small text-muted" style="font-size: 10px;">
                        {{ $datas2->nik_pemeriksa ?? 'People & Culture' }}</p>
                </div>
            </div>

            <div class="col">
                <div class="p-3 border rounded-4 bg-light h-100">
                    <p class="lbl mb-4" style="font-size: 9px;">Diketahui Oleh</p>

                    <div class="signature-area"
                        style="height: 80px; display: flex; align-items: center; justify-content: center;">
                        @if ($datas->ttd_ketahui != null)
                            <img src="{{ $datas->ttd_ketahui }}" width="60">
                        @else
                            @if (Auth::user()->nik == 'FRP - 0002')
                                <form action="{{ route('approvals.update', $datas->nik) }}" method="POST">
                                    @csrf
                                    @method('put')

                                    <input type="hidden" name="field" value="ttd_ketahui">
                                    <input type="hidden" name="name" value="{{ $datas->nama }}">
                                    <input type="hidden" name="nik_ttd" value="{{ Auth::user()->nik }}">
                                    <input type="hidden" name="jabatan"
                                        value="{{ Auth::user()->employee->position->name }}">

                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                        style="font-size: 10px;">
                                        <i class="ri-edit-2-line"></i> Approve
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <hr class="my-2 opacity-25">
                    <p class="small fw-800 mb-0">LINDA S.T.</p>
                    <p class="small text-muted" style="font-size: 10px;">Wakil Direktur</p>
                </div>
            </div>

            <div class="col">
                <div class="p-3 border rounded-4 bg-light h-100">
                    <p class="lbl mb-4" style="font-size: 9px;">Disetujui Oleh</p>

                    <div class="signature-area"
                        style="height: 80px; display: flex; align-items: center; justify-content: center;">
                        @if ($datas->ttd_setujui != null)
                            <img src="{{ $datas->ttd_setujui }}" width="60">
                        @else
                            @if (Auth::user()->nik == 'FRP - 0001')
                                <form action="{{ route('approvals.update', $datas->nik) }}" method="POST">
                                    @csrf
                                    @method('put')

                                    <input type="hidden" name="field" value="ttd_setujui">
                                    <input type="hidden" name="name" value="{{ $datas->nama }}">
                                    <input type="hidden" name="nik_ttd" value="{{ Auth::user()->nik }}">
                                    <input type="hidden" name="jabatan"
                                        value="{{ Auth::user()->employee->position->name }}">

                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                        style="font-size: 10px;">
                                        <i class="ri-edit-2-line"></i> Approve
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <hr class="my-2 opacity-25">
                    <p class="small fw-800 mb-0">KAMIN S.T., M. Const.MGT.</p>
                    <p class="small text-muted" style="font-size: 10px;">Direktur</p>
                </div>
            </div>
        </div>
        <div class="mt-4 text-center">
            <p class="small text-muted italic" style="font-size: 11px;">
                <i class="ri-information-line me-1"></i> Dokumen ini dihasilkan secara digital dan sah sebagai laporan
                evaluasi talenta resmi perusahaan.
            </p>
        </div>
    </div>

    </div>
    </main>
@endsection
