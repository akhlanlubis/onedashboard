{{-- <script>
    let penilaian = {!! json_encode($penilaian) !!};
    console.log(penilaian);
</script> --}}

<div class="mt-3">
    <h4 class="fw-bold mb-3">Hasil Penilaian Bulan {{ $bulan }}</h4>

    @if ($penilaian->count())
        <div class="alert alert-info" style="font-size:16px;">
            <b>Rata-rata Nilai:</b> {{ number_format($rataRata, 2) }}
        </div>
    @endif

    @if ($penilaian->first()?->CATATAN)
        <div class="alert alert-secondary mb-4" style="font-size:16px;">
            <b>Catatan Penilaian:</b><br>
            {{ $penilaian->first()?->CATATAN }}
        </div>
    @endif

    <div class="row">
        @forelse ($penilaian as $jenis => $nilai)
            @php
                // Tentukan warna berdasarkan nilai
                if ($nilai->NILAI < 60) {
                    $bgColor = '#f8d7da'; // Merah
                    $borderColor = '#f5c2c7';
                } elseif ($nilai->NILAI < 80) {
                    $bgColor = '#fff3cd'; // Kuning
                    $borderColor = '#ffeeba';
                } else {
                    $bgColor = '#d4edda'; // Hijau
                    $borderColor = '#c3e6cb';
                }
            @endphp


            <div class="col-12 col-xl-6">
                <div class="mb-3 p-3"
                    style="border-radius:14px; border:1px solid {{ $borderColor }}; background: {{ $bgColor }};">

                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-semibold mb-0">
                            {{ ucwords(str_replace('_', ' ', strtolower($jenis))) }}
                        </h5>

                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary btn-edit"
                            data-id="{{ $nilai->id }}" data-nilai="{{ $nilai->NILAI }}"
                            data-catatan="{{ $nilai->CATATAN }}">
                            Ubah
                        </a>

                    </div>

                    <div class="mt-2">
                        <span class="badge bg-primary nilai-badge" style="font-size:15px; padding:8px 14px;">
                            Nilai: {{ $nilai->NILAI }}
                        </span>
                    </div>

                    <p class="mt-3 mb-1">
                        <b>Tipe Penilai:</b> {{ $nilai->TIPEPENILAI }}
                    </p>

                    <p class="mb-1">
                        <b>Bulan:</b> {{ \Carbon\Carbon::parse($nilai->BULAN)->format('F Y') }}
                    </p>
                </div>
            </div>

        @empty
            <div class="alert alert-warning">
                Belum ada penilaian untuk bulan lalu.
            </div>
        @endforelse
    </div>
</div>

{{-- Modal --}}

<div class="modal fade" id="editNilaiModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="editForm" method="post">
                @csrf
                @method('put')

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nilai</label>
                        <input type="number" class="form-control" name="NILAI" id="edit_nilai" min="0"
                            max="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea class="form-control" name="CATATAN" id="edit_catatan" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    const editForm = document.getElementById('editForm');
    const modalEl = document.getElementById('editNilaiModal');

    let activeCard = null;
    let activeBtn = null;

    // klik Ubah
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {

            activeBtn = this;
            activeCard = this.closest('.col-12');

            document.getElementById('edit_nilai').value = this.dataset.nilai;
            document.getElementById('edit_catatan').value = this.dataset.catatan ?? '';

            editForm.action = `/dashboard/evaluations/${this.dataset.id}`;

            new bootstrap.Modal(modalEl).show();
        });
    });

    // submit form
    editForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const nilaiBaru = document.getElementById('edit_nilai').value;
        const formData = new FormData(this);

        fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => {
                if (!res.ok) throw res;
                return res.json();
            })
            .then(() => {

                // Update Nilai
                const badge = activeCard.querySelector('.nilai-badge');
                badge.innerText = 'Nilai: ' + nilaiBaru;

                // Update Warna
                const wrapper = activeCard.querySelector('.p-3');

                if (nilaiBaru < 60) {
                    wrapper.style.background = '#f8d7da';
                    wrapper.style.border = '1px solid #f5c2c7';
                } else if (nilaiBaru < 80) {
                    wrapper.style.background = '#fff3cd';
                    wrapper.style.border = '1px solid #ffeeba';
                } else {
                    wrapper.style.background = '#d4edda';
                    wrapper.style.border = '1px solid #c3e6cb';
                }

                // update data-nilai biar edit berikutnya akurat
                activeBtn.dataset.nilai = nilaiBaru;

                // tutup modal
                bootstrap.Modal.getInstance(modalEl).hide();
            })
            .catch(() => {
                alert('Gagal menyimpan data');
            });
    });
</script>
