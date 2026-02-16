@extends('dashboard.partials.layouts.master')

@section('title', 'Lokasi Absen Android')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Lokasi Absen Android')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-primary py-3 bg-opacity-10">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Lokasi Absensi Android</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-3 ms-auto">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ticketModal">
                            <i class="bi bi-plus-lg me-1"></i>Add Location
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="card">
                    <div class="table-box table-responsive">
                        <table id="alternative-pagination" class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th>Kode Lokasi</th>
                                    <th>Nama Lokasi</th>
                                    <th>Latlang</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lokasiabsensi as $absensi)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $absensi->KODELOKASI }}</td>
                                        <td>{{ $absensi->NAMALOKASI }}</td>
                                        <td>{{ $absensi->LATLANG }}</td>
                                        <td class="text-center">
                                            @if ($absensi->STATUS == 'Y')
                                                <span
                                                    class="badge bg-success d-inline-flex align-items-center justify-content-center"
                                                    style="height:24px; padding:0 18px;">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Ya
                                                </span>
                                            @else
                                                <span
                                                    class="badge bg-danger d-inline-flex align-items-center justify-content-center"
                                                    style="height:24px; padding:0 10px;">
                                                    <i class="bi bi-x-circle-fill me-1"></i>Tidak
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm editBtn"
                                                data-kode="{{ $absensi->KODELOKASI }}"
                                                data-nama="{{ $absensi->NAMALOKASI }}"
                                                data-latlang="{{ $absensi->LATLANG }}" data-status="{{ $absensi->STATUS }}"
                                                data-statusdl="{{ $absensi->STATUSDINASLUAR }}"
                                                data-aktifdl="{{ $absensi->AKTIFDINASLUAR }}"
                                                data-akun="{{ $absensi->AKUNLKPM }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-info btn-sm detailBtn"
                                                data-kode="{{ $absensi->KODELOKASI }}"
                                                data-nama="{{ $absensi->NAMALOKASI }}"
                                                data-latlang="{{ $absensi->LATLANG }}"
                                                data-status="{{ $absensi->STATUS }}"
                                                data-statusdl="{{ $absensi->STATUSDINASLUAR }}"
                                                data-aktifdl="{{ $absensi->AKTIFDINASLUAR }}"
                                                data-akun="{{ $absensi->AKUNLKPM }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>

    {{-- Modal Tambah Lokasi --}}
    <div class="modal fade" id="ticketModal" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Create New Location</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('absensi.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="fw-bold mb-1">Nama Lokasi</label>
                                    <input name="NAMALOKASI" type="text" class="form-control" placeholder="Nama Lokasi">
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold mb-1">Kode Lokasi</label>
                                    <input name="KODELOKASI" type="text" class="form-control" placeholder="Kode Lokasi">
                                </div>
                                <div class="mb-3">
                                    <label for="latlang" class="form-label fw-bold">Latlang</label>
                                    <div class="input-group">
                                        <input name="LATLANG" type="text" id="latlang" class="form-control"
                                            placeholder="Klik untuk pilih lokasi" readonly>
                                        <span class="input-group-text" id="openMap" style="cursor:pointer;">
                                            <i class="bi bi-map"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <label class="fw-bold mb-1">Status</label>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="STATUS" id="statusY"
                                                value="Y">
                                            <label class="form-check-label" for="statusY">Ya</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="STATUS" id="statusN"
                                                value="N">
                                            <label class="form-check-label" for="statusN">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <label class="fw-bold mb-1">Status Dinas Luar</label>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="STATUSDINASLUAR"
                                                id="statusDL_Y" value="Y">
                                            <label class="form-check-label" for="statusDL_Y">Ya</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="STATUSDINASLUAR"
                                                id="statusDL_N" value="N">
                                            <label class="form-check-label" for="statusDL_N">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <label class="fw-bold mb-1">Aktif Dinas Luar</label>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="AKTIFDINASLUAR"
                                                id="aktifDL_1" value="1">
                                            <label class="form-check-label" for="aktifDL_1">Aktif</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="AKTIFDINASLUAR"
                                                id="aktifDL_0" value="0">
                                            <label class="form-check-label" for="aktifDL_0">Tidak
                                                Aktif</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold mb-1">Akun LKPM</label>
                                    <input name="AKUNLKPM" type="text" class="form-control" placeholder="Akun LKPM">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Back</button>
                            <button type="submit" class="btn btn-primary">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit Lokasi --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Edit Location</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('absensi.update', ['kode' => $absensi->KODELOKASI]) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="OLD_KODELOKASI" id="old_kode">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Nama Lokasi</label>
                            <input name="NAMALOKASI" id="edit_nama" type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Kode Lokasi</label>
                            <input name="KODELOKASI" id="edit_kode" type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Latlang</label>
                            <div class="input-group">
                                <input name="LATLANG" id="edit_latlang" type="text" class="form-control" readonly>
                                <span class="input-group-text" id="openMapEdit" style="cursor:pointer;">
                                    <i class="bi bi-map"></i>
                                </span>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="fw-bold mb-1">Status</label>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="STATUS" id="edit_statusY"
                                        value="Y">
                                    <label class="form-check-label" for="edit_statusY">Ya</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="STATUS" id="edit_statusN"
                                        value="N">
                                    <label class="form-check-label" for="edit_statusN">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="fw-bold mb-1">Status Dinas Luar</label>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="STATUSDINASLUAR"
                                        id="edit_statusdlY" value="Y">
                                    <label class="form-check-label" for="edit_statusdlY">Ya</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="STATUSDINASLUAR"
                                        id="edit_statusdlN" value="N">
                                    <label class="form-check-label" for="edit_statusdlN">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="fw-bold mb-1">Aktif Dinas Luar</label>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="AKTIFDINASLUAR"
                                        id="edit_aktif1" value="1">
                                    <label class="form-check-label" for="edit_aktif1">Aktif</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="AKTIFDINASLUAR"
                                        id="edit_aktif0" value="0">
                                    <label class="form-check-label" for="edit_aktif0">Tidak
                                        Aktif</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Akun LKPM</label>
                            <input name="AKUNLKPM" id="edit_akun" type="text" class="form-control">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Back</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Lokasi --}}
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Detail Location</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Nama Lokasi</label>
                                <div id="detail_nama" class="fs-5 fw-bold"></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Kode Lokasi</label>
                                <div id="detail_kode" class="fs-8 fw-bold"></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Latlang</label>
                                <div id="detail_latlang" class="text-break"></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Status</label>
                                <div id="detail_status"></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Status Dinas Luar</label>
                                <div id="detail_statusdl"></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Aktif Dinas Luar</label>
                                <div id="detail_aktifdl"></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-semibold text-muted small">Akun LKPM</label>
                                <div id="detail_akun" class="fw-semibold"></div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <label class="fw-semibold text-muted small">Preview Lokasi</label>
                            <div id="detailMap" style="height:300px; border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Map --}}
    <div class="modal fade" id="mapModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-primary py-3 bg-opacity-10">
                    <div class="d-flex align-items-center gap-3">
                        <div class="shrink-0 d-flex justify-content-center align-items-center rounded-circle bg-primary-subtle text-primary fs-4"
                            style="width:60px; height:60px;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Select Location</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="input-group mb-3 px-3 pt-3">
                        <input type="text" id="searchLocation" class="form-control"
                            placeholder="Cari lokasi... (contoh: Pekanbaru atau Latlong (0.498907, 101.417952)">
                        <button class="btn btn-outline-primary" type="button" id="btnSearchLocation">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div id="map" style="height: 400px;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button" class="btn btn-primary" id="saveLocation">
                        Simpan Lokasi
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/app/academy-list.init.js') }}"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/js/table/datatable.init.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            let map;
            let marker;
            let selectedLatLng = null;
            let selectedTargetInput = "latlang";

            // Modal Map
            const mapModalEl = document.getElementById('mapModal');
            const mapModal = new bootstrap.Modal(mapModalEl);

            document.getElementById("latlang").addEventListener("click", function() {
                selectedTargetInput = "latlang";
                mapModal.show();
            });
            document.getElementById("openMap").addEventListener("click", function() {
                selectedTargetInput = "latlang";
                mapModal.show();
            });
            document.getElementById("edit_latlang").addEventListener("click", function() {
                selectedTargetInput = "edit_latlang";
                mapModal.show();
            });
            document.getElementById("openMapEdit").addEventListener("click", function() {
                selectedTargetInput = "edit_latlang";
                mapModal.show();
            });

            mapModalEl.addEventListener('shown.bs.modal', function() {
                if (!map) {
                    map = L.map('map').setView([0.498876370986351, 101.41793808180164], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);
                    marker = L.marker([0.498876370986351, 101.41793808180164]).addTo(map);
                    map.on('click', function(e) {
                        selectedLatLng = e.latlng;
                        marker.setLatLng(e.latlng);
                    });
                }

                let currentValue = document.getElementById(selectedTargetInput).value;
                if (currentValue) {
                    let parts = currentValue.split(',');
                    if (parts.length === 2) {
                        let lat = parseFloat(parts[0].trim());
                        let lng = parseFloat(parts[1].trim());
                        if (!isNaN(lat) && !isNaN(lng)) {
                            selectedLatLng = {
                                lat: lat,
                                lng: lng
                            };
                            map.setView([lat, lng], 15);
                            marker.setLatLng([lat, lng]);
                        }
                    }
                }

                setTimeout(() => {
                    map.invalidateSize();
                }, 200);
            });


            document.getElementById("saveLocation").addEventListener("click", function() {
                if (!selectedLatLng) {
                    alert("Silakan pilih lokasi terlebih dahulu.");
                    return;
                }
                let lat = selectedLatLng.lat.toFixed(6);
                let lng = selectedLatLng.lng.toFixed(6);
                document.getElementById(selectedTargetInput).value = lat + ", " + lng;
                mapModal.hide();
            });

            // Search Lokasi
            document.getElementById("btnSearchLocation").addEventListener("click", searchLocation);
            document.getElementById("searchLocation").addEventListener("keypress", function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    searchLocation();
                }
            });

            function searchLocation() {
                const query = document.getElementById("searchLocation").value;
                if (!query) {
                    alert("Masukkan nama lokasi terlebih dahulu");
                    return;
                }
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length === 0) {
                            alert("Lokasi tidak ditemukan");
                            return;
                        }
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        selectedLatLng = {
                            lat: lat,
                            lng: lon
                        };
                        map.setView([lat, lon], 15);
                        marker.setLatLng([lat, lon]);
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        alert("Terjadi kesalahan saat mencari lokasi");
                    });
            }

            document.getElementById('mapModal').addEventListener('hidden.bs.modal', function () {
                document.getElementById('searchLocation').value = '';
            });

            // Modal Edit
            document.addEventListener('click', function(e) {
                const button = e.target.closest('.editBtn');
                if (!button) return;

                document.getElementById('old_kode').value = button.dataset.kode;
                document.getElementById('edit_kode').value = button.dataset.kode;
                document.getElementById('edit_nama').value = button.dataset.nama;
                document.getElementById('edit_latlang').value = button.dataset.latlang;
                document.getElementById('edit_akun').value = button.dataset.akun;
                document.getElementById('edit_statusY').checked = button.dataset.status === 'Y';
                document.getElementById('edit_statusN').checked = button.dataset.status === 'N';
                document.getElementById('edit_statusdlY').checked = button.dataset.statusdl === 'Y';
                document.getElementById('edit_statusdlN').checked = button.dataset.statusdl === 'N';
                document.getElementById('edit_aktif1').checked = button.dataset.aktifdl === '1';
                document.getElementById('edit_aktif0').checked = button.dataset.aktifdl === '0';

                new bootstrap.Modal(document.getElementById('editModal')).show();
            });

            // Modal Detail
            let detailMap;
            let detailMarker;
            document.addEventListener('click', function(e) {
                const button = e.target.closest('.detailBtn');
                if (!button) return;
                const latlang = button.dataset.latlang;
                document.getElementById('detail_nama').innerText = button.dataset.nama;
                document.getElementById('detail_kode').innerText = button.dataset.kode;
                document.getElementById('detail_latlang').innerText = latlang || '-';
                document.getElementById('detail_akun').innerText = button.dataset.akun || '-';
                document.getElementById('detail_status').innerHTML =
                    button.dataset.status === 'Y' ?
                    '<div class="col-md-6"><span class="badge bg-success d-flex align-items-center justify-content-center" style="height:24px; padding:0 8px;"><i class="bi bi-check-circle-fill me-1"></i>Ya</span></div>' :
                    '<div class="col-md-6"><span class="badge bg-danger d-flex align-items-center justify-content-center" style="height:24px; padding:0 8px;"><i class="bi bi-x-circle-fill me-1"></i>Tidak</span></div>';

                document.getElementById('detail_statusdl').innerHTML =
                    button.dataset.statusdl === 'Y' ?
                    '<div class="col-md-6"><span class="badge bg-success d-flex align-items-center justify-content-center" style="height:24px; padding:0 8px;"><i class="bi bi-check-circle-fill me-1"></i>Ya</span></div>' :
                    '<div class="col-md-6"><span class="badge bg-danger d-flex align-items-center justify-content-center" style="height:24px; padding:0 8px;"><i class="bi bi-x-circle-fill me-1"></i>Tidak</span></div>';

                document.getElementById('detail_aktifdl').innerHTML =
                    button.dataset.aktifdl === '1' ?
                    '<div class="col-md-6"><span class="badge bg-success d-flex align-items-center justify-content-center" style="height:24px; padding:0 8px;"><i class="bi bi-check-circle-fill me-1"></i>Aktif</span></div>' :
                    '<div class="col-md-6"><span class="badge bg-danger d-flex align-items-center justify-content-center" style="height:24px; padding:0 8px;"><i class="bi bi-x-circle-fill me-1"></i>Tidak Aktif</span></div>';

                const modal = new bootstrap.Modal(document.getElementById('detailModal'));
                modal.show();
                setTimeout(() => {

                    if (!detailMap) {
                        detailMap = L.map('detailMap');
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(detailMap);
                    }

                    if (latlang) {
                        const parts = latlang.split(',');
                        const lat = parseFloat(parts[0]);
                        const lng = parseFloat(parts[1]);
                        detailMap.setView([lat, lng], 15);
                        if (detailMarker) {
                            detailMarker.setLatLng([lat, lng]);
                        } else {
                            detailMarker = L.marker([lat, lng]).addTo(detailMap);
                        }
                    } else {
                        detailMap.setView([0, 0], 2);
                    }
                    detailMap.invalidateSize();
                }, 300);
            });
        });
    </script>
@endsection