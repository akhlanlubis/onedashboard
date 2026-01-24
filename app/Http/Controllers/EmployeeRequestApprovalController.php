<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\EmployeeRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\EmployeeRequestApproval;

class EmployeeRequestApprovalController extends Controller
{
    // Tampilkan semua approval untuk 1 request
    public function index($requestId)
    {
        $requestData = EmployeeRequest::with('approvals.approver')->findOrFail($requestId);

        return view('dashboard.employee_requests.approvals', [
            'requestData' => $requestData
        ]);
    }

    // Aksi approve / reject
    public function updateStatus(Request $request, $approvalId)
    {
        $approval = EmployeeRequestApproval::findOrFail($approvalId);
        $approval->status = $request->status; // 'approved' atau 'rejected'
        $approval->notes = $request->notes ?? null;
        $approval->approved_at = now();
        $approval->save();

        // Update status global di tabel employee_requests
        $employeeRequest = $approval->employeeRequest;

        if ($request->status === 'rejected') {
            $employeeRequest->overall_status = 'rejected';
        } else {
            // Cek apakah semua approval sudah approved
            $pendingCount = $employeeRequest->approvals()
                ->where('status', 'pending')
                ->count();

            if ($pendingCount == 0) {
                $employeeRequest->overall_status = 'approved';
            } else {
                $employeeRequest->overall_status = 'in_progress';
            }
        }

        // Update current approval level
        $nextApproval = $employeeRequest->approvals()
            ->where('status', 'pending')
            ->orderBy('id')
            ->first();

        $employeeRequest->current_approval_level = $nextApproval ? $nextApproval->approver_role : 'Completed';
        $employeeRequest->save();

        return back()->with('success', 'Approval status updated successfully.');
    }

    // public function approveOrReject(Request $request, EmployeeRequest $employeeRequest)
    // {
    //     $validated = $request->validate([
    //         'status' => 'required',
    //         'catatan' => 'nullable|string',
    //     ]);

    //     $role = strtolower(Auth::user()->role->name);

    //     // --- Kadept ---
    //     if (Str::contains($role, 'kadept') && $employeeRequest->status_kadept == 'pending') {
    //         $employeeRequest->status_kadept = $validated['status'];
    //         $employeeRequest->catatan_kadept = $validated['catatan'];
    //         // $employeeRequest->overall_status = 'in_progress';
    //         $employeeRequest->nama_kadept = $request->nama_kadept;
    //         $employeeRequest->tanggal_operasi_kadept = now();

    //         if ($validated['status'] === 'check') {
    //             $employeeRequest->overall_status = 'in_progress';
    //         } elseif ($validated['status'] === 'revision') {
    //             $employeeRequest->overall_status = 'in_progress';
    //         } else {
    //             $employeeRequest->overall_status = 'rejected';

    //             $employeeRequest->status_kadiv = 'rejected';
    //             $employeeRequest->status_kadiv_hr = 'rejected';
    //             $employeeRequest->status_dirut = 'rejected';
    //         }
    //     }
    //     // --- Kadiv (Departemen terkait) ---
    //     elseif (Str::contains($role, 'kadiv') && $employeeRequest->status_kadept == 'check' && $employeeRequest->status_kadiv == 'pending') {
    //         $employeeRequest->status_kadiv = $validated['status'];
    //         $employeeRequest->catatan_kadiv = $validated['catatan'];
    //         $employeeRequest->nama_kadiv = $request->nama_kadiv;
    //         $employeeRequest->tanggal_operasi_kadiv = now();
    //     }
    //     // --- Kadiv HR ---
    //     elseif (Str::contains($role, 'kadiv hr') && $employeeRequest->status_kadiv == 'check' && $employeeRequest->status_kadiv_hr == 'pending') {
    //         $employeeRequest->status_kadiv_hr = $validated['status'];
    //         $employeeRequest->catatan_kadiv_hr = $validated['catatan'];
    //         $employeeRequest->nama_kadiv_hr = $request->nama_kadiv_hr;
    //         $employeeRequest->tanggal_operasi_kadiv_hr = now();
    //     }
    //     // --- Direktur Utama ---
    //     elseif (Str::contains($role, 'direktur utama') && $employeeRequest->status_kadiv_hr == 'check' && $employeeRequest->status_dirut == 'pending') {
    //         $employeeRequest->status_dirut = $validated['status'];
    //         $employeeRequest->catatan_dirut = $validated['catatan'];
    //         $employeeRequest->nama_dirut = $request->nama_dirut;
    //         $employeeRequest->overall_status = 'approved';
    //         $employeeRequest->tanggal_operasi_dirut = now();
    //     } 

    //     // Tentukan hasil akhir
    //     if (
    //         $employeeRequest->status_kadept === 'approved' &&
    //         $employeeRequest->status_kadiv === 'approved' &&
    //         $employeeRequest->status_kadiv_hr === 'approved' &&
    //         $employeeRequest->status_dirut === 'approved'
    //     ) {
    //         $employeeRequest->overall_status = 'approved';
    //     } elseif (
    //         in_array('rejected', [
    //             $employeeRequest->status_kadept,
    //             $employeeRequest->status_kadiv,
    //             $employeeRequest->status_kadiv_hr,
    //             $employeeRequest->status_dirut,
    //         ])
    //     ) {
    //         $employeeRequest->overall_status = 'rejected';
    //     }

    //     $employeeRequest->save();

    //     return back()->with('success', 'Status approval berhasil diperbarui.');
    // }

    public function approveOrReject(Request $request, EmployeeRequest $employeeRequest)
    {
        $validated = $request->validate([
            'status' => 'required',
            'catatan' => 'nullable|string',
        ]);

        $role = strtolower(Auth::user()->role->name);
        $status = $validated['status'];
        $catatan = $validated['catatan'];

        // === Kadept ===
        if (Str::contains($role, 'kadept') && $employeeRequest->status_kadept == 'pending') {
            $employeeRequest->status_kadept = $status;
            $employeeRequest->catatan_kadept = $catatan;
            $employeeRequest->nama_kadept = Auth::user()->name;
            $employeeRequest->tanggal_operasi_kadept = now();
        }

        // === Kadiv ===
        if (Str::contains($role, 'kadiv') && !Str::contains($role, 'hr') && $employeeRequest->status_kadiv == 'pending') {
            $employeeRequest->status_kadiv = $status;
            $employeeRequest->catatan_kadiv = $catatan;
            $employeeRequest->nama_kadiv = Auth::user()->name;
            $employeeRequest->tanggal_operasi_kadiv = now();
        }

        // === Kadiv HR ===
        if (Str::contains($role, 'kadiv hr') && $employeeRequest->status_kadiv_hr == 'pending') {
            $employeeRequest->status_kadiv_hr = $status;
            $employeeRequest->catatan_kadiv_hr = $catatan;
            $employeeRequest->nama_kadiv_hr = Auth::user()->name;
            $employeeRequest->tanggal_operasi_kadiv_hr = now();
        }

        // === Direktur Utama ===
        if (Str::contains($role, 'direktur utama') && $employeeRequest->status_dirut == 'pending') {
            $employeeRequest->status_dirut = $status;
            $employeeRequest->catatan_dirut = $catatan;
            $employeeRequest->nama_dirut = Auth::user()->name;
            $employeeRequest->tanggal_operasi_dirut = now();
            $employeeRequest->overall_status = 'approved';
        }

        // ============================================================
        // == HITUNG STATUS AKHIR (FINAL APPROVAL) ==
        // ============================================================

        // Jika ada 1 saja yang rejected → otomatis rejected
        if (in_array('rejected', [
            $employeeRequest->status_kadept,
            $employeeRequest->status_kadiv,
            $employeeRequest->status_kadiv_hr,
            $employeeRequest->status_dirut
        ])) {
            $employeeRequest->overall_status = 'rejected';
        }
        // Jika semua approved → baru approved
        elseif (
            $employeeRequest->status_kadept === 'approved' &&
            $employeeRequest->status_kadiv === 'approved' &&
            $employeeRequest->status_kadiv_hr === 'approved' &&
            $employeeRequest->status_dirut === 'approved'
        ) {
            $employeeRequest->overall_status = 'approved';
        }
        elseif ($employeeRequest->status_dirut === 'approved') {
            $employeeRequest->overall_status = 'approved';
        } else {
            // Masih proses (karena ada yg pending, revision, check)
            $employeeRequest->overall_status = 'in_progress';
        }

        $employeeRequest->save();

        return back()->with('success', 'Status approval berhasil diperbarui.');
    }
}
