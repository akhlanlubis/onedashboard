<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Akun HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #109c3d, #052d33);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .card {
            background-color: #ffffff20;
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 400px;
        }

        .card h1 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .btn-contact {
            background-color: #fff;
            color: #109c3d;
            font-weight: 500;
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-contact:hover {
            background-color: #109c3d;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="card">
        <h1 class="text-white">Akun Anda Masih di Tahap HR</h1>
        <p class="text-white">Silakan hubungi pihak HR untuk informasi lebih lanjut.</p>
        <a href="mailto:hr@example.com" class="btn btn-contact mt-3">Hubungi HR</a>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-white">
            @csrf
            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-1"></i> Sign Out</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
