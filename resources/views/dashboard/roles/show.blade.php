@extends('dashboard.partials.layouts.master')

@section('title', 'Role')

@section('title-sub', 'Pages')
@section('pagetitle', 'Role')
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
                                    <label for="firstNameLayout1" class="mb-2 mb-lg-0 text-muted">Role:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ ucfirst($role->name) }}</p>
                                </div>
                            </div>
                            <div class="row mb-6">
                                <div class="col-3">
                                    <label for="firstNameLayout2" class="mb-2 mb-lg-0 text-muted">Deskripsi:</label>
                                </div>
                                <div class="col-9">
                                    <p class="mb-0 fw-medium">{{ $role->description }}</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-3">
                                    <a href="#"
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
