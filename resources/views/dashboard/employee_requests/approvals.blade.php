@extends('dashboard.partials.layouts.master')

@section('title', 'Pengajuan karyawan')

@section('title-sub', 'Pages')
@section('pagetitle', 'Pengajuan karyawan')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Approval Progress: {{ $requestData->posisi }}</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Level</th>
                    <th>Approver</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Approved At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requestData->approvals as $approval)
                    <tr>
                        <td>{{ $approval->approver_role }}</td>
                        <td>{{ $approval->approver->name ?? '-' }}</td>
                        <td>
                            @if ($approval->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif ($approval->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>{{ $approval->notes ?? '-' }}</td>
                        <td>{{ $approval->approved_at ?? '-' }}</td>
                        <td>
                            @if ($approval->status == 'pending' && Auth::id() == $approval->approver_id)
                                <form method="POST" action="{{ route('employee_requests.approvals.update', $approval->id) }}">
                                    @csrf
                                    <button name="status" value="approved" class="btn btn-success btn-sm">Approve</button>
                                    <button name="status" value="rejected" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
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
