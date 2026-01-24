<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Status Lamaran Anda</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .header {
            color: #fff;
            padding: 25px;
            text-align: center;
        }

        .header img {
            width: 80px;
            margin-bottom: 10px;
        }

        .content {
            padding: 30px;
            color: #333;
        }

        .content h2 {
            margin-top: 0;
        }

        .content p {
            font-size: 15px;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            padding: 12px 25px;
            color: #fff !important;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            font-weight: 600;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: #999;
            background-color: #f9f9f9;
            border-top: 1px solid #eee;
        }

        /* Warna status */
        .status-lolos_berkas {
            background-color: #0d6efd;
        }

        /* Biru */
        .status-undangan_tes {
            background-color: #17a2b8;
        }

        /* Biru Muda */
        .status-lolos_kelayakan {
            background-color: #28a745;
        }

        .tes-kerja {
            background-color: #28a745;
        }

        /* Hijau */
        .status-diterima {
            background-color: #198754;
        }

        /* Hijau tua */
        .status-ditolak {
            background-color: #dc3545;
        }

        /* Merah */
        .status-default {
            background-color: #6c757d;
        }

        .undangan_tanda_tangan_kontrak {
            background-color: #17a2b8;
        }
    </style>
</head>

<body>

    @php
        // Tentukan warna header berdasarkan status
        switch ($status) {
            case 'lolos_verifikasi_berkas':
                $headerClass = 'status-lolos_berkas';
                $judul = 'Selamat! Anda Lolos Tahap Psikotest';
                $pesan =
                    'Anda telah lolos tahap Psikotest. Berikut ini adalah jadwal wawancara Anda dengan tim HRD kami.';
                $warnaTombol = '#0d6efd';
                break;

            case 'kirim_undangan_tes':
                $headerClass = 'status-undangan_tes';
                $judul = 'Undangan Tes Seleksi PT. Farika Riau Perkasa';
                $pesan =
                    'Selamat! Anda lolos verifikasi berkas. Selanjutnya Anda diundang untuk mengikuti tes seleksi berikutnya di PT. Farika Riau Perkasa. Silakan ikuti instruksi yang tertera di bawah ini.';
                $warnaTombol = '#17a2b8';
                break;

            case 'lolos_test_kelayakan':
                $headerClass = 'status-lolos_kelayakan';
                $judul = 'Selamat! Anda Lolos Tes Kelayakan';
                $pesan = 'Anda berhasil lolos tes kelayakan. Silakan menunggu undangan untuk tahap selanjutnya.';
                $warnaTombol = '#28a745';
                break;

            case 'lolos_test_wawancara':
                $headerClass = 'status-diterima';
                $judul = 'Selamat! Anda Diterima di PT. Farika Riau Perkasa🎉';
                $pesan =
                    'Kami dengan bangga mengumumkan bahwa Anda telah diterima. Tim HRD akan menghubungi Anda untuk langkah selanjutnya.';
                $warnaTombol = '#198754';
                break;

            case 'rejected':
                $headerClass = 'status-ditolak';
                $judul = 'Terima Kasih, Namun Anda Belum Lulus Kali Ini 😔';
                $pesan =
                    $data['notes'] .
                    ' Kami menghargai waktu dan usaha Anda. Walau belum berhasil kali ini, kami harap Anda tetap semangat dan mencoba kembali di masa depan.';
                $warnaTombol = '#dc3545';
                break;

            case 'approved':
                $headerClass = 'approved';
                $judul = 'Selamat! Anda Diterima di PT. Farika Riau Perkasa🎉';
                $pesan =
                    'Kami dengan bangga mengumumkan bahwa Anda telah diterima. Silahkan ikuti petunjuk di bawah ini.';
                $warnaTombol = '#198754';
                break;

            case 'tes_kerja':
                $headerClass = 'tes-kerja';
                $judul = 'Selamat! Anda Lolos ke Tahap Tes Kerja';
                $pesan = 'Anda berhasil lolos ke tahap tes kerja. Silakan ikuti petunjuk di bawah ini.';
                $warnaTombol = '#28a745';
                break;

            case 'undangan_tanda_tangan_kontrak':
                $headerClass = 'undangan_tanda_tangan_kontrak';
                $judul = 'Undangan Tanda Tangan Kontrak PT. Farika Riau Perkasa';
                $pesan =
                    'Selamat! Anda Lolos Seluruh Tahapan Seleksi dan diundang untuk menandatangani kontrak kerja di PT. Farika Riau Perkasa. Silakan ikuti instruksi yang tertera di bawah ini.';
                $warnaTombol = '#17a2b8';
                break;

            default:
                $headerClass = 'status-default';
                $judul = 'Status Lamaran Anda Sedang Diproses';
                $pesan =
                    'Lamaran Anda masih dalam tahap evaluasi. Kami akan menghubungi Anda segera setelah ada hasil.';
                $warnaTombol = '#6c757d';
                break;
        }
    @endphp

    <div class="email-container">
        <div class="header {{ $headerClass }}">
            <img src="http://113.212.117.252:8081/img/frp.jpg" alt="Logo PT. Farika Riau Perkasa">
            <h1>PT. Farika Riau Perkasa</h1>
        </div>

        <div class="content">
            <h2>{{ $judul }}</h2>
            <p>Halo <strong>{{ $applicant->user->name }}</strong>,</p>
            <p>{{ $pesan }}</p>

            @if ($status === 'lolos_verifikasi_berkas')
                <hr>
                <h3>📅 Jadwal Wawancara Anda</h3>
                <p>
                    <strong>Jenis:</strong> {{ ucfirst($applicant->interview_type) }}<br>
                    <strong>Tanggal & Waktu:</strong>
                    {{ \Carbon\Carbon::parse($applicant->interview_schedule)->translatedFormat('l, d F Y H:i') }}
                    WIB<br>
                    @if ($applicant->interview_type === 'online' && $applicant->zoom_link)
                        <strong>Link Zoom:</strong>
                        <a href="{{ $applicant->zoom_link }}">{{ $applicant->zoom_link }}</a><br>
                    @elseif ($applicant->interview_type === 'offline' && $applicant->interview_location)
                        <strong>Lokasi:</strong> {{ $applicant->interview_location }}<br>
                    @endif
                </p>
                <p>Harap hadir tepat waktu dan mempersiapkan diri dengan baik.</p>
            @endif

            @if ($status === 'kirim_undangan_tes')
                <hr>
                <h3>📌 Informasi Tes Seleksi & Akun Login</h3>
                <p>
                    <strong>Tanggal Pelaksanaan:</strong>
                    {{ \Carbon\Carbon::parse($data['schedule'])->format('d F Y | H:i') }} <br>
                    <strong>Catatan:</strong> {{ $data['notes'] ? ucfirst($data['notes']) : '-' }} <br>
                    <strong>Username:</strong> {{ $applicant->user->name }} <br>
                    <strong>Password:</strong> password
                </p>

                <p>
                    Silakan hadir di Kantor PT. Farika Riau Perkasa pada tanggal dan waktu yang telah ditentukan untuk
                    mengikuti proses tes kerja.
                    Mohon datang tepat waktu dan membawa dokumen yang diperlukan apabila diminta pada catatan.
                </p>
            @endif

            @if ($status === 'approved')
                <hr>
                <h3>📝 Informasi Tanda Tangan Kontrak</h3>
                <p>
                    <strong>Tanggal:</strong> {{ $data['schedule'] }}<br>
                    <strong>Catatan:</strong> {{ $data['notes'] ?? '-' }}<br>
                </p>
            @endif

            @if ($status === 'tes_kerja')
                <hr>
                <h3>🧾 Informasi Tes Kerja</h3>
                <p>
                    <strong>Tanggal
                        Mulai:</strong>{{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('l, d F Y H:i') }}<br>
                    <strong>Tanggal Selesai:</strong>
                    {{ \Carbon\Carbon::parse($data['end_date'])->translatedFormat('l, d F Y H:i') }}<br>
                    <strong>Tempat:</strong> {{ $data['location'] }}<br>
                    <strong>Catatan:</strong> {{ $data['notes'] ?? '-' }}<br>
                </p>
                <p>
                    ⏰ Harap hadir 15 menit sebelum jadwal dimulai.
                </p>
            @endif

            @if ($status === 'undangan_tanda_tangan_kontrak')
                <hr>
                <h3>📝 Informasi Tanda Tangan Kontrak</h3>
                <p>
                    <strong>Tanggal:</strong> {{ $data['schedule'] }}<br>
                    <strong>Lokasi:</strong> {{ $data['location'] }}<br>
                    <strong>Catatan:</strong> {{ $data['notes'] ?? '-' }}<br>
                </p>
            @endif

            <a href="http://localhost:8000/login" class="button" style="background-color: {{ $warnaTombol }}">
                Lihat Detail Lamaran
            </a>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} PT. Farika Riau Perkasa. Semua hak cipta dilindungi.<br>
            Email ini dikirim otomatis oleh sistem HRD.
        </div>
    </div>

</body>

</html>
