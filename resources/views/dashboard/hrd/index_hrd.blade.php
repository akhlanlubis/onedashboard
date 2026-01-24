@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Calon Pegawai')

@section('title-sub', 'List')
@section('pagetitle', 'HRD')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/prismjs/themes/prism-coy.min.css') }}">
@endsection
@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <h5 class="card-title mb-0 flex-grow-1">Daftar Calon Pegawai PT. Farika Riau Perkasa</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-6">
                            <ul class="nav nav-pills" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                        data-bs-target="#profile-tab-pane" type="button" role="tab"
                                        aria-controls="profile-tab-pane" aria-selected="false">Eligible Candidates</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="information-tab" data-bs-toggle="tab"
                                        data-bs-target="#information-tab-pane" type="button" role="tab"
                                        aria-controls="information-tab-pane" aria-selected="true">Not Eligible
                                        Candidates</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                                aria-labelledby="profile-tab" tabindex="0">
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nomor</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Bagian Yang Dilamar</th>
                                                <th scope="col">Perusahaan Yang Dilamar</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($eligibles as $applicant)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ $applicant->user->name }}</td>
                                                    <td>{{ $applicant->JABATAN }}</td>
                                                    <td>{{ $applicant->company->nama_company }}</td>
                                                    <td>
                                                        @if ($applicant->status == 'rejected')
                                                            <span
                                                                class="badge bg-danger">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</span>
                                                        @elseif ($applicant->status == 'pending_test_kelayakan')
                                                            <span class="badge bg-success">Menunggu Hasil Tes</span>
                                                        @elseif ($applicant->status == 'lolos_test_kelayakan')
                                                            <span class="badge bg-success">Menunggu Hasil Wawancara</span>
                                                        @else
                                                            <span
                                                                class="badge bg-success">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="hstack gap-3">
                                                            <a href="{{ route('lihat_hasil_wawancara', $applicant->NIK) }}"
                                                                class="btn btn-light-success border-success">
                                                                Lihat Hasil Wawancara
                                                            </a>

                                                            @php
                                                                $result = strtolower(str_replace(' ', '_', $applicant->user->name)); 
                                                            @endphp

                                                            <a href="{{ route('lihat_hasil_tes', $result) }}"
                                                                class="btn btn-light-secondary border-secondary">
                                                                Lihat Hasil Tes
                                                            </a>

                                                            <a href="{{ route('hrd.candidate.show', encrypt($applicant->id)) }}"
                                                                class="btn btn-light-info border-info">
                                                                Lihat Detail Rekrutmen
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">Tidak ada data pelamar.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="information-tab-pane" role="tabpanel"
                                aria-labelledby="information-tab" tabindex="0">
                                <div class="table-responsive" data-simplebar>
                                    <table class="table text-nowrap table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nomor</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Bagian Yang Dilamar</th>
                                                <th scope="col">Perusahaan Yang Dilamar</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @forelse ($not_eligibles as $applicant)
                                                <tr>
                                                    <td class="fw-medium">{{ $loop->iteration }}</td>
                                                    <td>{{ $applicant->user->name }}</td>
                                                    <td>{{ $applicant->JABATAN }}</td>
                                                    <td>{{ $applicant->company->nama_company }}</td>
                                                    <td>
                                                        @if ($applicant->status == 'rejected')
                                                            <span
                                                                class="badge bg-danger">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</span>
                                                        @else
                                                            <span
                                                                class="badge bg-success">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="hstack gap-3">
                                                            <a href="{{ route('hrd.candidate.show', $applicant->id) }}"
                                                                class="btn btn-light-info border-info">
                                                                Lihat Detail Rekrutmen
                                                            </a>

                                                            <form action="/eligible/{{ $applicant->id }}" method="POST"
                                                                style="display:inline;">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-light-success border-success"
                                                                    onclick="return confirm('Anda Yakin?')">
                                                                    Pindahkan Ke Eligible
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">Tidak ada data pelamar.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </main>
@endsection

@section('js')

    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/sortablejs/Sortable.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/ui/modal.init.js') }}"></script>
    <!--App js-->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
