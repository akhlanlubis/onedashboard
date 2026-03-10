@extends('dashboard.partials.layouts.master')

@section('title', 'Resignation')

@section('title-sub', 'Pages')
@section('pagetitle', 'Resignation')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-10 mx-auto">

                <div class="card shadow-sm rounded-3">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white">Buat Pengajuan Resign</h5>
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('resignation_request.update', $resignationRequest->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('patch')

                            {{-- User --}}
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                            <input type="hidden" name="resign_date" value="{{ Carbon\Carbon::now() }}">

                            {{-- Reason --}}
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror"
                                    placeholder="Describe your leave reason (optional)...">{{ old('reason', $resignationRequest->reason) }}</textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Attachment --}}
                            <div class="mb-3">
                                <label class="form-label me-3">Attachment</label>

                                @if ($resignationRequest->attachment)
                                    <a href="{{ asset('storage/' . $resignationRequest->attachment) }}">
                                        <span
                                            class="badge border border-primary text-primary"><i class="bi bi-download"></i> Download surat pengunduran diri yang telah di upload</span>
                                    </a>

                                    <input type="hidden" name="old_attachment"
                                        value="{{ $resignationRequest->attachment }}">
                                @endif

                                <input type="file" name="attachment"
                                    class="form-control @error('attachment') is-invalid @enderror" accept=".doc,.docx" required>
                                <small class="text-muted">Upload resignation letter. Download the template <a
                                        href="{{ asset('assets/files/template_resignation_letter.doc') }}">here</a>.</small>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Buttons --}}
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Submit Leave Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </main>

@endsection
