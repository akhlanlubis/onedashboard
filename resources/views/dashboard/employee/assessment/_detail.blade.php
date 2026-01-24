<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
    .assessment-card {
        border-radius: 16px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .08);
    }

    .assessment-card.done {
        background: #f8f9fa;
        border-left: 5px solid #28a745;
    }

    .assessment-title {
        font-weight: 700;
        font-size: 1.05rem;
    }

    .btn-submit-all {
        padding: 12px 30px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 1rem;
    }
</style>


@php
    $allIndikator = $indikatorObjektif;
@endphp

<form id="assessmentForm">

    <div class="row g-4 mt-3">

        @foreach ($allIndikator as $i => $ind)
            @php $nilai = $penilaian[$ind->kode] ?? null; @endphp

            <div class="col-md-12">
                <div class="card assessment-card {{ $nilai ? 'done' : '' }}">
                    <div class="card-body">

                        <div class="assessment-title mb-2">
                            {{ $ind->nama }}
                        </div>

                        @if ($nilai)
                            <p class="mb-0"><b>Nilai:</b> {{ $nilai->NILAI }}</p>
                        @else
                            <input type="hidden" class="nik" value="{{ $employee->user->nik }}">
                            <input type="hidden" class="nikpenilai" value="{{ Auth::user()->nik }}">
                            <input type="hidden" class="jenis" value="{{ $ind->nama }}">
                            <input type="hidden" class="bulan" value="{{ now()->subMonth()->format('Y-m-d') }}">
                            <input type="hidden" class="tipepenilai" value="{{ $tipePenilai }}">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nilai</label>
                                <input type="number" class="form-control nilai" required min="1" max="100"
                                    step="1" oninput="limitNilai(this)">
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @endforeach

    </div>

    <div class="card mt-4">
        <div class="card-body">
            <label class="form-label fw-semibold">
                Catatan Penilaian
            </label>
            <textarea class="form-control" id="catatanGlobal" rows="4" placeholder="Tulis catatan umum di sini..."></textarea>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <label class="form-check-label fw-semibold">
                <input type="checkbox" class="form-check-input" id="confirmAll">
                Saya sudah yakin dengan seluruh nilai yang saya input
            </label>
        </div>
    </div>


    <div class="text-end mt-4">
        <button type="button" class="btn btn-primary btn-submit-all" disabled onclick="submitAll()">
            Simpan Semua Penilaian
        </button>
    </div>

</form>

<div class="modal fade" id="summaryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ringkasan Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="summaryBody"></div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" onclick="submitFinal()">Ya, Simpan</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    document.getElementById('confirmAll').addEventListener('change', function() {
        document.querySelector('.btn-submit-all').disabled = !this.checked;
    });

    function submitAll() {
        let cards = document.querySelectorAll('.assessment-card:not(.done)');
        let requests = [];
        let valid = true;

        let catatanGlobal = document.getElementById('catatanGlobal').value.trim();
        let confirmAll = document.getElementById('confirmAll');
        let hasEmptyNilai = false;
        let invalidNilai = false;

        cards.forEach(card => {
            // let nilai = card.querySelector('.nilai')?.value.trim();
            let nilai = parseInt(card.querySelector('.nilai').value, 10);
            if (!nilai) {
                hasEmptyNilai = true;
            }
            if (isNaN(nilai) || nilai < 0 || nilai > 100) {
                invalidNilai = true;
            }
        });

        if (hasEmptyNilai) {
            toastr.error("Semua nilai wajib diisi");
            return;
        }

        if (invalidNilai) {
            toastr.error("Nilai harus antara 0 sampai 100");
            return;
        }




        if (!confirmAll.checked) {
            toastr.error("Silakan centang konfirmasi terlebih dahulu");
            return;
        }

        if (!valid) return;

        let btn = document.querySelector('.btn-submit-all');
        btn.disabled = true;
        btn.innerText = 'Menyimpan...';

        cards.forEach(card => {
            let data = {
                _token: "{{ csrf_token() }}",
                NIK: card.querySelector('.nik').value,
                NIKPENILAI: card.querySelector('.nikpenilai').value,
                JENIS: card.querySelector('.jenis').value,
                BULAN: card.querySelector('.bulan').value,
                TIPEPENILAI: card.querySelector('.tipepenilai').value,
                NILAI: card.querySelector('.nilai').value,

                // satu catatan untuk semua
                CATATAN: catatanGlobal
            };

            requests.push(
                $.ajax({
                    url: "{{ route('assessment.save') }}",
                    method: "POST",
                    data: data
                })
            );
        });

        Promise.all(requests)
            .then(() => {
                toastr.success("Semua penilaian berhasil disimpan");
                location.reload();
            })
            .catch(() => {
                toastr.error("Terjadi kesalahan saat menyimpan");
                btn.disabled = false;
                btn.innerText = 'Simpan Semua Penilaian';
            });
    }

    function limitNilai(input) {
        let value = input.value;

        // hapus karakter selain angka
        value = value.replace(/[^0-9]/g, '');

        if (value === '') {
            input.value = '';
            return;
        }

        let num = parseInt(value, 10);

        if (num > 100) num = 100;
        if (num < 0) num = 0;

        input.value = num;
    }
</script>
