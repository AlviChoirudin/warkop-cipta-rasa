<?php

namespace Tests;

use App\Models\Bahan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function pemilik(): Pengguna
    {
        return Pengguna::firstWhere('username', 'pemilik');
    }

    protected function pegawai(): Pengguna
    {
        return Pengguna::firstWhere('username', 'pegawai');
    }

    /** Selalu dihitung ulang dari basis data. */
    protected function bahan(string $nama): Bahan
    {
        return Bahan::denganStok()->firstWhere('nama', $nama);
    }

    /** Pesanan air galon 3, berstatus Dipesan. */
    protected function pesananGalon(): Pesanan
    {
        return Pesanan::firstWhere('status', 'dipesan');
    }
}
