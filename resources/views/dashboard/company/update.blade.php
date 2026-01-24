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
                    <div class="card-body p-6">
                        <form action="{{ route('companies.update', $company->id) }}" method="POST" class="py-4" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-5">
                                <div class="col-lg-6">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="labelInputRequired" class="form-label">Nama Perusahaan<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Nama Perusahaan" class="form-control"
                                            id="labelInputRequired" required value="{{ $company->nama_company }}"
                                            name="nama_company">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="validationCustom04" class="form-label">Status</label>
                                    <select id="gender-choice" name="status">

                                        @if ($company->status == 1)
                                            <option value="1" selected>Aktif</option>
                                            <option value="0">Tidak Aktif</option>
                                        @else
                                            <option value="1">Aktif</option>
                                            <option value="0" selected>Tidak Aktif</option>
                                        @endif

                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label for="alamat" class="form-label">Alamat<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <input class="form-control form-control-icon" id="alamat" placeholder="Address"
                                            required value="{{ $company->alamat }}" name="alamat">
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label for="keterangan" class="form-label">Keterangan<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="keterangan" id="keterangan" cols="30" rows="10">{{ $company->keterangan }}</textarea>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label for="logo" class="form-label">Logo<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <input type="hidden" name="oldLogo" value="{{ $company->logo }}">
                                        <input type="file" id="logo" name="logo"
                                            class="form-control form-control-icon @error('logo') is-invalid @enderror" accept="image/*"
                                            value="{{ old('logo', $company->logo) }}">

                                        @error('logo')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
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
