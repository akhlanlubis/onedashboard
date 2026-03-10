@extends('dashboard.partials.layouts.master')

@section('title', 'E-Voting - Farika Riau Perkasa')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'E-Voting')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --p-green: #10b981;
            --s-green: #059669;
            --glass: rgba(255, 255, 255, 0.9);
        }

        body {
            background: #0f172a;
            /* Dark Mode base untuk efek partikel yang lebih 'Wah' */
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ===== PARTICLE CANVAS ===== */
        #particle-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .main-wrapper {
            position: relative;
            z-index: 1;
            padding: 4rem 4%;
        }

        /* ===== ULTRA HEADER ===== */
        .hero-box {
            text-align: center;
            margin-bottom: 5rem;
        }

        .hero-box h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            color: #000;
            letter-spacing: -2px;
            line-height: 1;
        }

        .hero-box h1 span {
            background: linear-gradient(to right, #34d399, #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ===== LUXURY GRID & CARD ===== */
        .vote-item {
            perspective: 1000px;
            text-decoration: none !important;
        }

        .luxury-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border-radius: 40px;
            padding: 3rem 2.5rem;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Hover State */
        .vote-item:hover .luxury-card {
            transform: translateY(-20px) rotateX(10deg) rotateY(5deg);
            background: #ffffff;
            box-shadow: 0 40px 80px rgba(16, 185, 129, 0.25);
            border: 1px solid var(--p-green);
        }

        /* Floating Icon */
        .icon-sphere {
            width: 80px;
            height: 80px;
            background: #f0fdf4;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--p-green);
            margin-bottom: 2.5rem;
            transition: all 0.6s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .vote-item:hover .icon-sphere {
            background: var(--p-green);
            color: white;
            transform: scale(1.1) rotate(15deg);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.4);
        }

        .cat-title {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1.6rem;
            color: #0f172a;
            margin-bottom: 2rem;
            line-height: 1.3;
        }

        /* Interactive CTA */
        .cta-button {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 0.9rem;
            color: var(--p-green);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .cta-button i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .vote-item:hover .cta-button i {
            transform: translateX(10px) scale(1.2);
        }

        /* Decoration */
        .card-bg-number {
            position: absolute;
            top: -20px;
            right: -10px;
            font-size: 10rem;
            font-weight: 900;
            color: #000;
            opacity: 0.03;
            z-index: -1;
            font-family: 'Syne';
        }

        /* Card style khusus untuk yang sudah di-vote */
        .voted-card {
            border: 1px solid rgba(16, 185, 129, 0.5) !important;
            background: rgba(240, 253, 244, 0.8) !important;
            /* Hijau sangat muda */
        }

        .voted-card .icon-sphere {
            background: var(--p-green) !important;
            color: white !important;
        }

        .badge-voted {
            background: var(--p-green) !important;
            color: white !important;
            border: none !important;
        }

        /* Mematikan interaksi hover yang berlebihan jika sudah voted (opsional) */
        .voted-item:hover .luxury-card {
            transform: translateY(-5px) !important;
            /* Sedikit saja */
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.2) !important;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-reveal {
            animation: fadeIn 1s cubic-bezier(0.19, 1, 0.22, 1) forwards;
            opacity: 0;
        }
    </style>
@endsection

@section('content')
    <canvas id="particle-canvas"></canvas>

    <div class="main-wrapper">

        <div class="hero-box animate-reveal">
            <p class="text-success fw-bold mb-2" style="letter-spacing: 4px;">E-Voting System 2026</p>
            <h1>The Great <span>Selection</span></h1>
            <p class="text-dark opacity-50 fs-5 mt-3">Setiap suara Anda adalah langkah besar untuk menghargai dedikasi dan
                inovasi di lingkungan kerja kita.</p>
        </div>

        @php
            $icons = [
                'bi-lightning-charge-fill',
                'bi-shield-fill-check',
                'bi-gem',
                'bi-rocket-takeoff-fill',
                'bi-award-fill',
                'bi-heart-fill',
                'bi-star-fill',
                'bi-patch-check-fill',
                'bi-gear-wide-connected',
                'bi-palette-fill',
                'bi-briefcase-fill',
                'bi-people-fill',
            ];
        @endphp

        <div class="row g-5">
            @foreach ($categories as $index => $category)
                @php
                    $hasVoted = \App\Models\Vote::where('user_id', Auth::id())
                        ->where('voting_category_id', $category->id)
                        ->exists();
                @endphp

                <div class="col-xxl-3 col-xl-4 col-md-6 animate-reveal" style="animation-delay: {{ $index * 0.1 }}s">
                    <a href="{{ route('vote.show', $category) }}" class="vote-item">
                        <div class="luxury-card">
                            <div class="d-flex justify-content-between">
                                <div class="icon-sphere">
                                    <i class="bi {{ $icons[$index] ?? 'bi-stars' }}"></i>
                                </div>
                                <div class="text-end">
                                    @if ($hasVoted)
                                        <span
                                            class="badge bg-white text-success px-3 py-2 rounded-pill border border-success">Sudah
                                            Vote</span>
                                    @else
                                        <span
                                            class="badge bg-white text-warning px-3 py-2 rounded-pill border border-warning">Belum
                                            Vote</span>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body-content">
                                <p class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing: 2px;">
                                    Official Category</p>
                                <h2 class="cat-title">{{ $category->name }}</h2>
                            </div>

                            <div class="cta-button">
                                Start Voting <i class="bi bi-chevron-right"></i>
                            </div>

                            <div class="card-bg-number">{{ $index + 1 }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    </main>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // PARTICLE SYSTEM SCRIPT
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];

        function initCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 0.1;
                this.speedX = Math.random() * 0.5 - 0.25;
                this.speedY = Math.random() * 0.5 - 0.25;
                this.color = 'rgba(16, 185, 129, ' + (Math.random() * 0.3) + ')';
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x > canvas.width) this.x = 0;
                if (this.x < 0) this.x = canvas.width;
                if (this.y > canvas.height) this.y = 0;
                if (this.y < 0) this.y = canvas.height;
            }
            draw() {
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function createParticles() {
            for (let i = 0; i < 100; i++) {
                particles.push(new Particle());
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animate);
        }

        window.addEventListener('resize', initCanvas);
        initCanvas();
        createParticles();
        animate();
    </script>
@endsection
