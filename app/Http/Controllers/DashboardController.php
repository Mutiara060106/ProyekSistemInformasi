<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');

        // 1. Total Jenis Produk Terdaftar
        $totalProduk = Produk::count();

        // 2. Produk Stok Kritis (Menipis atau <= stok_minimum)
        $produkStokKritis = Produk::where(function($query) {
            $query->where('status_stok', 'Menipis')
                  ->orWhereColumn('stok', '<=', 'stok_minimum');
        })->count();

        // 3. Omzet Bulan Ini
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $omzetBulanIni = Penjualan::whereMonth('tanggal_penjualan', $currentMonth)
            ->whereYear('tanggal_penjualan', $currentYear)
            ->sum('total_harga');

        // 4. Penjualan Hari Ini (Jumlah transaksi hari ini)
        $today = now()->toDateString();
        $penjualanHariIni = Penjualan::whereDate('tanggal_penjualan', $today)->count();

        // 5. Log Mutasi Stok Terkini (Gabungan Riwayat Barang Masuk & Penjualan)
        $mutasi = [];

        // Ambil data Barang Masuk terbaru
        $barangMasukDetails = DetailBarangMasuk::with(['barangMasuk', 'produk'])
            ->get();

        foreach ($barangMasukDetails as $bm) {
            if (!$bm->barangMasuk) continue;
            $tgl = $bm->barangMasuk->dibuat_pada ?? $bm->barangMasuk->tanggal_masuk ?? now();
            $carbonDate = Carbon::parse($tgl);
            $namaProduk = $bm->produk->nama_produk ?? 'Barang';
            $satuan = $bm->produk->satuan ?? 'Pcs';
            $stokTerkini = $bm->produk->stok ?? 0;
            $supplier = $bm->barangMasuk->nama_supplier ?? 'Supplier';
            $nota = $bm->barangMasuk->nomor_nota ?? '—';

            $mutasi[] = [
                'type' => 'masuk',
                'judul' => "{$namaProduk} masuk {$bm->jumlah} {$satuan}",
                'keterangan' => "Nota #{$nota} ({$supplier}) • Total: {$stokTerkini} {$satuan}",
                'jumlah' => $bm->jumlah,
                'satuan' => $satuan,
                'waktu' => $carbonDate->diffForHumans(),
                'timestamp' => $carbonDate->timestamp,
            ];
        }

        // Ambil data Penjualan terbaru
        $penjualanDetails = DetailPenjualan::with(['penjualan', 'produk'])
            ->get();

        foreach ($penjualanDetails as $pj) {
            if (!$pj->penjualan) continue;
            $tgl = $pj->penjualan->dibuat_pada ?? $pj->penjualan->tanggal_penjualan ?? now();
            $carbonDate = Carbon::parse($tgl);
            $namaProduk = $pj->produk->nama_produk ?? 'Barang';
            $satuan = $pj->produk->satuan ?? 'Pcs';
            $stokTerkini = $pj->produk->stok ?? 0;
            $nota = $pj->penjualan->nomor_transaksi ?? '—';
            $statusAlert = ($pj->produk && $pj->produk->stok <= $pj->produk->stok_minimum) 
                ? " (Segera restock!)" 
                : "";

            $mutasi[] = [
                'type' => 'terjual',
                'judul' => "{$namaProduk} terjual {$pj->jumlah} {$satuan}",
                'keterangan' => "Kasir POS (Nota #{$nota}) • Sisa stok: {$stokTerkini} {$satuan}{$statusAlert}",
                'jumlah' => $pj->jumlah,
                'satuan' => $satuan,
                'waktu' => $carbonDate->diffForHumans(),
                'timestamp' => $carbonDate->timestamp,
            ];
        }

        // Urutkan riwayat mutasi dari yang paling baru
        usort($mutasi, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        // Hitung per jenis mutasi
        $totalMasuk = count(array_filter($mutasi, fn($m) => $m['type'] === 'masuk'));
        $totalTerjual = count(array_filter($mutasi, fn($m) => $m['type'] === 'terjual'));

        // 6. Data Omzet untuk Grafik (12 Bulan Terakhir)
        $chartMonths = [];
        $chartValues = [];
        for ($i = 11; $i >= 0; $i--) {
            $d = now()->subMonths($i);
            $monthName = $d->locale('id')->isoFormat('MMM');
            $omzet = Penjualan::whereMonth('tanggal_penjualan', $d->month)
                ->whereYear('tanggal_penjualan', $d->year)
                ->sum('total_harga');

            $chartMonths[] = $monthName;
            $chartValues[] = (float) $omzet;
        }

        return view('dashboard', compact(
            'totalProduk',
            'produkStokKritis',
            'omzetBulanIni',
            'penjualanHariIni',
            'mutasi',
            'totalMasuk',
            'totalTerjual',
            'chartMonths',
            'chartValues'
        ));
    }
}
