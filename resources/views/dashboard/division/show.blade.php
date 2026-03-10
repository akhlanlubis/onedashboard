@extends('dashboard.partials.layouts.master')

@section('title', 'Nama Divisi')

@section('title-sub', 'Pages')
@section('pagetitle', 'Nama Divisi')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fs-16 mb-5">Informasi Detail</h6>

                        <div class="mb-8">
                            <div class="row my-3">
                                <div class="col-3">
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Nama Divisi:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $division->name }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Status:</label>
                                </div>
                                <div class="col-9">
                                    {!! ($division->status) ? '<span class="btn btn-light-success border-success">Aktif</span>' : '<span class="btn btn-light-danger border-danger">Tidak Aktif</span>' !!}
                                </div>
                            </div>
                            <div class="row mb-6">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Deskripsi:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $division->description }}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-3">
                                    <a href="{{ route('division.edit', $division->id) }}"
                                        class="btn btn-light-success border-success text-body">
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
