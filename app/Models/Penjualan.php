<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $primaryKey = 'id_penjualan';

    public $timestamps = false;

    protected $fillable = ['tanggal', 'jam', 'id_pengguna'];

    protected $casts = ['tanggal' => 'date'];

    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function kode(): string
    {
        return sprintf('J%03d', $this->id_penjualan);
    }
}
