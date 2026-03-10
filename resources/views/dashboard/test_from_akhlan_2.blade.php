@extends('dashboard.partials.layouts.master')

@section('title', 'View Pengajuan Kenaikan Jabatan | FabKin Admin')
@section('title-sub', 'View Pengajuan Kenaikan Jabatan')
@section('pagetitle', 'Pengajuan Karyawan Naik Jabatan')

@section('css')
<style>
    body {
        background-color: #f0f2f5;
    }

    .section {
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    /* Timeline Jenjang Karir */
    .career-timeline {
        position: relative;
        padding-left: 40px;
        margin-top: 20px;
    }
    .career-timeline::before {
        content: '';
        position: absolute;
        left: 16px;
        top: 0;
        bottom: 0;
        width: 4px;
        background-color: #007bff;
        border-radius: 2px;
    }
    .career-step {
        position: relative;
        margin-bottom: 30px;
    }
    .career-step:last-child {
        margin-bottom: 0;
    }
    .career-step .dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        position: absolute;
        left: 8px;
        top: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #fff;
    }
    .career-step .content {
        margin-left: 40px;
    }
    .career-step .level {
        font-weight: bold;
        font-size: 16px;
        margin-bottom: 3px;
    }
    .career-step .review {
        font-size: 14px;
        color: #495057;
    }

    /* Status Colors */
    .approved .dot {
        background-color: #28a745;
    }
    .approved .level {
        color: #28a745;
    }
    .locked .dot {
        background-color: #6c757d;
    }
    .locked .level {
        color: #6c757d;
    }

    /* Card Persetujuan Terpisah */
    .approval-card {
        max-width: 320px;
        margin: 40px auto 0;
        text-align: center;
        padding: 20px;
        border-radius: 12px;
        background: #e6ffed;
        border: 1px solid #28a745;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .approval-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: #28a745;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 15px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .approval-text {
        font-weight: bold;
        font-size: 18px;
        color: #28a745;
        margin-bottom: 5px;
    }
    .approval-review {
        font-size: 14px;
        color: #333;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Kiri: Detail Pemohon -->
        <div class="col-lg-7">
            <div class="section">
                <h3>Informasi Pemohon</h3>
                <p><strong>Nama Pemohon:</strong> Prof. Melvina Fadel DVM</p>
                <p><strong>Jabatan Pemohon:</strong> Kasi IT</p>
                <p><strong>Departemen:</strong> IT</p>
                <p><strong>Posisi:</strong> Staff Programmer</p>
                <p><strong>Jumlah Karyawan:</strong> 3</p>
                <p><strong>Status Karyawan:</strong> Kontrak</p>
                <p><strong>Lokasi:</strong> Kantor</p>
            </div>

            <div class="section">
                <h3>Detail Pengajuan</h3>
                <p><strong>Tanggal Pengajuan:</strong> 2025-11-01</p>
                <p><strong>Tanggal Dibutuhkan:</strong> 2025-11-21</p>
                <p><strong>Alasan:</strong> Pekerjaan semakin bertambah</p>
                <p><strong>Pendidikan Minimal:</strong> S1</p>
                <p><strong>Usia:</strong> 20-30</p>
                <p><strong>Jenis Kelamin:</strong> L</p>
                <p><strong>Catatan Tambahan:</strong> - menguasai php - python - css</p>
            </div>
        </div>

        <!-- Kanan: Career Timeline -->
        <div class="col-lg-5">
            <div class="section">
                <h3>Jenjang Karir</h3>
                <div class="career-timeline">
                    <!-- Staff IT: approved -->
                    <div class="career-step approved">
                        <div class="dot"></div>
                        <div class="content">
                            <div class="level">Staff IT</div>
                            <div class="review">Mulai bekerja dan menyesuaikan diri dengan tim.</div>
                        </div>
                    </div>

                    <!-- Supervisor: approved -->
                    <div class="career-step approved">
                        <div class="dot"></div>
                        <div class="content">
                            <div class="level">Supervisor</div>
                            <div class="review">Mampu memimpin tim kecil dan mencapai target.</div>
                        </div>
                    </div>

                    <!-- Kasi IT: approved -->
                    <div class="career-step approved">
                        <div class="dot">&#10003;</div>
                        <div class="content">
                            <div class="level">Kasi IT</div>
                            <div class="review">Menangani pekerjaan IT dengan baik dan layak naik jabatan.</div>
                        </div>
                    </div>

                    <!-- Manajer IT: locked -->
                    <div class="career-step locked">
                        <div class="dot"></div>
                        <div class="content">
                            <div class="level">Manajer IT</div>
                            <div class="review">Menunggu persetujuan manajemen.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card persetujuan terpisah -->
            <div class="approval-card">
                <div class="approval-icon">&#10003;</div>
                <div class="approval-text">Diterima</div>
                <div class="approval-review">Disetujui oleh Manajer IT pada 01/11/2025</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="assets/libs/apexcharts/apexcharts.min.js"></script>
<script src="assets/js/app/academy-user-instructor.init.js"></script>
<script type="module" src="assets/js/app.js"></script>
@endsection