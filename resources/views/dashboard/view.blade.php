@extends('dashboard.partials.layouts.master2')

@section('title', 'Index | FabKin Admin & Dashboards Template')
@section('title-sub', 'Academy')
@section('pagetitle', 'Instructor')
@section('css')
    <style>
        /* body {
            background-color: #f8f9fa;
        } */

        .form-step {
            display: none;
            animation: slide 0.4s ease-in-out;
        }

        .form-step.active {
            display: block;
        }

        @keyframes slide {
            from {
                transform: translateX(20px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .progress-container {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background-color: #0d6efd;
            width: 33%;
            transition: width 0.3s ease;
        }
    </style>
@endsection
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-10">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">Form Data Karyawan</h4>

                        <!-- Progress Bar -->
                        <div class="progress-container">
                            <div class="progress-bar" id="progress-bar"></div>
                        </div>

                        <!-- STEP 1: DATA KARYAWAN -->
                        <div class="form-step active">
                            <h5>Data Karyawan</h5>
                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input type="text" class="form-control" placeholder="Nama Lengkap" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NIK *</label>
                                    <input type="text" class="form-control" placeholder="NIK" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Divisi *</label>
                                    <input type="text" class="form-control" placeholder="Bagian" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Jabatan *</label>
                                    <input type="text" class="form-control" placeholder="Jabatan" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat *</label>
                                    <textarea class="form-control" rows="2" placeholder="Alamat Lengkap" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP *</label>
                                    <input type="text" class="form-control" placeholder="Nomor HP" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Telepon Rumah</label>
                                    <input type="text" class="form-control" placeholder="Telepon Rumah">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tempat Lahir *</label>
                                    <input type="text" class="form-control" placeholder="Tempat Lahir" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir *</label>
                                    <input type="date" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No KTP *</label>
                                    <input type="text" class="form-control" placeholder="Nomor KTP" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Upload KTP *</label>
                                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="text-muted">Format: JPG, PNG, atau PDF (maks. 2MB)</small>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="flexRadioDefault1">
                                        <label class="form-check-label" for="flexRadioDefault1">
                                            LAKI-LAKI
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="flexRadioDefault2" checked>
                                        <label class="form-check-label" for="flexRadioDefault2">
                                            PEREMPUAN
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Agama</label>
                                    <select class="form-control" required>
                                        <option value="">Pilih Agama-</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Protestan">Protestan</option>
                                        <option value="Katolik">Katolik</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Budha">Budha</option>
                                        <option value="Konghucu">Konghucu</option>
                                        <option value="Konghucu">Lainnya-</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kebangsaan *</label>
                                    <input type="text" class="form-control" placeholder="Kebangsaan" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Suku *</label>
                                    <input type="text" class="form-control" placeholder="Suku" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat KTP *</label>
                                    <textarea class="form-control" rows="2" placeholder="Alamat Sesuai KTP" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cita-cita</label>
                                    <input type="text" class="form-control" placeholder="Cita-cita">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Hobi</label>
                                    <input type="text" class="form-control" placeholder="Hobi">
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button class="btn btn-primary next-step">Lanjut</button>
                            </div>
                        </div>

                        <!-- STEP 2: DATA ORANG TUA -->
                        <div class="form-step">
                            <h5>Data Orang Tua</h5>
                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Ayah *</label>
                                    <input type="text" class="form-control" placeholder="Nama Ayah" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir *</label>
                                    <input type="text" class="form-control" placeholder="Tanggal Lahir Ayah" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tempat Lahir *</label>
                                    <input type="text" class="form-control" placeholder="Tempat lahir ayah Ayah"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pendidikan *</label>
                                    <input type="text" class="form-control" placeholder="Pendidikan Ayah" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pekerjaan *</label>
                                    <input type="text" class="form-control" placeholder="Pekerjaan Ayah" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Penghasilan *</label>
                                    <input type="text" class="form-control" placeholder="Penghasilan Ayah" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nama Ibu *</label>
                                    <input type="text" class="form-control" placeholder="Nama Ibu" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir *</label>
                                    <input type="text" class="form-control" placeholder="Tanggal Lahir Ibu" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tempat Lahir *</label>
                                    <input type="text" class="form-control" placeholder="Tempat lahir Ibu" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pendidikan *</label>
                                    <input type="text" class="form-control" placeholder="Pendidikan Ibu" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pekerjaan *</label>
                                    <input type="text" class="form-control" placeholder="Pekerjaan Ibu" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Penghasilan *</label>
                                    <input type="text" class="form-control" placeholder="Penghasilan Ibu" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat Orang Tua *</label>
                                    <textarea class="form-control" rows="2" placeholder="Alamat Orang Tua" required></textarea>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button class="btn btn-secondary prev-step">Kembali</button>
                                <button class="btn btn-primary next-step">Lanjut</button>
                            </div>
                        </div>

                        <!-- STEP 3: DATA TAMBAHAN -->
                        <div class="form-step">
                            <h5>Data Tambahan</h5>
                            <div class="row g-3 mt-1">
                                <div class="col-md-4">
                                    <label class="form-label">No BPJS </label>
                                    <input type="text" class="form-control" placeholder="" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">No NPWP </label>
                                    <input type="text" class="form-control" placeholder="" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">SKCK </label>
                                    <input type="text" class="form-control" placeholder="" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">BPJS *</label>
                                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="text-muted">Format: JPG, PNG, atau PDF (maks. 2MB)</small>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <label class="form-label">NPWP *</label>
                                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="text-muted">Format: JPG, PNG, atau PDF (maks. 2MB)</small>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <label class="form-label">SKCK *</label>
                                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="text-muted">Format: JPG, PNG, atau PDF (maks. 2MB)</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">No KTA *</label>
                                    <input type="text" class="form-control" placeholder="" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Vaksin 1 *</label>
                                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="text-muted">Format: JPG, PNG, atau PDF (maks. 2MB)</small>
                                </div>
                                <div class="col-md-1"></div>
                                <div class="col-md-3">
                                    <label class="form-label">Vaksin 2 *</label>
                                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="text-muted">Format: JPG, PNG, atau PDF (maks. 2MB)</small>
                                </div>
                                <div class="col-md-23"></div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button class="btn btn-secondary prev-step">Kembali</button>
                                    <button type="submit" onclick="return confirm('Apakah anda yakin?')" class="btn btn-success">Simpan Data</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')

    <script>
        const steps = document.querySelectorAll(".form-step");
        const nextBtns = document.querySelectorAll(".next-step");
        const prevBtns = document.querySelectorAll(".prev-step");
        const progressBar = document.getElementById("progress-bar");
        let currentStep = 0;

        function showStep(step) {
            steps.forEach((s, i) => s.classList.toggle("active", i === step));
            updateProgressBar();
        }

        function updateProgressBar() {
            progressBar.style.width = ((currentStep + 1) / steps.length) * 100 + "%";
        }

        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (currentStep < steps.length - 1) {
                    currentStep++;
                    showStep(currentStep);
                }
            });
        });

        prevBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });
    </script>

    <!-- Datepicker Js -->
    {{-- <script src="assets/libs/air-datepicker/air-datepicker.js"></script>

    <script src="assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>

    <script src="assets/js/form/form-layout.init.js"></script>
    <script type="module" src="assets/js/app.js"></script> --}}
@endsection
