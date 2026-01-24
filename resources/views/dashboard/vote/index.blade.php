@extends('dashboard.partials.layouts.master')

@section('title', 'Vote')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Vote')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        .category-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .green-0 {
            background: linear-gradient(135deg, #e8f5ef, #b7e4c7);
        }

        .green-1 {
            background: linear-gradient(135deg, #e6f4f1, #a8dadc);
        }

        .green-2 {
            background: linear-gradient(135deg, #ecfdf5, #86efac);
        }

        .category-card {
            border: 1px solid #a7f3d0;
            transition: all 0.25s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(16, 185, 129, 0.35);
        }

        .category-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #86efac);
        }

        .category-card .hover-text {
            opacity: 0;
            transform: translateY(5px);
            transition: .3s;
        }

        .category-card:hover .hover-text {
            opacity: 1;
            transform: translateY(0);
        }

        .category-card i {
            transition: transform .3s ease;
        }

        .category-card:hover i {
            transform: scale(1.1) rotate(-5deg);
        }

        .category-card {
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.85);
        }

        h5 {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .title-accent {
            display: inline-block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #86efac);
            border-radius: 2px;
        }
    </style>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="container-fluid py-4">


            <div class="mb-4 position-relative">
                <h4 class="fw-semibold mb-1 text-dark">
                    🏆 Daftar Karyawan Terfavorit
                </h4>
                <p class="text-muted mb-2">
                    Pilih karyawan terbaik di setiap kategori
                </p>
                <span class="title-accent"></span>
            </div>

            @php
                $icons = [
                    'bi-person-badge-fill', // KEPALA BAGIAN KANTOR TERFAVORIT
                    'bi-person-lines-fill', // STAFF KANTOR TERFAVORIT
                    'bi-person-check-fill', // KEPALA BP TERFAVORIT
                    'bi-shield-check', // KEPALA QC TERFAVORIT
                    'bi-person-badge-fill', // KEPALA BAGIAN TERFAVORIT
                    'bi-truck', // SUPIR TERFAVORIT
                    'bi-clipboard2-check-fill', // ADMIN & LOGISTIK TERFAVORIT
                    'bi-clipboard-check', // QC TERFAVORIT
                    'bi-gear-fill', // OPERATOR TERFAVORIT
                    'bi-tools', // MEKANIK TERFAVORIT
                    'bi-hammer', // TEKNISI LAS TERFAVORIT
                    'bi-person-fill', // HELPER TERFAVORIT
                ];
            @endphp

            <div class="row">
                @foreach ($categories as $index => $category)
                    <div class="col-sm-4 mb-4">
                        <a href="{{ route('vote.show', $category) }}" class="text-decoration-none text-dark">
                            <div class="card h-100 overflow-hidden category-card green-{{ $index % 3 }}">
                                <div class="card-body position-relative">
                                    <div class="d-flex justify-content-between align-items-start mb-4">
                                        <div>
                                            <p class="text-muted mb-1">Kategori</p>
                                            <h5 class="fw-semibold text-uppercase mb-0">
                                                {{ $category->name }}
                                            </h5>
                                        </div>
                                        <div
                                            class="h-48px w-48px d-flex justify-content-center align-items-center bg-white bg-opacity-70 fs-5 rounded-circle shadow-sm">
                                            <i class="bi {{ $icons[$index] }} text-success"></i>
                                        </div>
                                    </div>
                                    <div class="text-success fw-medium">
                                        Silahkan Pilih →
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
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
@endsection
