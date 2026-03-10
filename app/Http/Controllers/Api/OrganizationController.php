<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrganizationController extends Controller
{
    public function index () {
        $organizations = Organization::with('employeeApplicant')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($organizations) {
                return [
                    'id' => $organizations->id,
                    'employee_applicant' => $organizations->employeeApplicant?->nama,
                    'organization_name' => $organizations->organization_name,
                    'role' => $organizations->role,
                    'description' => $organizations->description,
                    'start_date' => $organizations->start_date,
                    'end_date' => $organizations->end_date,
                    'is_current' => $organizations->is_current,
                    'location' => $organizations->location
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $organizations
        ]);
    }

    public function show ($employee_id) {
        $organization = Organization::where('employee_applicant_id', $employee_id)->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $organization
        ]);
    }

    public function create (Request $request) {
        $validator = Validator::make($request->all(), [
            'employee_applicant_id' => 'required',
            'organization_name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'description' => 'string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            // 'end_date' => 'required_unless:is_current,true|date',
            'is_current' => 'boolean',
            'location' => 'string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $organization = Organization::create([
            'employee_applicant_id' => $request->employee_applicant_id,
            'organization_name' => $request->organization_name,
            'role' => $request->role,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_current' => $request->is_current ?? 0,
            'location' => $request->location
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pengalaman Organisasi berhasil di simpan',
            'data' => $organization
        ], 201);
    }
}
