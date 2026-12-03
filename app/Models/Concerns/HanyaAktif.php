<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Data yang "dihapus" hanya dinonaktifkan supaya riwayatnya utuh; alamat halamannya menjadi 404. */
trait HanyaAktif
{
    public function scopeAktif(Builder $q): void
    {
        $q->where($this->qualifyColumn('aktif'), true);
    }

    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        return parent::resolveRouteBindingQuery($query, $value, $field)->where('aktif', true);
    }
}
