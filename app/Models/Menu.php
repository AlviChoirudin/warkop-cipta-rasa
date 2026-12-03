<?php

namespace App\Models;

use App\Models\Concerns\HanyaAktif;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Menu extends Model
{
    use HanyaAktif;

    protected $table = 'menu';

    protected $primaryKey = 'id_menu';

    public $timestamps = false;

    protected $fillable = ['nama_menu', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_menu')->orderBy('id_resep');
    }

    public function teksResep(): string
    {
        return $this->resep->map(fn ($r) => angka($r->jumlah_per_porsi).' '.$r->bahan->satuan.' '.mb_strtolower($r->bahan->nama))->join(', ');
    }

    /**
     * Perkiraan porsi yang masih bisa dibuat dan bahan pembatasnya.
     *
     * @param  Collection<int, Bahan>  $bahan  bahan dengan stok, kunci id_bahan
     * @return array{porsi: int, pembatas: ?string}
     */
    public function sisaPorsi(Collection $bahan): array
    {
        $hasil = ['porsi' => 0, 'pembatas' => null];
        foreach ($this->resep as $i => $r) {
            $porsi = (int) floor(round($bahan[$r->id_bahan]->stok / $r->jumlah_per_porsi, 6));
            if ($i === 0 || $porsi < $hasil['porsi']) {
                $hasil = ['porsi' => $porsi, 'pembatas' => $bahan[$r->id_bahan]->nama];
            }
        }

        return $hasil;
    }
}
