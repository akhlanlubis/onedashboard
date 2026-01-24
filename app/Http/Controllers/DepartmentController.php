<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        LogHelper::add('Index Button', 'Menampilkan data department');

        $departments = Department::latest()->get();
        
        if ($request->ajax()) {
            return view('dashboard.department.partials.table', compact('departments'))->render();
        }

        return view('dashboard.department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        LogHelper::add('Create Button', 'Membuat data department');
        return view('dashboard.department.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'status' => 'required|boolean',
            'description' => 'max:255'
        ]);

        $department = Department::create($validatedData);

        LogHelper::add('Create Button', 'Menyimpan data department', $department);

        return redirect()->route('department.index')->with('success', 'Data has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        LogHelper::add('Show Button', 'Menampilkan detail data department');

        return view('dashboard.department.show', [
            'department' => $department
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        LogHelper::add('Edit Button', 'Menampilkan form edit');

        return view('dashboard.department.edit', [
            'department' => $department
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $rules = [
            'name' => 'required|max:255',
            'status' => 'required|boolean',
            'description' => 'max:255'
        ];

        $validatedData = $request->validate($rules);

        $department->update($validatedData);

        LogHelper::add('Update Data', 'Menyimpan data hasil update', $department);

        return redirect()->route('department.index')->with('success', 'Data has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        $department->delete();

        LogHelper::add('Delete Button', 'Menghapus data', $department);

        return redirect()->route('department.index')->with('success', 'Data has been created');
    }
}
