@extends('dashboard.partials.layouts.master')

@section('title', 'Detail Attendance')
@section('title-sub', 'Human Resource')
@section('pagetitle', 'Detail Attendance')

@section('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        .enterprise-card {
            background: #ffffff;
        }

        .section-panel {
            padding: 24px;
            border: 1px solid #eef0f3;
            border-radius: 16px;
            background: #fafbfc;
        }

        .section-title {
            font-size: 12px;
            letter-spacing: 1px;
            font-weight: 700;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .data-tile {
            background: #ffffff;
            padding: 16px;
            border-radius: 14px;
            border: 1px solid #edf0f2;
            height: 100%;
        }

        .data-label {
            font-size: 12px;
            color: #6c757d;
            display: block;
            margin-bottom: 4px;
        }

        .data-value {
            font-size: 15px;
            font-weight: 600;
            color: #212529;
        }

        .status-pill {
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pill.success {
            background: #e7f6ec;
            color: #198754;
        }

        .status-pill.warning {
            background: #fff4e5;
            color: #d39e00;
        }

        .status-pill.danger {
            background: #fdecea;
            color: #dc3545;
        }

        .status-pill.neutral {
            background: #eef1f4;
            color: #6c757d;
        }

        .evidence-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 16px;
            border: 1px dashed #dee2e6;
            text-align: center;
        }

        .evidence-img {
            max-width: 100%;
            border-radius: 12px;
            margin-top: 10px;
        }

        .map-box {
            height: 220px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-top: 10px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-xxl-10">

                <div class="card border-0 shadow-sm rounded-4 enterprise-card">

                    {{-- HEADER --}}
                    <div class="px-4 py-4 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="fw-semibold mb-1 text-dark">
                                    Detail Attendance
                                </h4>
                                <small class="text-muted">
                                    Employee Attendance & Work Location Activity
                                </small>
                            </div>
                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                                {{ $attendance->tanggal }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        {{-- SECTION: EMPLOYEE --}}
                        <div class="section-panel mb-4">
                            <h6 class="section-title">
                                EMPLOYEE INFORMATION
                            </h6>

                            <div class="row g-4">
                                @php
                                    $employee = [
                                        'Employee ID (NIK)' => $attendance->nik,
                                        'Full Name' => $attendance->nama,
                                        'Work Status' => $attendance->statuskerja,
                                        'Work Location' => $attendance->lokasi,
                                        'Quantity' => $attendance->jumlah,
                                        'Description' => $attendance->keterangan,
                                    ];
                                @endphp

                                @foreach ($employee as $label => $value)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="data-tile">
                                            <span class="data-label">{{ $label }}</span>
                                            <span class="data-value">{{ $value ?? '-' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- SECTION: ATTENDANCE --}}
                        <div class="section-panel mb-4">
                            <h6 class="section-title">
                                ATTENDANCE DETAILS
                            </h6>

                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="data-tile">
                                        <span class="data-label">Check-in Time</span>
                                        <span class="data-value">{{ $attendance->jammasuk ?? '-' }}</span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="data-tile">
                                        <span class="data-label">Check-out Time</span>
                                        <span class="data-value">{{ $attendance->jampulang ?? '-' }}</span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="data-tile">
                                        <span class="data-label">Late Duration</span>
                                        <span class="data-value">
                                            {{ $attendance->keterlambatan ?? 0 }} Minutes
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="data-tile">

                                        <span class="data-label">Check-in Address</span>
                                        <span class="data-value mb-2 d-block">
                                            {{ $attendance->alamatmasuk ?? '-' }}
                                        </span>

                                        @if ($attendance->latmasuk && $attendance->longmasuk)
                                            <div id="map-masuk" class="map-box"></div>

                                            <small class="text-muted d-block mt-2">
                                                Latitude: {{ $attendance->latmasuk }},
                                                Longitude: {{ $attendance->longmasuk }}.
                                                Mau lihat? klik <a
                                                    href="https://www.google.com/maps?q={{ $attendance->latmasuk }},{{ $attendance->longmasuk }}"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="map-link d-inline-flex align-items-center"><i class="bi bi-geo-alt-fill me-2"></i> disini!</a>
                                            </small>
                                        @else
                                            <div class="text-muted fst-italic">
                                                Location data not available
                                            </div>
                                        @endif

                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="data-tile">

                                        <span class="data-label">Check-out Address</span>
                                        <span class="data-value mb-2 d-block">
                                            {{ $attendance->lokasipulang ?? '-' }}
                                        </span>

                                        @if ($attendance->latpulang && $attendance->longpulang)
                                            <div id="map-pulang" class="map-box"></div>

                                            <small class="text-muted d-block mt-2">
                                                Latitude: {{ $attendance->latpulang }},
                                                Longitude: {{ $attendance->longpulang }}.
                                                Mau lihat? klik <a
                                                    href="https://www.google.com/maps?q={{ $attendance->latpulang }},{{ $attendance->longpulang }}"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="map-link d-inline-flex align-items-center"><i class="bi bi-geo-alt-fill me-2"></i> disini!</a>
                                            </small>
                                        @else
                                            <div class="text-muted fst-italic">
                                                Location data not available
                                            </div>
                                        @endif

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="data-tile">
                                        <span class="data-label">Deduction</span>
                                        <span class="data-value text-danger fw-semibold">
                                            Rp {{ number_format($attendance->pemotongan ?? 0, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="data-tile text-center">
                                        <span class="data-label d-block mb-2">Attendance Status</span>
                                        @if ($attendance->statusabsen == 1)
                                            <span class="status-pill success">Present</span>
                                        @elseif ($attendance->statusabsen == 2)
                                            <span class="status-pill warning">Leave</span>
                                        @elseif ($attendance->statusabsen == 3)
                                            <span class="status-pill danger">Absent</span>
                                        @else
                                            <span class="status-pill neutral">Unknown</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="data-tile">
                                        <span class="data-label">Date</span>
                                        <span class="data-value">{{ $attendance->tanggal ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION: EVIDENCE --}}
                        <div class="section-panel">
                            <h6 class="section-title">
                                ATTENDANCE EVIDENCE
                            </h6>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="evidence-box">
                                        <span class="data-label mb-2">Check-in Photo</span>
                                        @if ($attendance->fotomasuk)
                                            <img src="{{ asset('uploads/absensi/' . $attendance->fotomasuk) }}"
                                                class="evidence-img">
                                        @else
                                            <p class="text-muted fst-italic">No photo available</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="evidence-box">
                                        <span class="data-label mb-2">Check-out Photo</span>
                                        @if ($attendance->fotopulang)
                                            <img src="{{ asset('uploads/absensi/' . $attendance->fotopulang) }}"
                                                class="evidence-img">
                                        @else
                                            <p class="text-muted fst-italic">No photo available</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

    </main>
@endsection

@section('js')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@if (($attendance->latmasuk && $attendance->longmasuk) || ($attendance->latpulang && $attendance->longpulang))
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            @if ($attendance->latmasuk && $attendance->longmasuk)
                const mapMasuk = L.map('map-masuk', {
                        zoomControl: false
                    })
                    .setView([{{ $attendance->latmasuk }}, {{ $attendance->longmasuk }}], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(mapMasuk);

                L.marker([{{ $attendance->latmasuk }}, {{ $attendance->longmasuk }}])
                    .addTo(mapMasuk)
                    .bindPopup("<b>Check-in Location</b>");
            @endif


            @if ($attendance->latpulang && $attendance->longpulang)
                const mapPulang = L.map('map-pulang', {
                        zoomControl: false
                    })
                    .setView([{{ $attendance->latpulang }}, {{ $attendance->longpulang }}], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(mapPulang);

                L.marker([{{ $attendance->latpulang }}, {{ $attendance->longpulang }}])
                    .addTo(mapPulang)
                    .bindPopup("<b>Check-out Location</b>");
            @endif

        });
    </script>
@endif
