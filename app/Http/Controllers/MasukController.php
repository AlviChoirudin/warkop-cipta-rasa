<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class MasukController extends Controller
{
    public function form()
    {
        return view('masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['username' => 'required|string', 'password' => 'required|string']);

        if (! Auth::attempt(['username' => trim($data['username']), 'password' => $data['password'], 'aktif' => true])) {
            throw ValidationException::withMessages(['username' => 'Nama pengguna atau kata sandi salah, atau akun sudah dinonaktifkan.']);
        }
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
