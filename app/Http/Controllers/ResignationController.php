<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResignationRequest;
use Illuminate\Support\Facades\Storage;

class ResignationController extends Controller
{
    public function indexResignationRequest()
    {
        return view('dashboard.hrd.leave_permissions.resign.create');
    }

    public function storeResignationRequest(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'resign_date' => 'required|date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            $validatedData['attachment'] = $request->file('attachment')->store('resign_attachments', 'public');
        }

        ResignationRequest::create($validatedData);

        return redirect()->route('profile')->with('success', 'Surat Pengunduran Diri telah dikirim! Anda akan segera dihubungi oleh HRD.');
    }

    public function showResignationRequest(ResignationRequest $resignationRequest)
    {
        return view('dashboard.hrd.leave_permissions.resign.show', [
            'resignationRequest' => $resignationRequest,
        ]);
    }

    public function editResignationRequest(ResignationRequest $resignationRequest)
    {
        return view('dashboard.hrd.leave_permissions.resign.edit', [
            'resignationRequest' => $resignationRequest,
        ]);
    }

    public function updateResignationRequest(Request $request, ResignationRequest $resignationRequest)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'resign_date' => 'required|date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            if ($resignationRequest->attachment) {
                Storage::disk('public')->delete($resignationRequest->attachment);
            }

            $validatedData['attachment'] = $request->file('attachment')->store('resign_attachments', 'public');
        }

        $resignationRequest->update($validatedData);

        return redirect()->route('profile')->with('success', 'Surat Pengunduran Diri telah diperbarui!');
    }

    public function destroyResignationRequest(ResignationRequest $resignationRequest)
    {
        if ($resignationRequest->attachment) {
            Storage::disk('public')->delete($resignationRequest->attachment);
        }
        $resignationRequest->delete();

        return redirect()->route('profile')->with('success', 'Surat Pengunduran Diri telah dihapus!');
    }
}
