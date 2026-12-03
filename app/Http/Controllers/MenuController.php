<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        return view('menu.index', [
            'menu' => Menu::aktif()->with('resep.bahan')->orderBy('id_menu')->get(),
            'bahan' => Bahan::denganStok()->get()->keyBy('id_bahan'),
        ]);
    }

    public function create()
    {
        return $this->form(new Menu);
    }

    public function edit(Menu $menu)
    {
        return $this->form($menu->load('resep'));
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new Menu(['aktif' => true]));
    }

    public function update(Request $request, Menu $menu)
    {
        return $this->simpan($request, $menu);
    }

    public function destroy(Menu $menu)
    {
        $menu->update(['aktif' => false]);

        return $this->selesai("Menu {$menu->nama_menu} dihapus. Riwayat penjualannya tetap tersimpan.", route('menu.index'));
    }

    private function form(Menu $m)
    {
        return view('menu.form', ['m' => $m, 'bahan' => Bahan::aktif()->orderBy('nama')->get()]);
    }

    private function simpan(Request $request, Menu $menu)
    {
        // Baris resep yang dikosongkan seluruhnya dilewati.
        $request->merge(['resep' => collect((array) $request->input('resep'))->filter(fn ($r) => is_array($r) && array_filter($r, fn ($v) => $v !== null && $v !== ''))
            ->map(fn ($r) => ['id_bahan' => $r['id_bahan'] ?? null, 'jumlah' => baca_angka($r['jumlah'] ?? null)])->all()]);

        $data = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100', Rule::unique('menu', 'nama_menu')->ignore($menu->id_menu, 'id_menu')],
            'resep' => 'required|array|min:1',
            'resep.*.id_bahan' => ['required', 'distinct', Rule::exists('bahan', 'id_bahan')->where('aktif', true)],
            'resep.*.jumlah' => self::JUMLAH,
        ], [
            'nama_menu.unique' => 'Nama menu sudah dipakai (termasuk menu yang sudah dihapus).',
            'resep.required' => 'Resep wajib berisi minimal satu bahan.',
        ]);

        DB::transaction(function () use ($menu, $data) {
            $menu->fill(['nama_menu' => $data['nama_menu']])->save();
            $menu->resep()->delete();
            foreach ($data['resep'] as $r) {
                $menu->resep()->create(['id_bahan' => $r['id_bahan'], 'jumlah_per_porsi' => $r['jumlah']]);
            }
        });

        return $this->selesai("Menu {$menu->nama_menu} tersimpan.", route('menu.index'));
    }
}
