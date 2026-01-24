@extends('dashboard.partials.layouts.master')

@section('title', 'Penilaian')

@section('title-sub', 'Pages')
@section('pagetitle', 'Penilaian')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card">
                    <div class="card-body p-6">
                        <form action="/dashboard/evaluations/{{ $evaluation->id }}" method="POST" class="py-4"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-5">
                                <div class="col-3">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="NIK" class="form-label">NIK<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="NIK" class="form-control" id="NIK" required
                                            name="NIK" value="{{ $evaluation->NIK }}">
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="NIKPENILAI" class="form-label">NIK Penilai<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="NIK Penilai" class="form-control" id="NIKPENILAI"
                                            required name="NIKPENILAI" value="{{ $evaluation->NIKPENILAI }}">
                                    </div>
                                </div>

                                <div class="col-3">
                                    <label for="validationCustom04" class="form-label">Jenis</label>
                                    <select id="status-choice" name="JENIS">
                                        @if ($evaluation->JENIS == 'TEAMWORK')
                                            <option value="TEAMWORK" selected>TEAMWORK</option>
                                            <option value="ATTITUDE">ATTITUDE</option>
                                            <option value="INOVATIF/KREATIF">INOVATIF/KREATIF</option>
                                            <option value="INISIATIF">INISIATIF</option>
                                        @elseif ($evaluation->JENIS == 'ATTITUDE')
                                            <option value="TEAMWORK">TEAMWORK</option>
                                            <option value="ATTITUDE" selected>ATTITUDE</option>
                                            <option value="INOVATIF/KREATIF">INOVATIF/KREATIF</option>
                                            <option value="INISIATIF">INISIATIF</option>
                                        @elseif ($evaluation->JENIS == 'INOVATIF/KREATIF')
                                            <option value="TEAMWORK">TEAMWORK</option>
                                            <option value="ATTITUDE">ATTITUDE</option>
                                            <option value="INOVATIF/KREATIF" selected>INOVATIF/KREATIF</option>
                                            <option value="INISIATIF">INISIATIF</option>
                                        @else
                                            <option value="TEAMWORK">TEAMWORK</option>
                                            <option value="ATTITUDE">ATTITUDE</option>
                                            <option value="INOVATIF/KREATIF">INOVATIF/KREATIF</option>
                                            <option value="INISIATIF" selected>INISIATIF</option>
                                        @endif
                                    </select>
                                    <div class="invalid-feedback">
                                        Silahkan Pilih.
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="tab-pane fade show active" id="html-label-input-required" role="tabpanel"
                                        aria-labelledby="html-label-input-required-tab" tabindex="0">
                                        <label for="NILAI" class="form-label">Nilai<span
                                                class="text-danger ms-1">*</span></label>
                                        <input type="text" placeholder="Nilai" class="form-control" id="NILAI"
                                            required name="NILAI" value="{{ $evaluation->NILAI }}"> 
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <label for="CATATAN" class="form-label">Catatan<span
                                            class="text-danger ms-1">*</span></label>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-icon" name="CATATAN" id="CATATAN" cols="30" rows="10">{{ $evaluation->CATATAN }}</textarea>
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
