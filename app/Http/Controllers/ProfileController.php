<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id_user . ',id_user'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ], [
            'name.required' => 'Nama / Username wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'image.image' => 'Berkas profil harus berupa gambar.',
            'image.mimes' => 'Format gambar yang didukung: jpeg, png, jpg, gif.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $emailChanged = $request->email !== $user->email;
        $passwordChanged = !empty($request->password);

        // Update fields
        $user->name = $request->name;
        $user->email = $request->email;

        // Hash and update password if provided
        if ($passwordChanged) {
            $user->password = Hash::make($request->password);
        }

        // Handle profile image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_profile_' . $user->id_user . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/profiles');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // delete old image if exists
            if ($user->image && File::exists(public_path($user->image))) {
                File::delete(public_path($user->image));
            }

            $file->move($destinationPath, $fileName);
            $user->image = 'uploads/profiles/' . $fileName;
        }

        $user->save();

        // If email or password changed, log out the user and force re-login
        if ($emailChanged || $passwordChanged) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('success', 'Profil (email/password) berhasil diubah. Silakan masuk kembali dengan kredensial baru Anda.');
        }

        return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
