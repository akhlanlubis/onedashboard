<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use Illuminate\Support\Facades\Validator;

class WorkExperienceController extends Controller
{
    public function index () {
        $work_experiences = WorkExperience::with('employeeApplicant')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($work_experiences) {
                return [
                    'id' => $work_experiences->id,
                    'employee_id' => $work_experiences->employeeApplicant?->id,
                    'employee_applicant' => $work_experiences->employeeApplicant?->nama,
                    'company_name' => $work_experiences->company_name,
                    'position' => $work_experiences->position,
                    'job_description' => $work_experiences->job_description,
                    'start_date' => $work_experiences->start_date,
                    'end_date' => $work_experiences->end_date,
                    'is_current' => $work_experiences->is_current,
                    'location' => $work_experiences->location
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $work_experiences
        ]);
    }

    public function show ($employee_id) {
        $work_experience = WorkExperience::where('employee_applicant_id', $employee_id)->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $work_experience
        ]);
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_applicant_id' => 'required',
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'job_description' => 'string|max:255',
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

        $work_experiences = WorkExperience::create([
            'employee_applicant_id' => $request->employee_applicant_id,
            'company_name' => $request->company_name,
            'position' => $request->position,
            'job_description' => $request->job_description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_start,
            'is_current' => $request->is_current,
            'location' => $request->location
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pengalaman kerja berhasil di simpan',
            'data' => $work_experiences
        ], 201);
    }
}
