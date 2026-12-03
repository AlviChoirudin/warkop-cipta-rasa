<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function index()
    {
        return view('akun.index', ['akun' => Pengguna::orderByDesc('peran')->orderBy('nama')->get()->sortByDesc(fn ($p) => $p->pemilik())]);
    }

    public function create()
    {
        return view('akun.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|alpha_dash:ascii|max:50|unique:pengguna,username',
            'password' => 'required|string|min:8|max:72',
        ]);
        Pengguna::create(['nama' => $data['nama'], 'username' => $data['username'], 'password_hash' => $data['password'], 'peran' => 'pegawai', 'aktif' => true]);

        return $this->selesai("Akun pegawai {$data['nama']} dibuat.", route('akun'));
    }

    public function sandi(Request $request, Pengguna $pengguna)
    {
        $this->pastikanBoleh($request, $pengguna);

        return view('akun.sandi', ['p' => $pengguna]);
    }

    public function simpanSandi(Request $request, Pengguna $pengguna)
    {
        $this->pastikanBoleh($request, $pengguna);
        $data = $request->validate(['password' => 'required|string|min:8|max:72|confirmed']);
        $akun = $pengguna->is($request->user()) ? $request->user() : $pengguna;
        $akun->update(['password_hash' => $data['password']]);

        return $this->selesai("Kata sandi {$pengguna->nama} diganti.", route('akun'));
    }

    public function status(Pengguna $pengguna)
    {
        abort_if($pengguna->pemilik(), 403);
        $pengguna->update(['aktif' => ! $pengguna->aktif]);

        return $this->selesai("Akun {$pengguna->nama} ".($pengguna->aktif ? 'diaktifkan.' : 'dinonaktifkan.'), route('akun'));
    }

    /** Pemilik hanya mengganti kata sandi pegawai dan miliknya sendiri. */
    private function pastikanBoleh(Request $request, Pengguna $p): void
    {
        abort_if($p->pemilik() && ! $p->is($request->user()), 403);
    }
}
