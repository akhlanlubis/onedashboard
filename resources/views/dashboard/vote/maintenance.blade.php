<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We're Cooking Something New | Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f0f0f;
            --accent-color: #4f46e5; /* Neon Lime - sangat Gen Z */
            --glass-bg: rgba(255, 255, 255, 0.03);
        }

        body {
            background-color: var(--bg-color);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
        }

        /* Background Glow Effect */
        .glow {
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--accent-color);
            filter: blur(150px);
            border-radius: 50%;
            opacity: 0.15;
            z-index: -1;
            animation: move 10s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-50%, -50%); }
            to { transform: translate(50%, 50%); }
        }

        .maintenance-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-size: 3.5rem;
            line-height: 1;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .highlight {
            color: var(--accent-color);
            font-style: italic;
        }

        p {
            font-size: 1.1rem;
            color: #a0a0a0;
            margin-bottom: 2rem;
        }

        .btn-custom {
            background-color: var(--accent-color);
            color: #ffffff;
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
            border: none;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            background-color: #ffffff;
            color: var(--accent-color);
        }

        .social-links a {
            color: #555;
            margin: 0 10px;
            text-decoration: none;
            transition: 0.3s;
        }

        .social-links a:hover {
            color: var(--accent-color);
        }
    </style>
</head>
<body>

    <div class="glow"></div>

    <div class="container d-flex justify-content-center">
        <div class="maintenance-card mx-3">
            <span class="badge rounded-pill mb-3" style="border: 1px solid var(--accent-color); color: var(--accent-color);">BRB, Bestie!</span>
            <h1>We're <span class="highlight">Cooking</span> Something New.</h1>
            <p>Sabar ya, kita lagi upgrade pengalaman vote kamu biar makin sat-set dan estetik. Gak bakal lama kok!</p>
            
            <div class="mb-4">
                <button class="btn btn-custom" onclick="history.back()">Kembali</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>