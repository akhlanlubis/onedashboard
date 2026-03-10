<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use App\Models\ResignationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LeaveController extends Controller
{
    public function indexLeave()
    {
        $startDate = Carbon::now()->subMonth()->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $leaveByLocation = LeaveRequest::query()
            ->join('users', 'users.id', '=', 'leave_requests.user_id')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
            ->select(
                'employees.bagian',
                'leave_requests.status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('employees.bagian', 'leave_requests.status')
            ->get();

        $resignationRequestByLocation = ResignationRequest::query()
            ->join('users', 'users.id', '=', 'resignation_requests.user_id')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->whereBetween('resignation_requests.created_at', [$startDate, $endDate])
            ->select(
                'employees.bagian',
                'resignation_requests.status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('employees.bagian', 'resignation_requests.status')
            ->get();

        return view('dashboard.hrd.leave_permissions.index', [
            'employees' => Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
            'leaveRequests' => LeaveRequest::query()->whereBetween('created_at', [$startDate, $endDate])->latest('created_at')->get(),
            'resignationRequests' => ResignationRequest::query()->whereBetween('created_at', [$startDate, $endDate])->latest('created_at')->get(),
            'resignationRequestsIsApproved' => ResignationRequest::query()->whereBetween('created_at', [$startDate, $endDate])->where('status', 'approved')->latest('created_at')->get(),
            'leaveByLocation' => $leaveByLocation,
            'resignationRequestByLocation' => $resignationRequestByLocation,
        ]);
    }

    public function indexLeaveList()
    {
        $startDate = Carbon::now()->subMonth()->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $location = request()->get('location');

        if ($location) {
            $leaveRequests = LeaveRequest::query()
                ->join('users', 'users.id', '=', 'leave_requests.user_id')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                ->where('employees.bagian', request()->get('location'))
                ->where('leave_requests.status_supervisor', 'approved')
                ->select(
                    'users.name as user_name',
                    'employees.bagian',
                    'leave_requests.*',
                )
                ->get();

            $resignationRequests = ResignationRequest::query()
                ->join('users', 'users.id', '=', 'resignation_requests.user_id')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->whereBetween('resignation_requests.created_at', [$startDate, $endDate])
                ->where('employees.bagian', request()->get('location'))
                ->select(
                    'users.name as user_name',
                    'employees.bagian',
                    'resignation_requests.*',
                )
                ->get();

            // ORM
            /*
            $resignationRequestss = ResignationRequest::with('user')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('user.employee', function ($q) {
                    $q->where('bagian', request()->get('location'));
                })
                ->latest()
                ->get();
            */
        } else {
            $leaveRequests = LeaveRequest::where('status_supervisor', 'approved')->latest()->get();
            $resignationRequests = ResignationRequest::latest()->get();
        }

        return view('dashboard.hrd.leave_permissions.leave.index', [
            'leaveRequests' => $leaveRequests,
            'resignationRequests' => $resignationRequests,
            'activeTab' => request()->get('tab'),
        ]);
    }

    public function indexLeaveRequest()
    {
        return view('dashboard.hrd.leave_permissions.leave.create', [
            'employees' => Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
        ]);
    }

    public function storeLeaveRequest(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|string',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            $validatedData['attachment'] = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $leaveRequest = LeaveRequest::create($validatedData);

        // ===============================
        // GENERATE BARCODE / QR
        // ===============================
        $barcodeContent = json_encode([
            'leave_id' => $leaveRequest->id,
            'user_id' => $leaveRequest->user_id,
            'type' => $leaveRequest->type,
            'start_date' => $leaveRequest->start_date,
            'end_date' => $leaveRequest->end_date,
            'status' => $leaveRequest->status,
        ]);

        $barcodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($barcodeContent);

        // Simpan barcode ke DB
        $leaveRequest->update([
            'barcode_text' => $barcodeUrl,
        ]);

        if ($request->filled('delegations')) {
            $leaveRequest->delegations()->createMany(
                collect($request->delegations)
                    ->filter(fn($d) => ! empty($d['task_title']))
                    ->toArray()
            );
        }

        return redirect()->route('profile')->with('success', 'Leave request has been submitted!');
    }

    public function editLeaveRequest(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.edit', [
            'leaveRequest' => $leaveRequest,
            'users' => User::all(),
        ]);
    }

    public function updateLeaveRequest(Request $request, LeaveRequest $leaveRequest)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|string',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            if ($leaveRequest->attachment) {
                Storage::disk('public')->delete($leaveRequest->attachment);
            }

            $validatedData['attachment'] = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $leaveRequest->update($validatedData);

        if ($request->filled('delegations')) {
            $leaveRequest->delegations()->delete();

            $leaveRequest->delegations()->createMany(
                collect($request->delegations)
                    ->filter(fn($d) => ! empty($d['task_title']))
                    ->toArray()
            );
        }

        return redirect()->route('profile')->with('success', 'Leave request has been updated!');
    }

    public function destroyLeaveRequest(LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->attachment) {
            Storage::disk('public')->delete($leaveRequest->attachment);
        }

        $leaveRequest->delete();

        return redirect()->route('profile')->with('success', 'Leave request has been deleted!');
    }

    public function indexLeaveRequestForm(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.leave_form', [
            'leaveRequest' => $leaveRequest->load('delegations'),
        ]);
    }

    public function listLeaveRequests()
    {
        $employees = Employee::with('user')
            ->where('PENILAI_1', Auth::user()->nik)
            ->where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->get();

        $userIds = $employees->pluck('user.id');

        $leaveRequests = LeaveRequest::whereIn('user_id', $userIds)->get();
        $resignationRequests = ResignationRequest::whereIn('user_id', $userIds)->get();

        return view('dashboard.hrd.leave_permissions.leave.list_of_leave', [
            'leaveRequests' => $leaveRequests,
            'resignationRequests' => $resignationRequests,
        ]);
    }

    public function showLeaveRequest(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.detail', [
            'leaveRequest' => $leaveRequest->load('delegations'),
        ]);
    }

    public function updateLeaveRequestStatus(Request $request, LeaveRequest $leaveRequest)
    {
        $status = $request->status_supervisor == 'rejected' ? 'rejected' : 'pending';

        $leaveRequest->update([
            'approved_by_supervisor' => Auth::user()->id,
            'approved_at_supervisor' => now(),
            'status_supervisor' => $request->status_supervisor,
            'status' => $status,
        ]);

        // ===============================
        // GENERATE QR CODE (AUTO)
        // ===============================
        $qrContent = json_encode([
            'leave_id' => $leaveRequest->id,
            'status' => $leaveRequest->status,
            'status_supervisor' => $leaveRequest->status_supervisor,
            'approved_by_supervisor' => Auth::user()->name,
            'approved_at' => $leaveRequest->approved_at_supervisor,
        ]);

        // QR Code
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($qrContent);

        // Simpan URL QR ke DB
        $leaveRequest->update([
            'barcode_text_supervisor' => $qrUrl,
        ]);

        return back()->with('success', 'Permohonan cuti berhasil disetujui');
    }

    public function updateLeaveRequestStatusHr(Request $request, LeaveRequest $leaveRequest)
    {
        $status = $request->status_hr == 'rejected' ? 'rejected' : 'approved';

        $leaveRequest->update([
            'approved_by_hr' => Auth::user()->id,
            'approved_at_hr' => now(),
            'status_hr' => $request->status_hr,
            'status' => $status,
        ]);

        // ===============================
        // GENERATE QR CODE (AUTO)
        // ===============================
        $qrContent = json_encode([
            'leave_id' => $leaveRequest->id,
            'status' => $leaveRequest->status,
            'status_hr' => $leaveRequest->status_hr,
            'approved_by_hr' => Auth::user()->name,
            'approved_at' => $leaveRequest->approved_at_hr,
        ]);

        // QR Code
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($qrContent);

        // Simpan URL QR ke DB
        $leaveRequest->update([
            'barcode_text_hr' => $qrUrl,
        ]);

        return back()->with('success', 'Permohonan cuti berhasil disetujui');
    }

    public function leaveRequestDetail(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.approved_or_reject_by_hr', [
            'leaveRequest' => $leaveRequest,
        ]);
    }
}
