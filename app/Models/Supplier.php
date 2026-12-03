<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use App\Models\Concerns\HanyaAktif;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Supplier extends Model
{
    use HanyaAktif;

    public const NAMA_TERHAPUS = 'Supplier dihapus';

    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    public $timestamps = false;

    protected $fillable = ['nama', 'no_whatsapp', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function bahan()
    {
        return $this->hasMany(Bahan::class, 'id_supplier');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_supplier');
    }

    public function punyaPesananBerjalan(): bool
    {
        return $this->pesanan()->whereIn('status', StatusPesanan::berjalan())->exists();
    }

    /**
     * UU PDP: nama, nomor, dan isi pesan dihapus. Barisnya dipertahankan
     * agar pesanan dan transaksi lama tetap punya rujukan.
     */
    public function hapusDataPribadi(): void
    {
        DB::transaction(function () {
            $this->bahan()->update(['id_supplier' => null]);
            $this->pesanan()->update(['teks_pesan' => null]);
            $this->update(['nama' => self::NAMA_TERHAPUS, 'no_whatsapp' => null, 'aktif' => false]);
        });
    }

    /** "0812-3456-789" dan "+62 812…" menjadi "62812…". */
    public static function rapikanNomor(?string $nomor): string
    {
        $n = preg_replace('/[\s.\-()+]/', '', (string) $nomor);

        return str_starts_with($n, '0') ? '62'.substr($n, 1) : $n;
    }

    public function nomorTampil(): string
    {
        return $this->no_whatsapp ? '+'.preg_replace('/^(62)(\d{3})(\d{4})(\d*)$/', '$1 $2-$3-$4', $this->no_whatsapp) : '-';
    }
}
