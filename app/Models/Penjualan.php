<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'tbl_penjualan';
    protected $primaryKey = 'id_penjualan';

    public $timestamps = false;

    protected $fillable = [
        'nomor_transaksi',
        'tanggal_penjualan',
        'total_harga',
        'id_pengguna',
        'dibuat_pada'
    ];

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }
}
