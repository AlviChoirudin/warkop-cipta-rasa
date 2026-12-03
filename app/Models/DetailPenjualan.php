<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = ['id_penjualan', 'id_menu', 'jumlah_porsi'];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }
}
