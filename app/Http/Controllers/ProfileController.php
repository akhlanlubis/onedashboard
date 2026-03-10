<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use App\Models\Employee;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ProfileUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // Log Activity
        LogHelper::add('Edit Profile', 'Menampilkan form edit');

        return view('profile.edit', [
            'user' => $request->user(),
            'employee' => Employee::where('user_id', Auth::user()->id)->first(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    // public function update(ProfileUpdateRequest $request): RedirectResponse
    // {
    //     $request->user()->fill($request->validated());

    //     if ($request->user()->isDirty('email')) {
    //         $request->user()->email_verified_at = null;
    //     }

    //     $request->user()->save();

    //     return Redirect::route('profile.edit')->with('status', 'profile-updated');
    // }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user(); // ✅ simpan ke variabel dulu

        // Update data teks (name, email, dll)
        $user->fill($request->validated());

        // Reset verifikasi email jika email berubah
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // ✅ Upload avatar baru jika ada
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama (jika ada)
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan file baru ke storage/app/public/avatars
            $path = $request->file('avatar')->store('avatars', 'public');

            // Simpan path ke kolom 'avatar'
            $user->avatar = $path;
        }

        // Simpan semua perubahan
        $user->save();

        // Log Activity
        LogHelper::add('Profile', 'Update Profile', $user);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Log Activity
        LogHelper::add('Profile', 'Delete Profile', $user);
        return Redirect::to('/');
    }
}
