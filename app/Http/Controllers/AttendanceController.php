<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\DailyAttendance;
use App\Models\MsAttendanceLocation;

class AttendanceController extends Controller
{
    public function indexAttendance(Request $request)
    {
        $query = DailyAttendance::query();

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('tanggal', [
                $request->from_date,
                $request->to_date,
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('tanggal', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('tanggal', '<=', $request->to_date);
        } else {
            $query->whereDate('tanggal', Carbon::today());
        }

        $attendances = $query->orderBy('tanggal', 'desc')->get();

        return view('dashboard.employee.attendance.index', [
            'attendances' => $attendances,
            'ms_attendance_locations' => MsAttendanceLocation::orderBy('location_name')->get(),
        ]);
    }

    public function showAttendance($id)
    {
        $attendance = DailyAttendance::findOrFail(decrypt($id));

        return view('dashboard.employee.attendance.detail', [
            'attendance' => $attendance,
        ]);
    }
}
