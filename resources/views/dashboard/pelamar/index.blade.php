@extends('dashboard.partials.layouts.master')

@section('title', 'Status Lamaran')

@section('title-sub', 'Dashboard')
@section('pagetitle', 'Status')

@section('content')

    <div id="layout-wrapper">

        <div class="row">
            <div class="col-xxl-12 col-xl-12 col-sm-12">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="h-80px w-80px bg-success bg-opacity-10 position-absolute top-0 end-0 blur-md">
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-10">
                            <div>
                                <p class="text-muted mb-5">Status Lamaran</p>
                                <h3 class="mb-0 fw-medium">{{ ucwords(str_replace('_', ' ', $applicant->status)) }}</h3>
                            </div>
                            @if ($applicant->status == 'rejected')
                                <div
                                    class="h-50px w-50px position-relative d-flex justify-content-center align-items-center bg-danger text-white fs-4 rounded-pill">
                                    <i class="bi bi-x-circle"></i>
                                </div>
                            @else
                                <div
                                    class="h-50px w-50px position-relative d-flex justify-content-center align-items-center bg-success text-white fs-4 rounded-pill">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    <img src="{{ asset('assets/images/dashboard/academy-bg2.png') }}" alt="Academy Image"
                        class="position-absolute bottom-0 right  h-100 w-100 object-fit-cover  opacity-5">
                </div>
            </div>
        </div>
    </div>

    </main>
@endsection

@section('js')

    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <!-- File js -->
    <script src="{{ asset('assets/js/dashboard/e-commerce.init.js') }}"></script>
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>

@endsection
