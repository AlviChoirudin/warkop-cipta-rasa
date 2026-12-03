<?php

namespace App\Models;

use App\Enums\JenisTransaksi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TransaksiStok extends Model
{
    protected $table = 'transaksi_stok';

    protected $primaryKey = 'id_transaksi';

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = null;

    protected $fillable = ['id_bahan', 'jenis', 'jumlah', 'tanggal', 'alasan', 'id_supplier', 'id_pesanan', 'id_penjualan', 'id_pengguna', 'dibuat_pada'];

    protected $casts = ['jenis' => JenisTransaksi::class, 'jumlah' => 'float', 'tanggal' => 'date'];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function scopeTerbaru(Builder $q): void
    {
        $q->orderByDesc('tanggal')->orderByDesc('id_transaksi');
    }

    /** Perubahan stok bertanda. */
    public function perubahan(): float
    {
        return $this->jenis->mengurangi() ? -$this->jumlah : $this->jumlah;
    }

    public function keterangan(): string
    {
        return match ($this->jenis) {
            JenisTransaksi::KeluarMenu => sprintf('J%03d', $this->id_penjualan),
            JenisTransaksi::Masuk => collect([
                $this->supplier?->nama,
                $this->id_pesanan ? sprintf('P%03d', $this->id_pesanan) : null,
            ])->filter()->join(' · '),
            default => (string) $this->alasan,
        };
    }
}
