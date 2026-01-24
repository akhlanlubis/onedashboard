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
                        <span class="badge bg-primary" style="font-size:15px; padding:8px 14px;">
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
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {

            // isi field
            document.getElementById('edit_nilai').value = this.dataset.nilai;
            document.getElementById('edit_catatan').value = this.dataset.catatan ?? '';

            // set action form sesuai ID yg diklik
            const form = document.getElementById('editForm');
            form.action = `/dashboard/evaluations/${this.dataset.id}`;

            let modal = new bootstrap.Modal(
                document.getElementById('editNilaiModal')
            );
            modal.show();
        });
    });
</script>
