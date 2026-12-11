<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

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
    ];

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    public function isOwner(): bool
    {
        return strtolower((string) $this->role) === 'owner';
    }
}
