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
                    <div class="card-body p-6">
                        <form action="/dashboard/roles/{{ $role->id }}" method="POST" class="py-4">
                            @csrf
                            @method('PUT')

                            <div class="row g-5">
                                <div class="col-lg-12">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="name" class="form-label">Role<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Role" class="form-control" id="name"
                                            required name="name" value="{{ old('role', $role->name) }}">
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label for="description" class="form-label">Deskripsi<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="description" id="description" cols="30" rows="10">{{ old('description', $role->description) }}</textarea>
                                    </div>
                                </div>

                                <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                    <button type="button"
                                        onclick="if (document.referrer !== '') { history.back(); } else { window.location.href='{{ url('/') }}'; }"
                                        class="btn btn-light-dark text-body">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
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
