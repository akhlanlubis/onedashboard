@extends('dashboard.partials.layouts.master')

@section('title', 'Vote')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Vote')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
@endsection

@section('content')
    <div id="layout-wrapper">
        <div class="container-fluid py-4">
            <div class="mb-3">
                <a href="{{ route('vote.report') }}" class="btn btn-outline-secondary btn-xl">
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
    <span class="badge bg-primary mb-2">
        🗳 {{ $user->total_vote }} Vote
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

@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
@endsection
