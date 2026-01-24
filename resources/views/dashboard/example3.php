<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir Lamaran Kerja 3 Langkah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .form-step {
      display: none;
    }

    .form-step.active {
      display: block;
      animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }

    }

    .form-label.required::after {
      content: " *";
      color: red;
      font-weight: bold;
    }
  </style>
</head>

<body class="bg-light">

  <header class="bg-success text-white py-4 mb-4">
    <div class="container">
      <h1 class="h3 mb-0">Formulir Lamaran Kerja</h1>
      <p class="mb-0">Isi semua data dengan lengkap dan benar</p>
    </div>
  </header>

  <main class="container mb-5">
    <form id="jobForm" class="card shadow p-4" enctype="multipart/form-data">

      <!-- ===== STEP 1 ===== -->
      <div class="form-step active" id="step1">
        <h4 class="mb-3 text-success">Data Pribadi</h4>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label required">NIK </label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Bagian *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Jabatan *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label required">Alamat</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label required">Telepon</label><input type="tel" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label required">No KTP</label><input type="text" class="form-control" required></div>
          <div calss="col-md-6"><label class="form label required">KTP</label><input type="file" class="form-control " required></div>
          <div class="col-md-6"><label class="form-label required">Tempat Lahir</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label required">Tanggal Lahir</label><input type="date" class="form-control" required></div>
          <div class="col-md-6">
            <label class="form-label required d-block">Jenis Kelamin</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="jenisKelamin" id="laki" value="Laki-laki" required>
              <label class="form-check-label" for="laki">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="jenisKelamin" id="perempuan" value="Perempuan" required>
              <label class="form-check-label" for="perempuan">Perempuan</label>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label required">Agama</label>
            <select class="form-select" name="agama" required>
              <option value="" selected disabled>Pilih Agama</option>
              <option value="Islam">Islam</option>
              <option value="Kristen">Kristen</option>
              <option value="Katolik">Katolik</option>
              <option value="Hindu">Hindu</option>
              <option value="Buddha">Buddha</option>
              <option value="Konghucu">Konghucu</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label required">Kebangsaan</label>
            <select class="form-select" name="kebangsaan" required>
              <option value="Indonesia">Indonesia</option>
              <option value="Asing">Warga Asing</option>
            </select>
          </div>

          <div class="col-md-6"><label class="form-label">Suku *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Cita-cita *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Hobi *</label><input type="text" class="form-control" required></div>
        </div>
        <div class="mb-3">
          <label class="form-label ">Alamat KTP</label>
          <textarea class="form-control" rows="3" required></textarea>
        </div>

        <div class="mt-4 text-end">
          <button type="button" class="btn btn-success" id="next1">Lanjut</button>
        </div>
      </div>

      <!-- ===== STEP 2 ===== -->
      <div class="form-step" id="step2">
        <h4 class="mb-3 text-success">Data Orang Tua</h4>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Nama Ayah *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Tempat Lahir Ayah *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Tanggal Lahir Ayah *</label><input type="date" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Pendidikan Ayah *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Pekerjaan Ayah *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Alamat Ayah *</label><input type="text" class="form-control" required></div>
          <div class="col-md-12"><label class="form-label">Penghasilan Ayah *</label><input type="text" class="form-control" required></div>
        </div>

        <hr class="my-4">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Nama Ibu *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Tempat Lahir Ibu *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Tanggal Lahir Ibu *</label><input type="date" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Pendidikan Ibu *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Pekerjaan Ibu *</label><input type="text" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Alamat Ibu *</label><input type="text" class="form-control" required></div>
          <div class="col-md-12"><label class="form-label">Penghasilan Ibu *</label><input type="text" class="form-control" required></div>
        </div>

        <div class="mt-5 d-flex justify-content-between">
          <button type="button" class="btn btn-secondary" id="prev1">Kembali</button>
          <button type="button" class="btn btn-success" id="next2">Lanjut</button>
        </div>
      </div>

      <!-- ===== STEP 3 ===== -->
      <div class="form-step" id="step3">
        <div class="row">
          <!-- Pengalaman Kerja -->
          <div class="col-md-6">
            <h4 class="mb-3 text-success">Pengalaman Kerja</h4>
            <div class="mb-3">
              <label class="form-label ">Nama Perusahaan *</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label ">Jabatan *</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="mb-3 row g-2">
              <div class="col">
                <label class="form-label">Periode Mulai *</label>
                <input type="date" class="form-control" id="periodeMulaiKerja" required>
              </div>
              <div class="col" id="periodeAkhirKerjaContainer">
                <label class="form-label">Periode Akhir *</label>
                <input type="date" class="form-control" id="periodeAkhirKerja" required>
              </div>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="masihBekerja">
              <label class="form-check-label" for="masihBekerja">
                Masih Bekerja
              </label>
            </div>

            <div class="mb-3">
              <label class="form-label ">Deskripsi Tugas *</label>
              <textarea class="form-control" rows="3" required></textarea>
            </div>
          </div>

          <!-- Organisasi -->
          <div class="col-md-6">
            <h4 class="mb-3 text-success">Organisasi</h4>
            <div class="mb-3">
              <label class="form-label ">Nama Organisasi *</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label ">Jabatan / Posisi *</label>
              <input type="text" class="form-control" required>
            </div>
            <div class="mb-3 row g-2">
              <div class="col">
                <label class="form-label">Periode Mulai *</label>
                <input type="date" class="form-control" id="periodeMulaiOrg" required>
              </div>
              <div class="col" id="periodeAkhirOrgContainer">
                <label class="form-label">Periode Akhir *</label>
                <input type="date" class="form-control" id="periodeAkhirOrg" required>
              </div>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="masihOrganisasi">
              <label class="form-check-label" for="masihOrganisasi">
                Ikut Organisasi
              </label>
            </div>

            <div class="mb-3">
              <label class="form-label ">Deskripsi Kegiatan *</label>
              <textarea class="form-control" rows="3" required></textarea>
            </div>
          </div>
        </div>

        <hr class="my-4">

        <h4 class="mb-3 text-success">Dokumen Pendukung</h4>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label">Jamsostek </label><input type="text" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">BPJS *</label><input type="text" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">No NPWP </label><input type="text" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">NPWP *</label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label required">No SIM </label><input type="text" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label required">SIM </label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label required">KK </label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label required">SKCK </label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label required">Surat Sehat </label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">Vaksin 1 *</label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">Vaksin 2 *</label><input type="file" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">Vaksin 3 *</label><input type="file" class="form-control" required></div>
        </div>

        <div class="mt-5 d-flex justify-content-between">
          <button type="button" class="btn btn-secondary" id="prev2">Kembali</button>
          <button type="submit" class="btn btn-success btn-lg">Kirim Lamaran</button>
        </div>
      </div>

    </form>
  </main>

  <footer class="bg-dark text-white py-4 text-center">
    &copy; 2025 Formulir Lamaran Kerja. Semua hak dilindungi.
  </footer>

  <script>
    // PENGALAMAN KERJA
    const checkboxKerja = document.getElementById('masihBekerja');
    const periodeAkhirKerjaContainer = document.getElementById('periodeAkhirKerjaContainer');
    const periodeAkhirKerjaInput = document.getElementById('periodeAkhirKerja');

    function updatePeriodeAkhirKerja() {
      if (checkboxKerja.checked) {
        periodeAkhirKerjaContainer.style.display = 'none';
        periodeAkhirKerjaInput.disabled = true;
        periodeAkhirKerjaInput.removeAttribute('required');
        periodeAkhirKerjaInput.value = '';
      } else {
        periodeAkhirKerjaContainer.style.display = 'block';
        periodeAkhirKerjaInput.disabled = false;
        periodeAkhirKerjaInput.setAttribute('required', '');
      }
    }

    checkboxKerja.addEventListener('change', updatePeriodeAkhirKerja);
    updatePeriodeAkhirKerja();

    // ORGANISASI
    const checkboxOrg = document.getElementById('masihOrganisasi');
    const periodeAkhirOrgContainer = document.getElementById('periodeAkhirOrgContainer');
    const periodeAkhirOrgInput = document.getElementById('periodeAkhirOrg');

    function updatePeriodeAkhirOrg() {
      if (checkboxOrg.checked) {
        periodeAkhirOrgContainer.style.display = 'none';
        periodeAkhirOrgInput.disabled = true;
        periodeAkhirOrgInput.removeAttribute('required');
        periodeAkhirOrgInput.value = '';
      } else {
        periodeAkhirOrgContainer.style.display = 'block';
        periodeAkhirOrgInput.disabled = false;
        periodeAkhirOrgInput.setAttribute('required', '');
      }
    }

    checkboxOrg.addEventListener('change', updatePeriodeAkhirOrg);
    updatePeriodeAkhirOrg();
    const steps = document.querySelectorAll('.form-step');

    function showStep(stepIndex) {
      steps.forEach((step, index) => {
        if (index === stepIndex) {
          step.classList.add('active');
        } else {
          step.classList.remove('active');
        }
      });
    }

    document.getElementById('next1').addEventListener('click', () => showStep(1));
    document.getElementById('prev1').addEventListener('click', () => showStep(0));
    document.getElementById('next2').addEventListener('click', () => showStep(2));
    document.getElementById('prev2').addEventListener('click', () => showStep(1));

    document.getElementById('jobForm').addEventListener('submit', e => {
      
    });
  </script>

</body>

</html>