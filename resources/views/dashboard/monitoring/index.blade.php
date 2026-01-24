@extends('dashboard.partials.layouts.master')

@section('title', 'PT. Farika Riau Perkasa')
@section('title-sub', 'PT. Farika Riau Perkasa')
@section('pagetitle', 'PT. Farika Riau Perkasa')

@php
    $cctvs = [
        [
            'title' => 'CCTV Bagian Precast',
            'hls' => '/hls/live1.m3u8',
        ],
        [
            'title' => 'CCTV Bagian Timbangan',
            'hls' => '/hls/live2.m3u8',
        ],
        [
            'title' => 'CCTV Bagian Luar',
            'hls' => '/hls/live3.m3u8',
        ],
        [
            'title' => 'CCTV Bagian Luar 2',
            'hls' => '/hls/live4.m3u8',
        ],
        [
            'title' => 'CCTV Bagian Luar 3',
            'hls' => '/hls/live5.m3u8',
        ],
        [
            'title' => 'CCTV Bagian Ruangan',
            'hls' => '/hls/live6.m3u8',
        ],
    ];
@endphp

@section('content')
    <div id="layout-wrapper">

        {{-- CCTV --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">🎥 LIVE CCTV Kubang</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success">LIVE</span>
                            <a href="#" class="badge bg-primary badge-outline-primary">
                                See All
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($cctvs as $cctv)
                                <div class="col-md-4 col-12">
                                    <h3>{{ $cctv['title'] }}</h3>

                                    <video class="cctv-player" data-src="{{ $cctv['hls'] }}" autoplay muted controls
                                        style="width:100%; height:300px; border-radius:12px; background:#000">
                                    </video>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('js')
    <script src="{{ asset('assets/js/dashboard/academy.init.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!Hls.isSupported()) return;

            document.querySelectorAll('.cctv-player').forEach(video => {
                const src = video.dataset.src;

                const hls = new Hls({
                    lowLatencyMode: true,
                    liveSyncDuration: 1,
                });

                hls.loadSource(src);
                hls.attachMedia(video);

                hls.on(Hls.Events.ERROR, (event, data) => {
                    if (data.fatal) {
                        console.warn('HLS error, reload:', src);
                        hls.destroy();
                        setTimeout(() => location.reload(), 3000);
                    }
                });
            });
        });
    </script>

    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
