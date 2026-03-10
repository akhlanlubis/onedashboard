<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use App\Models\Ticketing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketingInboxController extends Controller
{
    public function index()
    {
        $divisionId = Auth::user()->employee->division_id;

        return view('dashboard.ticketing.inbox', [
            'ticketings' => Ticketing::with('user.employee.division')->where('division_id', $divisionId)->orderBy('created_at', 'DESC')->get(),
            'divisions' => Division::all(),
            'users' => User::all(),
        ]);
    }


    public function edit(Ticketing $ticketing)
    {
        return view('dashboard.ticketing.inbox', compact('ticketing'));
    }


    public function update(Request $request, Ticketing $ticketing)
    {
        $request->validate([
            'status' => 'required|in:OPEN,IN_PROGRESS,DONE',
            'note' => 'required|string|min:1',
        ], [
            'note.required' => 'catatan wajib diisi!',
        ]);

        $ticketing->status = $request->status;
        $ticketing->note = $request->note;
        $ticketing->save();

        return redirect()
            ->route('ticketing.inbox.index')
            ->with('success', 'Status ticket berhasil diperbarui');
    }
}
