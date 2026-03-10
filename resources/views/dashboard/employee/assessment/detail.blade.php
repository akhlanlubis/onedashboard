@extends('dashboard.partials.layouts.master')

@section('title', 'Detail Penilaian')

@section('content')

    <style>
        /* ===== HEADER KARYAWAN ===== */
        .employee-photo {
            width: 150px;
            height: 150px;
            border-radius: 100%;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: 4px solid #fff;
        }

        .emp-info h4 {
            font-weight: 700;
            font-size: 20px;
            color: #4a5568;
        }

        .emp-info h5 {
            font-weight: 700;
            font-size: 24px;
            background: linear-gradient(45deg, #4e73df, #1cc88a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .emp-detail p {
            margin-bottom: 6px;
            font-size: 15px;
        }

        /* ===== MODERN CARD ===== */
        .modern-card {
            border: none;
            border-radius: 20px;
            padding: 30px;
            background: #ffffff;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        /* ===== TABS CUSTOM ===== */
        .custom-tabs .nav-link {
            background: #f1f5f9;
            color: #475569;
            padding: 12px 20px;
            margin-right: 5px;
            font-weight: 600;
            border-radius: 10px 10px 0 0;
            transition: 0.25s ease;
        }

        .custom-tabs .nav-link:hover {
            background: #e2e8f0;
            color: #111;
        }

        .custom-tabs .nav-link.active {
            background: linear-gradient(45deg, #4e73df, #1cc88a);
            color: #fff !important;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }

        /* ===== INPUT STYLING ===== */
        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #cbd5e0;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 8px rgba(78, 115, 223, 0.4);
        }

        /* BUTTON */
        .btn-primary {
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            background: linear-gradient(45deg, #4e73df, #1cc88a) !important;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
            transition: 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }
    </style>

    <div class="container mt-4 mb-4">

        <a href="{{ route('assessment.index', encrypt(Auth::user()->nik)) }}" class="btn btn-secondary mb-3">
            &larr; Kembali
        </a>

        <div class="modern-card">

            {{-- ===== HEADER KARYAWAN ===== --}}
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    @if ($employee->user->avatar)
                        <img src="{{ asset('storage/' . $employee->user->avatar) }}" class="employee-photo">
                    @else
                        <img src="{{ asset('assets/images/logo.png') }}" class="employee-photo">
                    @endif
                </div>

                <div class="col-md-9 emp-info">
                    <h4 class="mb-1">NIK: {{ $employee->user->nik }}</h4>
                    <h5 class="mb-2">{{ $employee->user->name ?? '-' }}</h5>

                    <div class="emp-detail mt-2">
                        <p><b>Jabatan:</b> {{ $employee->JABATAN }}</p>
                        <p><b>Bagian:</b> {{ $employee->BAGIAN }}</p>
                        <p><b>Tgl Masuk:</b> {{ $employee->TGLMASUKKARYAWAN }}</p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- ===== TABS PENILAIAN ===== --}}
            <ul class="nav nav-tabs custom-tabs" id="assessmentTabs" role="tablist">
                @foreach ($indikatorSubjektif as $key => $ind)
                    <li class="nav-item">
                        <button class="nav-link {{ $key == 0 ? 'active' : '' }}" id="tab-{{ $ind->kode }}"
                            data-bs-toggle="tab" data-bs-target="#{{ $ind->kode }}" type="button">
                            {{ $ind->nama }} (Subjektif)
                        </button>
                    </li>
                @endforeach

                @foreach ($indikatorObjektif as $key => $ind)
                    <li class="nav-item">
                        <button class="nav-link {{ $indikatorSubjektif->count() == 0 && $key == 0 ? 'active' : '' }}"
                            id="tab-{{ $ind->kode }}" data-bs-toggle="tab" data-bs-target="#{{ $ind->kode }}"
                            type="button">
                            {{ $ind->nama }} (Objektif)
                        </button>
                    </li>
                @endforeach

            </ul>

            <div class="tab-content mt-4">

                {{-- TAB: SUBJEKTIF --}}
                @foreach ($indikatorSubjektif as $key => $ind)
                    <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}" id="{{ $ind->kode }}"
                        role="tabpanel">

                        @php $nilai = $penilaian[$ind->kode] ?? null; @endphp

                        @if ($nilai)
                            <h5 class="fw-bold mb-3">{{ $ind->nama }}</h5>

                            <div class="p-3 bg-light rounded">
                                <p><b>Nilai:</b> {{ $nilai->NILAI }}</p>
                                <p><b>Catatan:</b> {{ empty($nilai->CATATAN) ? '-' : $nilai->CATATAN }}</p>
                            </div>
                        @else
                            <form action="{{ route('assessment.save') }}" method="POST">
                                @csrf

                                <h5 class="fw-bold mb-3">{{ $ind->nama }}</h5>

                                <input type="hidden" name="NIK" value="{{ $employee->user->nik }}">
                                <input type="hidden" name="NIKPENILAI" value="{{ Auth::user()->nik }}">
                                <input type="hidden" name="JENIS" value="{{ $ind->kode }}">
                                <input type="hidden" name="BULAN" value="{{ now()->subMonth()->format('Y-m-d') }}">
                                <input type="hidden" name="TIPEPENILAI" value="{{ $tipePenilai }}">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nilai</label>
                                    <input type="number" name="NILAI" class="form-control" required
                                        oninput="if(this.value>100)this.value=100;if(this.value<1)this.value=1;">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Catatan</label>
                                    <textarea name="CATATAN" class="form-control" rows="5"></textarea>
                                </div>

                                <button class="btn btn-primary mt-3">Simpan Penilaian</button>
                            </form>
                        @endif

                    </div>
                @endforeach

                {{-- TAB: OBJEKTIF --}}
                @foreach ($indikatorObjektif as $key => $ind)
                    {{-- tab pertama objektif aktif hanya kalau tidak ada subjektif --}}
                    <div class="tab-pane fade {{ $indikatorSubjektif->count() == 0 && $key == 0 ? 'show active' : '' }}"
                        id="{{ $ind->kode }}" role="tabpanel">

                        @php $nilai = $penilaian[$ind->kode] ?? null; @endphp

                        @if ($nilai)
                            <h5 class="fw-bold mb-3">{{ $ind->nama }}</h5>

                            <div class="p-3 bg-light rounded">
                                <p><b>Nilai:</b> {{ $nilai->NILAI }}</p>
                                <p><b>Catatan:</b> {{ empty($nilai->CATATAN) ? '-' : $nilai->CATATAN }}</p>
                            </div>
                        @else
                            <form action="{{ route('assessment.save') }}" method="POST">
                                @csrf

                                <h5 class="fw-bold mb-3">{{ $ind->nama }}</h5>

                                <input type="hidden" name="NIK" value="{{ $employee->user->nik }}">
                                <input type="hidden" name="NIKPENILAI" value="{{ Auth::user()->nik }}">
                                <input type="hidden" name="JENIS" value="{{ $ind->kode }}">
                                <input type="hidden" name="BULAN" value="{{ now()->subMonth()->format('Y-m-d') }}">
                                <input type="hidden" name="TIPEPENILAI" value="{{ $tipePenilai }}">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nilai</label>
                                    <input type="number" name="NILAI" class="form-control" required
                                        oninput="if(this.value>100)this.value=100;if(this.value<1)this.value=1;">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Catatan</label>
                                    <textarea name="CATATAN" class="form-control" rows="5"></textarea>
                                </div>

                                <button class="btn btn-primary mt-3">Simpan Penilaian</button>
                            </form>
                        @endif

                    </div>
                @endforeach
            </div>
        </div>
    </div>
    </main>
@endsection
