<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $fillable = [
        'nama_pengguna',
        'username',
        'password_hash',
        'status_aktif',
    ];

    protected $hidden = [
        'password_hash',
    ];

    /**
     * Menentukan kolom password yang digunakan Laravel Auth.
     */
    public function getAuthPasswordName()
    {
        return 'password_hash';
    }
}
