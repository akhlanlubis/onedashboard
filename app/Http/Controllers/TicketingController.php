<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Ticketing;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketingController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        return view('dashboard.ticketing.index', [
            'ticketings' => Ticketing::with('division')->where('user_id', $userId)->get(),
            'divisions' => Division::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'note' => 'nullable|string',
            'category' => 'nullable|in:absensi,android,website,desktop_app,it_support',
            'document.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $documents = [];
        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                $extension = $file->getClientOriginalExtension();
                $nameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeName = Str::slug($nameWithoutExt);
                $filename = time() . '_' . $safeName . '.' . $extension;
                $file->move(public_path('assets/images/ticketing'), $filename);
                $documents[] = $filename;
            }
        }

        Ticketing::create([
            'user_id' => Auth::id(),
            'division_id' => $request->division_id,
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'note' => $request->note,
            'document' => json_encode($documents),
        ]);

        return redirect()
            ->route('ticketing.index')
            ->with('success', 'Ticket berhasil dibuat');
    }

    public function show($id)
    {
        $ticket = Ticketing::with('division')->findOrFail($id);
        $documents = json_decode($ticket->document, true) ?: [];
        return response()->json([
            'name' => $ticket->name,
            'division' => $ticket->division,
            'category' => $ticket->category,
            'description' => $ticket->description,
            'note' => $ticket->note,
            'documents' => $documents,
            'created_at' => $ticket->created_at,
        ]);
    }

    public function destroy(Ticketing $ticketing)
    {
        if ($ticketing->document) {
            $documents = json_decode($ticketing->document, true);
            if (is_array($documents)) {
                foreach ($documents as $file) {
                    $filePath = public_path('assets/images/ticketing/' . $file);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }
        }

        $ticketing->delete();
        return redirect()->route('ticketing.index')
            ->with('success', 'Data has been deleted!!');
    }
}
