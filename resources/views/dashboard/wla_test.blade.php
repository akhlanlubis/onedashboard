<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Work Load Analysis</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #ffffff; /* putih */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      margin-top: 60px;
      border: none;
    }

    .card-header {
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      background-color: #fd7e14; /* solid orange */
      color: #fff;
      border-radius: 15px 15px 0 0;
      padding: 1rem;
    }

    .btn-orange {
      background-color: #fd7e14;
      color: #fff;
      border: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-orange:hover {
      background-color: #e76b10;
    }

    .form-label i {
      margin-right: 8px;
      color: #fd7e14;
    }

    #filePreview {
      margin-top: 10px;
      padding: 12px;
      border: 2px dashed #16da0f;
      border-radius: 10px;
      background-color: #fff4e6;
      display: none;
      color: #25960f;
      font-weight: 500;
      text-align: center;
    }

    /* Responsive spacing */
    @media (max-width: 576px) {
      .card {
        margin-top: 30px;
        margin-left: 15px;
        margin-right: 15px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card mx-auto" style="max-width: 480px;">
    <div class="card-header">
      Upload Work Load Analysis
    </div>
    <div class="card-body">
      <form id="uploadForm">
        <!-- File Upload -->
        <div class="mb-4">
          <label for="fileUpload" class="form-label"><i class="bi bi-file-earmark-arrow-up"></i>Pilih File Excel / CSV</label>
          <input class="form-control" type="file" id="fileUpload" accept=".xlsx,.xls,.csv" required>
          <div id="filePreview"><i class="bi bi-check-circle-fill"></i> File siap di-upload: <span id="fileName"></span></div>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between">
          <button type="reset" class="btn btn-secondary" id="resetBtn">Reset <i class="bi bi-x-circle"></i></button>
          <button type="submit" class="btn btn-orange">Upload <i class="bi bi-upload"></i></button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const fileInput = document.getElementById('fileUpload');
  const filePreview = document.getElementById('filePreview');
  const fileNameSpan = document.getElementById('fileName');
  const resetBtn = document.getElementById('resetBtn');

  // Preview file dan validasi tipe Excel / CSV
  fileInput.addEventListener('change', function() {
    if (this.files && this.files.length > 0) {
      const file = this.files[0];
      const validTypes = [
        'application/vnd.ms-excel', // .xls
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
        'text/csv' // .csv
      ];
      if (!validTypes.includes(file.type) && !file.name.endsWith('.csv') && !file.name.endsWith('.xls') && !file.name.endsWith('.xlsx')) {
        alert('Hanya file Excel (.xls/.xlsx) atau CSV (.csv) yang diperbolehkan!');
        fileInput.value = '';
        filePreview.style.display = 'none';
        return;
      }
      fileNameSpan.textContent = file.name;
      filePreview.style.display = 'block';
    } else {
      filePreview.style.display = 'none';
    }
  });

  // Reset preview saat klik reset
  resetBtn.addEventListener('click', function() {
    filePreview.style.display = 'none';
  });

  // Submit form (contoh alert)
  const form = document.getElementById('uploadForm');
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    if (fileInput.files.length === 0) {
      alert('Pilih file Excel atau CSV terlebih dahulu!');
      return;
    }
    alert(`File "${fileInput.files[0].name}" berhasil di-upload!`);
    form.reset();
    filePreview.style.display = 'none';
  });
</script>
</body>
</html>
