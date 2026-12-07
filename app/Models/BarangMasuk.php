<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'tbl_barang_masuk';
    protected $primaryKey = 'id_barang_masuk';

    public $timestamps = false;
    protected $fillable = [
        'nomor_nota',
        'tanggal_masuk',
        'nama_supplier',
        'id_pengguna',
        'dibuat_pada'
    ];

    public function detail()
    {
        return $this->hasMany(
            DetailBarangMasuk::class,
            'id_barang_masuk',
            'id_barang_masuk'
        );
    }
}
