<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        LogHelper::add('Index Button', 'Menampilkan data divisi');

        if ($request->ajax()) {
            return view('dashboard.division.partials.data', [
                'divisions' => Division::latest()->get()
            ])->render();
        }

        return view('dashboard.division.index', [
            'divisions' => Division::latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        LogHelper::add('Create Button', 'Membuat data divisi');

        if ($request->ajax()) {
            return view('dashboard.division.partials.create');
        }

        return view('dashboard.division.create');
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

        $division = Division::create($validatedData);

        LogHelper::add('Create Button', 'Menyimpan data divisi', $division);

        return redirect()->route('division.index')->with('success', 'Data has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Division $division)
    {
        LogHelper::add('Show Button', 'Menampilkan detail data divisi');

        return view('dashboard.division.show', [
            'division' => $division
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Division $division)
    {

        LogHelper::add('Edit Button', 'Menampilkan form edit');

        return view('dashboard.division.edit', [
            'division' => $division
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Division $division)
    {
        $rules = [
            'name' => 'required|max:255',
            'status' => 'required|boolean',
            'description' => 'max:255'
        ];

        $validatedData = $request->validate($rules);

        $division->update($validatedData);

        LogHelper::add('Update Data', 'Menyimpan data hasil update', $division);

        return redirect()->route('division.index')->with('success', 'Data has been updates');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Division $division)
    {
        $division->delete();
        
        LogHelper::add('Delete Button', 'Menghapus data', $division);

        return redirect()->route('division.index')->with('success', 'Data has been created');
    }
}
