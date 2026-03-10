<?php

namespace App\Http\Controllers\Api;

use App\Models\Company;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    public function index () {
        $companies = Company::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $companies
        ]);
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_company' => 'required|string|max:255',
            'status' => 'required|boolean',
            'logo' => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
            'alamat' => 'required|string',
            'keterangan' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $logo = null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store('logo', 'public');
        }

        $company = Company::create([
            'nama_company' => $request->nama_company,
            'status' => $request->status,
            'logo' => $logo,
            'alamat' => $request->alamat,
            'keterangan' => $request->keterangan
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pendaftaran perusahaan berhasil.',
            'data' => $company
        ], 201);
    }
}
