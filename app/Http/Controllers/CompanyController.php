<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $companies = Company::orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return view('dashboard.company.partials.data', [
                'companies' => $companies,
            ]);
        }

        return view('dashboard.company.index', [
            'companies' => $companies,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_company' => 'required|string|max:255',
            'status' => 'required|boolean',
            'logo' => 'nullable|max:2048',
            'alamat' => 'required|string',
            'keterangan' => 'required|string|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $validatedData['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $company = Company::create($validatedData);

        LogHelper::add('Create Company', 'Buat data perusahaan', $company);

        return redirect()->route('index.company')->with('success', 'Data has been added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        return view('dashboard.company.detail', [
            'company' => $company,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        return view('dashboard.company.update', [
            'company' => $company,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $rules = [
            'nama_company' => 'required|string|max:255',
            'status' => 'required|boolean',
            'logo' => 'nullable|max:2048',
            'alamat' => 'required|string',
            'keterangan' => 'required|string|max:255',
        ];

        $validatedData = $request->validate($rules);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $logo = $request->file('logo')->store('logo', 'public');
            $validatedData['logo'] = $logo;
        }

        $company->update($validatedData);

        return redirect()->route('companies.detail', $company->id)->with('success', 'Data berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::delete($company->logo);
        }

        $company->delete();

        return redirect()->route('index.company')->with('success', 'Data has been deleted!');
    }
}
