@extends('dashboard.partials.layouts.master')

@section('title', 'Daftar Calon Pegawai')

@section('title-sub', 'List')
@section('pagetitle', 'Modal')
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

                        <p class="text-muted mb-4">
                            Berikut adalah daftar kandidat yang telah melamar untuk bergabung bersama PT. Farika Riau
                            Perkasa.
                        </p>
                        <div class="table-responsive" data-simplebar>
                            <table class="table text-nowrap table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Nomor</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Tempat, Tanggal Lahir</th>
                                        <th scope="col">Nomor Hp</th>
                                        <th scope="col">Perusahaan Yang Dilamar</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($applicants as $applicant)
                                        <tr>
                                            <td class="fw-medium">{{ $loop->iteration }}</td>
                                            <td>{{ $applicant->nama }}</td>
                                            <td>{{ $applicant->tempat_lahir }}, {{ $applicant->tanggal_lahir }}</td>
                                            <td>{{ $applicant->nomor_hp }}</td>
                                            <td>{{ $applicant->company->nama_company }}</td>
                                            <td>
                                                @if ($applicant->status == 'rejected')
                                                    <span
                                                        class="btn btn-light-danger border-danger">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</span>
                                                @else
                                                    <span
                                                        class="btn btn-light-success border-success">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="hstack gap-3">
                                                    <a href="{{ route('hrd.candidate.show', $applicant->id) }}"
                                                        class="btn btn-light-success border-success">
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
