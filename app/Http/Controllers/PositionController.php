<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        LogHelper::add('Index Button', 'Menampilkan data position');

        if ($request->ajax()) {
            return view('dashboard.position.partials.data', [
                'positions' => Position::latest()->get()
            ]);
        }

        return view('dashboard.position.index', [
            'positions' => Position::latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        LogHelper::add('Create Button', 'Membuat data position');
        return view('dashboard.position.create');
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

        $position = Position::create($validatedData);

        LogHelper::add('Create Button', 'Menyimpan data position', $position);

        return redirect()->route('position.index')->with('success', 'Data has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        LogHelper::add('Show Button', 'Menampilkan detail data position');

        return view('dashboard.position.show', [
            'position' => $position
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        LogHelper::add('Edit Button', 'Menampilkan form edit');

        return view('dashboard.position.edit', [
            'position' => $position
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Position $position)
    {
        $rules = [
            'name' => 'required|max:255',
            'status' => 'required|boolean',
            'description' => 'max:255'
        ];

        $validatedData = $request->validate($rules);

        $position->update($validatedData);

        LogHelper::add('Update Data', 'Menyimpan data hasil update', $position);

        return redirect()->route('position.index')->with('success', 'Data has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        $position->delete();

        LogHelper::add('Delete Button', 'Menghapus data', $position);

        return redirect()->route('position.index')->with('success', 'Data has been created');
    }
}
