@extends('dashboard.partials.layouts.master')

@section('title', 'Index | FabKin Admin & Dashboards Template')
@section('title-sub', 'Academy')
@section('pagetitle', 'Instructor')
@section('content')

    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daftar Karyawan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f0f2f5;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .profile-header {
                text-align: center;
                padding: 30px 20px;
                margin-bottom: 30px;
                background: linear-gradient(to right, #2F4F4F, #556B2F);
                border-radius: 12px;
                color: white;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            }

            .profile-img {
                width: 160px;
                height: 160px;
                border-radius: 50%;
                border: 4px solid #fff;
                object-fit: cover;
                margin-bottom: 15px;
                transition: transform 0.3s;
            }

            .profile-img:hover {
                transform: scale(1.05);
            }

            .card {
                border-radius: 12px;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            }

            #lolos-tab.nav-link {
                background-color: #28a745;
                color: white;
            }

            #lolos-tab.nav-link.active {
                background-color: #218838;
                color: white;
            }

            #tidak-tab.nav-link {
                background-color: #dc3545;
                color: white;
            }

            #tidak-tab.nav-link.active {
                background-color: #b52a37;
                color: white;
            }

            .nav-pills .nav-item {
                margin-right: 8px;
            }

            .nav-pills .nav-link:hover {
                opacity: 0.85;
            }

            /* Daftar karyawan responsive */
            .info-karyawan {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 10px;
                flex: 1;
            }

            .info-karyawan .nama {
                font-weight: 700;
                font-size: 1.1rem;
                color: #333;
                min-width: 200px;
                display: inline-block;
            }

            .info-karyawan small {
                color: #555;
                font-size: 0.9rem;
                white-space: nowrap;
                margin-right: 20px;
                min-width: 120px;
            }

            .card>.btn {
                margin-left: auto;
            }

            /* Responsif untuk mobile */
            @media (max-width: 576px) {
                .info-karyawan {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .info-karyawan .nama {
                    text-align: center;
                    width: 100%;
                }

                .info-karyawan small {
                    display: block;
                    margin-right: 0;
                }

                .card>.btn {
                    align-self: flex-end;
                    margin-top: 10px;
                    margin-left: 0;
                }

                /* Tabel stacked di mobile */
                .table thead {
                    display: none;
                }

                .table,
                .table tbody,
                .table tr,
                .table td {
                    display: block;
                    width: 100%;
                }

                .table tr {
                    margin-bottom: 1rem;
                    border-bottom: 2px solid #ddd;
                }

                .table td {
                    text-align: right;
                    padding-left: 50%;
                    position: relative;
                    border: none;
                    border-bottom: 1px solid #ddd;
                }

                .table td::before {
                    content: attr(data-label);
                    position: absolute;
                    left: 0;
                    width: 50%;
                    padding-left: 15px;
                    font-weight: bold;
                    text-align: left;
                }
            }
        </style>
    </head>

    <body>
        <div class="container my-5">
            <h1 class="mb-4">Daftar Pelamar</h1>
            <div class="card p-4">
                <!-- Tabs -->
                <ul class="nav nav-pills mb-4" id="profileTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class=" nav-link active" id="lolos-tab" data-bs-toggle="tab" data-bs-target="#lolos"
                            type="button">Lolos</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tidak-tab" data-bs-toggle="tab" data-bs-target="#tidak"
                            type="button">Tidak Lolos</button>
                    </li>
                </ul>

                <!-- Konten Tab -->
                <div class="tab-content" id="profileTabContent">

                    <!-- Tab Lolos -->
                    <div class="tab-pane fade show active" id="lolos">
                        <div id="listKaryawan"></div>
                        <div id="profilDetail" style="display:none;">
                            <button class="btn btn-secondary mb-3" onclick="kembali()">← Kembali</button>
                            <div class="profile-header">
                                <img src="https://via.placeholder.com/160" alt="Foto Karyawan" class="profile-img">
                                <h2 id="namaKaryawan">Nama</h2>
                                <span class="badge bg-success" id="golonganKaryawan">K/2</span>
                                <p id="jabatan">Jabatan - Bagian</p>
                            </div>
                            <div class="card p-4">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Nilai</th>
                                                <th>Data</th>
                                                <th>Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody id="isiProfil"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Tidak Lolos -->
                    <div class="tab-pane fade" id="tidak">
                        <div id="listTidakLolos"></div>
                        <div id="profilTidakDetail" style="display:none;">
                            <button class="btn btn-secondary mb-3" onclick="kembaliTidak()">← Kembali</button>
                            <div class="profile-header" style="background: linear-gradient(to right, #8B0000, #A52A2A);">
                                <img src="https://via.placeholder.com/160" alt="Foto Karyawan" class="profile-img">
                                <h2 id="namaTidak">Nama</h2>
                                <span class="badge bg-danger">Tidak Lolos</span>
                                <p id="jabatanTidak">Jabatan - Bagian</p>
                            </div>
                            <div class="card p-4">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Nilai</th>
                                                <th>Data</th>
                                                <th>Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody id="isiTidakProfil"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </main>
    </body>

    </html>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const karyawanLolos = [{
                id: "waryono",
                nama: "Waryono",
                telepon: "081234567890",
                alamat: "Jl. Raya Banyumas No.12",
                lulusan: "SMK Mesin",
                divisi: "Produksi",
                jabatan: "Operator Loader",
                golongan: "BP / Readymix",
                nik: "FRP - 1626"
            },
            {
                id: "sugeng",
                nama: "Sugeng Prabowo",
                telepon: "081234567890",
                alamat: "Jl. Raya Banyumas No.12",
                lulusan: "SMK Mesin",
                divisi: "Produksi",
                jabatan: "Operator Mixer",
                golongan: "BP / Readymix",
                nik: "FRP - 1789"
            }
        ];

        const karyawanTidakLolos = [{
                id: "supriyadi",
                nama: "Supriyadi",
                telepon: "081234567890",
                alamat: "Jl. Raya Banyumas No.12",
                lulusan: "SMK Mesin",
                divisi: "Produksi",
                jabatan: "Helper",
                golongan: "BP / Plant",
                nik: "FRP - 1992"
            },
            {
                id: "rizki",
                nama: "Rizki Setiawan",
                telepon: "081234567890",
                alamat: "Jl. Raya Banyumas No.12",
                lulusan: "SMK Mesin",
                divisi: "Produksi",
                jabatan: "Asisten Mekanik",
                golongan: "BP / Workshop",
                nik: "FRP - 2020"
            }
        ];

        function renderKaryawan(containerId, data, tipe = "lolos") {
            const container = document.getElementById(containerId);
            container.innerHTML = "";
            data.forEach(k => {
                container.innerHTML += `
          <div class="card p-3 mb-2 d-flex flex-wrap flex-md-nowrap justify-content-between align-items-start">
            <div class="info-karyawan">
              <span class="nama">${k.nama}</span>
              <small>No. HP: ${k.telepon}</small>
              <small>Alamat: ${k.alamat}</small>
              <small>Lulusan: ${k.lulusan}</small>
              <small>Posisi: ${k.divisi}</small>
            </div>
            <button class="btn btn-sm btn-${tipe === "lolos" ? "dark" : "outline-danger"} mt-2 mt-md-0" onclick="tampilProfil('${k.id}','${tipe}')">Lihat Profil</button>
          </div>
        `;
            });
        }

        function tampilProfil(id, tipe) {
            let k;
            if (tipe === "lolos") {
                k = karyawanLolos.find(k => k.id === id);
                document.getElementById("listKaryawan").style.display = "none";
                document.getElementById("profilDetail").style.display = "block";
                document.getElementById("namaKaryawan").textContent = k.nama;
                document.getElementById("jabatan").textContent = `${k.jabatan} - ${k.divisi}`;
                document.getElementById("golonganKaryawan").textContent = k.golongan;
                document.getElementById("isiProfil").innerHTML = `
          <tr><td data-label="NIK">${k.nik}</td><td data-label="Nama">${k.nama}</td><td data-label="Bagian">${k.divisi}</td><td data-label="Jabatan">${k.jabatan}</td></tr>
          <tr><td data-label="Golongan">${k.golongan}</td><td data-label="No HP">${k.telepon}</td><td data-label="Alamat">${k.alamat}</td><td data-label="Lulusan">${k.lulusan}</td></tr>
        `;
            } else {
                k = karyawanTidakLolos.find(k => k.id === id);
                document.getElementById("listTidakLolos").style.display = "none";
                document.getElementById("profilTidakDetail").style.display = "block";
                document.getElementById("namaTidak").textContent = k.nama;
                document.getElementById("jabatanTidak").textContent = `${k.jabatan} - ${k.divisi}`;
                document.getElementById("isiTidakProfil").innerHTML = `
          <tr><td data-label="NIK">${k.nik}</td><td data-label="Nama">${k.nama}</td><td data-label="Bagian">${k.divisi}</td><td data-label="Jabatan">${k.jabatan}</td></tr>
          <tr><td data-label="Golongan">${k.golongan}</td><td data-label="No HP">${k.telepon}</td><td data-label="Alamat">${k.alamat}</td><td data-label="Lulusan">${k.lulusan}</td></tr>
        `;
            }
        }

        function kembali() {
            document.getElementById("profilDetail").style.display = "none";
            document.getElementById("listKaryawan").style.display = "block";
        }

        function kembaliTidak() {
            document.getElementById("profilTidakDetail").style.display = "none";
            document.getElementById("listTidakLolos").style.display = "block";
        }

        renderKaryawan("listKaryawan", karyawanLolos, "lolos");
        renderKaryawan("listTidakLolos", karyawanTidakLolos, "tidak");
    </script>
    <!-- Datepicker Js -->
    <script src="assets/libs/air-datepicker/air-datepicker.js"></script>

    <script src="assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>

    <script src="assets/js/form/form-layout.init.js"></script>
    <script type="module" src="assets/js/app.js"></script>
@endsection
