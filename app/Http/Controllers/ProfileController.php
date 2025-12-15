<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Ubah redirect ini
        return Redirect::route('profile.edit')->with('status', 'profil-sukses');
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

        return Redirect::to('/');
    }

    /**
     * Update the user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,gif', 'max:5000'], // 5MB max
        ]);

        $user = $request->user();
        $file = $request->file('foto');

        $uploadFileDir = public_path('uploads/');
        if (!File::isDirectory($uploadFileDir)) {
            File::makeDirectory($uploadFileDir, 0755, true, true);
        }

        $newFileName = 'user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Pindahkan file baru
        $file->move($uploadFileDir, $newFileName);

        // Hapus file lama jika bukan default
        if ($user->foto && $user->foto != 'default.jpg') {
            $old_photo_path = public_path('uploads/' . $user->foto);
            if (File::exists($old_photo_path)) {
                File::delete($old_photo_path);
            }
        }

        // Simpan nama file baru ke database
        $user->foto = $newFileName;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'foto-sukses');
    }
}
