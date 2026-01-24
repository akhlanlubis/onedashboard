@extends('dashboard.partials.layouts.master')

@section('title', 'Details Resignation')
@section('title-sub', 'Pages')
@section('pagetitle', 'Details Resignation')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 mx-auto">

                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Detail Pengajuan Resign</h5>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped mb-0">
                            <tbody>
                                <tr>
                                    <th>Alasan</th>
                                    <td>{{ $resignationRequest->reason }}</td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if ($resignationRequest->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($resignationRequest->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif ($resignationRequest->status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Reviewed By</th>
                                    <td>{{ $resignationRequest->reviewed_by ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Reviewed At</th>
                                    <td>
                                        {{ $resignationRequest->reviewed_at
                                            ? \Carbon\Carbon::parse($resignationRequest->reviewed_at)->format('d M Y H:i')
                                            : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Approved By</th>
                                    <td>{{ $resignationRequest->approved_by ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Approved At</th>
                                    <td>
                                        {{ $resignationRequest->approved_at
                                            ? \Carbon\Carbon::parse($resignationRequest->approved_at)->format('d M Y H:i')
                                            : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Lampiran</th>
                                    <td>
                                        @if ($resignationRequest->attachment)
                                            <a href="{{ asset('storage/' . $resignationRequest->attachment) }}"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-download"></i> Download File
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>{{ \Carbon\Carbon::parse($resignationRequest->created_at)->format('d M Y H:i') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </main>
@endsection
