<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public $timestamps = false;

    protected $fillable = ['id_supplier', 'tanggal_dibuat', 'tanggal_dibutuhkan', 'status', 'teks_pesan', 'tanggal_diterima', 'id_pengguna'];

    protected $casts = [
        'status' => StatusPesanan::class,
        'tanggal_dibuat' => 'date',
        'tanggal_dibutuhkan' => 'date',
        'tanggal_diterima' => 'date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    public function scopeBerjalan(Builder $q): void
    {
        $q->whereIn('status', StatusPesanan::berjalan());
    }

    public function kode(): string
    {
        return sprintf('P%03d', $this->id_pesanan);
    }

    public function tautanWa(): string
    {
        return 'https://wa.me/'.$this->supplier->no_whatsapp.'?text='.rawurlencode((string) $this->teks_pesan);
    }
}
