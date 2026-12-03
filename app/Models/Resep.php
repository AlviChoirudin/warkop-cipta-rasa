<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';

    protected $primaryKey = 'id_resep';

    public $timestamps = false;

    protected $fillable = ['id_menu', 'id_bahan', 'jumlah_per_porsi'];

    protected $casts = ['jumlah_per_porsi' => 'float'];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan');
    }
}
