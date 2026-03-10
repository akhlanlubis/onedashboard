const jurusanData = {
    SMA: [
        "IPA",
        "IPS",
        "Bahasa",
        "SMK - RPL",
        "SMK - TKJ",
        "SMK - TKR",
        "SMK - AKL",
        "SMK - DKV",
    ],
    D1: ["Administrasi", "Akuntansi", "Teknik Informatika"],
    D2: ["Administrasi Bisnis", "Teknik Mesin"],
    D3: ["Manajemen Informatika", "Keperawatan", "Akuntansi"],
    S1: [
        "Teknik Informatika",
        "Sistem Informasi",
        "Hukum",
        "Manajemen",
        "Akuntansi",
        "Teknik Sipil",
        "Pendidikan Guru",
    ],
    S2: ["Magister Manajemen", "Magister Informatika"],
    S3: ["Doktor Pendidikan", "Doktor Teknik"],
}

document.getElementById('pendidikan-minimal').addEventListener('change', function () {
    const jenjang = this.value;
    const container = document.getElementById('jurusan-container');

    container.innerHTML = ""; // hapus checkbox sebelumnya

    let jurusan = [];

    if (jenjang === "D1" || jenjang === "D2" || jenjang === "D3") {
        jurusan = jurusanData.D1; // bisa pisahkan kalau mau
    } else if (jenjang === "S1") {
        jurusan = jurusanData.S1;
    } else if (jenjang === "S2") {
        jurusan = jurusanData.S2;
    } else if (jenjang === "S3") {
        jurusan = jurusanData.S3;
    } else if (jenjang === "SMA") {
        jurusan = jurusanData.SMA;
    }

    jurusan.forEach(jrs => {
        container.innerHTML += `
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="jurusan[]" value="${jrs}" id="jurusan_${jrs}">
                <label class="form-check-label" for="jurusan_${jrs}">${jrs}</label>
            </div>
        `;
    });
});
