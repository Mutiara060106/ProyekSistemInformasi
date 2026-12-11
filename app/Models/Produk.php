<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'tbl_produk';

    protected $primaryKey = 'id_produk';

    public $timestamps = true;

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'foto_produk',
        'harga_beli',
        'harga_jual',
        'satuan',
        'stok',
        'stok_minimum',
        'status_stok'
    ];

    /**
     * Deskripsi Produk (Sesuai Referensi Katalog Produk)
     */
    public function getDeskripsiAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        $nama = strtolower($this->nama_produk ?? '');

        if (str_contains($nama, 'seri')) {
            return 'Saklar seri dua tombol untuk mengatur dua lampu dari satu plat. Cocok untuk ruang tamu dan kamar.';
        }

        if (str_contains($nama, 'engkel')) {
            return 'Saklar engkel satu tombol untuk satu lampu. Bentuk ramping, mudah dipasang di dinding.';
        }

        if (str_contains($nama, 'steker')) {
            return 'Steker kaki dua dari bahan kuat dan tahan panas, untuk alat listrik rumah tangga.';
        }

        if (str_contains($nama, 'pitting plafon') || (str_contains($nama, 'plafon') && str_contains($nama, 'pitting'))) {
            return 'Fitting lampu plafon dudukan E27 dari porselen tahan panas. Pas untuk langit-langit.';
        }

        if (str_contains($nama, 'pitting gantung') || str_contains($nama, 'fitting gantung')) {
            return 'Fitting lampu gantung dudukan E27 berkualitas, kokoh dan tahan panas untuk instalasi lampu rumah.';
        }

        if (str_contains($nama, 'kipas')) {
            return 'Kipas angin karakter dengan hembusan angin sejuk, hemat daya listrik, dan desain estetik untuk ruangan.';
        }

        if (str_contains($nama, 'led')) {
            return 'Lampu LED hemat energi dengan pencahayaan terang maksimal, awet, dan ramah lingkungan.';
        }

        if (str_contains($nama, 'pijar')) {
            return 'Lampu pijar dengan cahaya hangat natural, cocok untuk penerangan ruangan, pemanas, dan dekorasi.';
        }

        if (str_contains($nama, 'kabel')) {
            return 'Kabel listrik NYM berstandar SNI dengan lapisan isolasi ganda tebal dan tembaga murni berkualitas tinggi.';
        }

        if (str_contains($nama, 'gembok')) {
            return 'Gembok pengaman solid anti karat dengan silinder kuningan kokoh untuk proteksi maksimal pintu dan pagar.';
        }

        if (str_contains($nama, 'tdos')) {
            return 'T-Dos percabangan kabel instalasi listrik dinding yang rapi, kuat, dan berstandar keamanan tinggi.';
        }

        if (str_contains($nama, 'ob')) {
            return 'Saklar / stop kontak outbow (tempel) praktis, awet, dan mudah dipasang di dinding tanpa melubangi tembok.';
        }

        if (str_contains($nama, 'ib')) {
            return 'Saklar / stop kontak inbow (tanam) modern dan elegan, rata dengan permukaan dinding ruangan.';
        }

        return 'Perlengkapan listrik original berstandar SNI untuk kebutuhan instalasi rumah dan proyek Anda.';
    }

    /**
     * Relasi ke Kategori Produk
     */
    public function kategori()
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    /**
     * Relasi ke Detail Penjualan (untuk menghitung total terjual)
     */
    public function detailPenjualan()
    {
        return $this->hasMany(
            DetailPenjualan::class,
            'id_produk',
            'id_produk'
        );
    }

    /**
     * Kode Barang Otomatis (sesuai format referensi DataBarang)
     */
    public function getKodeBarangAttribute()
    {
        $nama = strtoupper($this->nama_produk ?? '');

        if (str_contains($nama, 'NYM')) {
            return 'KBL-NYM-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        if (str_contains($nama, 'NYA')) {
            return 'KBL-NYA-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        if (str_contains($nama, 'NYY')) {
            return 'KBL-NYY-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        if (str_contains($nama, 'ELCB') || str_contains($nama, 'ANTI KONTAK')) {
            return 'ELC-DOM-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        if (str_contains($nama, 'MCB')) {
            return 'MCB-DOM-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        if (str_contains($nama, 'LAMPU') || str_contains($nama, 'LED')) {
            return 'LMP-PHI-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        if (str_contains($nama, 'SAKLAR') || str_contains($nama, 'BROCO')) {
            return 'SKL-BRO-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
        }

        return 'PRD-ELV-' . str_pad($this->id_produk, 3, '0', STR_PAD_LEFT);
    }
}
