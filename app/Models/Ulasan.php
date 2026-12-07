<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'tbl_ulasan';
    protected $primaryKey = 'id_ulasan';
    public $timestamps = false;

    protected $fillable = [
        'nama_pengulas',
        'no_hp',
        'alamat',
        'rating',
        'isi_ulasan',
        'status',
        'tanggal_kirim',
        'tanggal_moderasi',
        'alamat_ip'
    ];

    protected $casts = [
        'rating' => 'integer',
        'tanggal_kirim' => 'datetime',
        'tanggal_moderasi' => 'datetime',
    ];

    /**
     * Inisial Nama Pengulas untuk Avatar
     */
    public function getInitialAttribute()
    {
        $name = trim($this->nama_pengulas ?? '');
        $words = preg_split('/\s+/', $name);
        if (count($words) >= 2) {
            return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }
        return strtoupper(mb_substr($name ?: 'PL', 0, 2));
    }

    /**
     * Format Waktu Relatif Pengiriman
     */
    public function getTimeAgoAttribute()
    {
        if (!$this->tanggal_kirim) return 'Baru saja';
        return $this->tanggal_kirim->diffForHumans();
    }

    /**
     * Format Array untuk integrasi view yang kompatibel
     */
    public function toViewArray(): array
    {
        return [
            'id' => $this->id_ulasan,
            'id_ulasan' => $this->id_ulasan,
            'name' => $this->nama_pengulas,
            'nama_pengulas' => $this->nama_pengulas,
            'initial' => $this->initial,
            'rating' => (int) $this->rating,
            'time' => $this->time_ago,
            'status' => strtolower($this->status), // 'pending', 'approved', 'rejected'
            'raw_status' => $this->status, // 'Pending', 'Approved', 'Rejected'
            'text' => $this->isi_ulasan,
            'isi_ulasan' => $this->isi_ulasan,
            'phone' => $this->no_hp,
            'no_hp' => $this->no_hp,
            'address' => $this->alamat,
            'alamat' => $this->alamat,
            'tanggal_kirim' => $this->tanggal_kirim ? $this->tanggal_kirim->format('Y-m-d H:i:s') : null,
            'tanggal_moderasi' => $this->tanggal_moderasi ? $this->tanggal_moderasi->format('Y-m-d H:i:s') : null,
            'alamat_ip' => $this->alamat_ip,
        ];
    }
}
