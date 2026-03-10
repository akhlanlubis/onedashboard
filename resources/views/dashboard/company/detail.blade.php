@extends('dashboard.partials.layouts.master')

@section('title', 'Nama Perusahaan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Nama Perusahaan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo {{ $company->nama_company }}"
                                class="rounded-circle border border-2"
                                style="width: 64px; height: 64px; object-fit: cover;">
                            <div>
                                <h4 class="fw-bold mb-0">{{ $company->nama_company }}</h4>
                                <small class="text-muted">Profil Perusahaan</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Kontak</h6>

                        <div class="mb-8">
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Nama Perusahaan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $company->nama_company }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Alamat:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $company->alamat }}</p>
                                </div>
                            </div>
                            <div class="row mb-6">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Keterangan:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $company->keterangan }}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-3">
                                    <a href="{{ route('companies.edit', $company->id) }}"
                                        class="btn btn-light text-body">
                                        Ubah Data
                                    </a>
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

    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
