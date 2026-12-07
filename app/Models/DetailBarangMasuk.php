<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailBarangMasuk extends Model
{
    protected $table = 'tbl_detail_barang_masuk';
    protected $primaryKey = 'id_detail_barang_masuk';
    public $timestamps = false;

    protected $fillable = [
        'id_barang_masuk',
        'id_produk',
        'jumlah',
        'harga_beli',
        'subtotal'
    ];

    public function barangMasuk()
    {
        return $this->belongsTo(
            BarangMasuk::class,
            'id_barang_masuk',
            'id_barang_masuk'
        );
    }

    public function produk()
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }
}
