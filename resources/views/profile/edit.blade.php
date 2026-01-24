@extends('dashboard.partials.layouts.master')

@section('title', 'Profile Settings')

@section('title-sub', 'Pages')
@section('pagetitle', 'Profile Settings')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center gap-3">
                        <ul class="nav nav-pills" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                    data-bs-target="#profile-tab-pane" type="button" role="tab"
                                    aria-controls="profile-tab-pane" aria-selected="false">Profile Information</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="information-tab" data-bs-toggle="tab"
                                    data-bs-target="#information-tab-pane" type="button" role="tab"
                                    aria-controls="information-tab-pane" aria-selected="true">Personal Data</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="password-tab" data-bs-toggle="tab"
                                    data-bs-target="#password-tab-pane" type="button" role="tab"
                                    aria-controls="password-tab-pane" aria-selected="true">Password</button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                                aria-labelledby="profile-tab" tabindex="0">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        @include('profile.partials.profile_information')
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="information-tab-pane" role="tabpanel"
                                aria-labelledby="information-tab" tabindex="0">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        @include('profile.partials.update-profile-information-form')
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="password-tab-pane" role="tabpanel" aria-labelledby="password-tab"
                                tabindex="0">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        @include('profile.partials.update-password-form')
                                    </div>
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
