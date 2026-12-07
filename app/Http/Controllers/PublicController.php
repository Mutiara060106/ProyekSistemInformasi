<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Ulasan;
use App\Http\Controllers\ProfilTokoController;

class PublicController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')
            ->withSum('detailPenjualan as total_terjual', 'jumlah')
            ->orderBy('id_produk', 'desc')
            ->get();

        $kategori = Kategori::orderBy('nama_kategori', 'asc')
            ->get();

        // Ambil ulasan yang telah disetujui (Approved) dari tabel database tbl_ulasan
        $approvedReviews = [];
        try {
            $dbApproved = Ulasan::where('status', 'Approved')
                ->orderBy('id_ulasan', 'desc')
                ->get();
            $approvedReviews = $dbApproved->map(fn($item) => $item->toViewArray())->toArray();
        } catch (\Throwable $e) {
            // Fallback ke cache persist jika database offline
            $allReviews = ModerasiUlasanController::getAllReviews();
            $approvedReviews = array_values(array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'approved'));
        }

        $totalApproved = count($approvedReviews);
        if ($totalApproved > 0) {
            $totalRating = array_sum(array_column($approvedReviews, 'rating'));
            $avgRating = number_format($totalRating / $totalApproved, 1);
        } else {
            $avgRating = '0.0';
        }

        // Hitung persentase bintang untuk progress bar
        $starCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($approvedReviews as $rev) {
            $r = (int)($rev['rating'] ?? 5);
            if (isset($starCounts[$r])) {
                $starCounts[$r]++;
            }
        }

        $starPercents = [];
        foreach ($starCounts as $s => $cnt) {
            $starPercents[$s] = $totalApproved > 0 ? round(($cnt / $totalApproved) * 100) : 0;
        }

        // Ambil profil toko tersinkron langsung
        $store = ProfilTokoController::getProfile();

        return view('publik.index', compact(
            'produk',
            'kategori',
            'approvedReviews',
            'avgRating',
            'totalApproved',
            'starPercents',
            'store'
        ));
    }

    public function katalog(\Illuminate\Http\Request $request)
    {
        $produk = Produk::with('kategori')
            ->withSum('detailPenjualan as total_terjual', 'jumlah')
            ->orderBy('id_produk', 'desc')
            ->get();

        $kategori = Kategori::orderBy('nama_kategori', 'asc')
            ->get();

        $store = ProfilTokoController::getProfile();
        $activeCategory = strtolower(trim((string) $request->query('kategori', 'semua')));

        return view('publik.katalog', compact(
            'produk',
            'kategori',
            'store',
            'activeCategory'
        ));
    }
}
