<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function gantiNama(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama terlalu panjang (maksimal 255 karakter).',
        ]);

        $request->user()->update(['name' => trim(preg_replace('/\s+/u', ' ', $data['name']))]);

        return back()->with('sukses', 'Nama berhasil diganti.');
    }

    public function gantiEmail(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email terlalu panjang.',
            'email.unique' => 'Email itu sudah dipakai akun lain.',
        ]);

        $request->user()->update(['email' => mb_strtolower($data['email'])]);

        return back()->with('sukses', 'Email berhasil disimpan.');
    }

    public function gantiPassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        // cast "hashed" di model User yang meng-hash otomatis
        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}
