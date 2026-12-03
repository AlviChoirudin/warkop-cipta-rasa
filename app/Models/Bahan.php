<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use App\Enums\StatusStok;
use App\Models\Concerns\HanyaAktif;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HanyaAktif;

    protected $table = 'bahan';

    protected $primaryKey = 'id_bahan';

    public $timestamps = false;

    protected $fillable = ['nama', 'satuan', 'stok_awal', 'stok_minimum', 'id_supplier', 'aktif'];

    protected $casts = ['aktif' => 'boolean', 'stok_awal' => 'float', 'stok_minimum' => 'float'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiStok::class, 'id_bahan');
    }

    public function menu()
    {
        return $this->belongsToMany(Menu::class, 'resep', 'id_bahan', 'id_menu')->where('menu.aktif', true);
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_bahan');
    }

    /** Menghitung stok dalam satu kueri: stok awal + masuk − keluar ± penyesuaian. */
    public function scopeDenganStok(Builder $q): void
    {
        $q->select('bahan.*')->selectRaw(
            'bahan.stok_awal + COALESCE((SELECT SUM(CASE WHEN t.jenis IN (\'masuk\', \'penyesuaian\') THEN t.jumlah ELSE -t.jumlah END) '
            .'FROM transaksi_stok t WHERE t.id_bahan = bahan.id_bahan), 0) AS stok_terhitung'
        );
    }

    public function getStokAttribute(): float
    {
        if (! array_key_exists('stok_terhitung', $this->attributes)) {
            $this->attributes['stok_terhitung'] = static::denganStok()->find($this->getKey())?->attributes['stok_terhitung'] ?? $this->stok_awal;
        }

        return round((float) $this->attributes['stok_terhitung'], 2);
    }

    public function getStatusAttribute(): StatusStok
    {
        return StatusStok::dari($this->stok, $this->stok_minimum);
    }

    public function getPerluDibeliAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function getAlasanAttribute(): string
    {
        $s = angka($this->stok).' '.$this->satuan;
        $m = angka($this->stok_minimum).' '.$this->satuan;

        return match ($this->status) {
            StatusStok::Habis => "Stok habis ($s), minimum $m",
            StatusStok::Menipis => "Stok $s sudah ≤ minimum $m",
            StatusStok::Cukup => "Stok $s masih di atas minimum $m",
        };
    }

    /** Rincian pesanan yang belum diterima untuk bahan ini. */
    public function pesananBerjalan()
    {
        return $this->detailPesanan()->whereHas('pesanan', fn ($q) => $q->whereIn('status', StatusPesanan::berjalan()))->with('pesanan');
    }
}
