<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = ['username', 'password_hash', 'nama', 'peran', 'aktif'];

    protected $hidden = ['password_hash'];

    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return ['password_hash' => 'hashed', 'aktif' => 'boolean'];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function pemilik(): bool
    {
        return $this->peran === 'pemilik';
    }
}
