<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'tbl_pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = [
        'nama_pengguna',
        'username',
        'email',
        'role',
        'password_hash',
        'status_aktif',
        'session_version',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'status_aktif' => 'integer',
        'session_version' => 'integer',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function isOwner(): bool
    {
        return strtolower((string) ($this->role ?? 'Owner')) === 'owner';
    }
}
