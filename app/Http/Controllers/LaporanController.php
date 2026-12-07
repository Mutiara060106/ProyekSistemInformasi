<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Tampilan utama Laporan Stok & Penjualan (Tersinkron Dinamis ke Database)
     */
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'hari_ini');

        // Nama owner
        $ownerName = 'Hubaib Shiddiq';
        $ownerInitials = 'HS';

        $now = Carbon::now();

        // Tentukan rentang tanggal berdasarkan periode
        if ($periode === 'hari_ini') {
            $dateLabel = $now->locale('id')->isoFormat('dddd, D MMMM Y');
            $startDate = $now->copy()->startOfDay();
            $endDate = $now->copy()->endOfDay();
        } elseif ($periode === 'minggu_ini') {
            $startWeek = $now->copy()->startOfWeek();
            $endWeek = $now->copy()->endOfWeek();
            $dateLabel = $startWeek->format('d') . ' - ' . $endWeek->locale('id')->isoFormat('D MMMM Y');
            $startDate = $startWeek->copy()->startOfDay();
            $endDate = $endWeek->copy()->endOfDay();
        } else {
            // bulan_ini
            $dateLabel = $now->locale('id')->isoFormat('MMMM Y');
            $startDate = $now->copy()->startOfMonth()->startOfDay();
            $endDate = $now->copy()->endOfMonth()->endOfDay();
        }

        // =========================================================================
        // QUERY TRANSAKSI PENJUALAN SESUAI PERIODE
        // =========================================================================
        try {
            $penjualan = Penjualan::where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('tanggal_penjualan', [$startDate->toDateString(), $endDate->toDateString()])
                      ->orWhereBetween('dibuat_pada', [$startDate->toDateTimeString(), $endDate->toDateTimeString()]);
                })
                ->with(['detailPenjualan.produk'])
                ->orderBy('id_penjualan', 'desc')
                ->get();

            $totalOmzet = (float) $penjualan->sum('total_harga');
            $countTrx = $penjualan->count();
            $allSaleDetails = $penjualan->flatMap->detailPenjualan;
            $totalItemTerjual = (int) $allSaleDetails->sum('jumlah');
            $totalJenisTerjual = $allSaleDetails->pluck('id_produk')->unique()->count();

            // Hitung estimasi laba bersih: (harga_jual - harga_beli) * jumlah
            $estimasiLaba = 0;
            foreach ($allSaleDetails as $d) {
                $produk = $d->produk;
                $hargaBeli = $produk ? (float) $produk->harga_beli : 0;
                $labaItem = ((float) $d->harga_jual - $hargaBeli) * (int) $d->jumlah;
                $estimasiLaba += max(0, $labaItem);
            }

            if ($estimasiLaba == 0 && $totalOmzet > 0) {
                $estimasiLaba = $totalOmzet * 0.15; // fallback estimasi 15% jika data harga beli belum ada
            }

            $marginPersen = $totalOmzet > 0 ? round(($estimasiLaba / $totalOmzet) * 100, 1) : 0;
            $rataRataTrx = $countTrx > 0 ? round($totalOmzet / $countTrx) : 0;

        } catch (\Throwable $e) {
            $penjualan = collect();
            $totalOmzet = 0;
            $countTrx = 0;
            $allSaleDetails = collect();
            $totalItemTerjual = 0;
            $totalJenisTerjual = 0;
            $estimasiLaba = 0;
            $marginPersen = 0;
            $rataRataTrx = 0;
        }

        // Susun 4 KPI Cards
        $kpi = [
            'omzet_title' => ($periode === 'hari_ini') ? 'OMZET HARI INI' : (($periode === 'minggu_ini') ? 'OMZET MINGGU INI' : 'TOTAL OMZET BULAN INI'),
            'total_omzet' => $totalOmzet,
            'omzet_growth' => $countTrx > 0 ? $countTrx . ' transaksi tercatat' : 'Belum ada transaksi',
            'omzet_badge_bg' => $countTrx > 0 ? '#edf3fc' : '#f1f5f9',
            'omzet_badge_color' => $countTrx > 0 ? '#082653' : '#64748b',
            'omzet_icon_bg' => '#edf3fc',
            'omzet_icon_stroke' => '#082653',
            'estimasi_laba' => $estimasiLaba,
            'margin' => 'Margin ' . $marginPersen . '%',
            'margin_badge_bg' => '#e3f6ec',
            'margin_badge_color' => '#0f7a47',
            'margin_icon_bg' => '#e3f6ec',
            'margin_icon_stroke' => '#0f7a47',
            'transaksi' => $countTrx . ' transaksi',
            'transaksi_desc' => 'Rata-rata Rp ' . number_format($rataRataTrx, 0, ',', '.'),
            'transaksi_badge_bg' => '#eff5ff',
            'transaksi_badge_color' => '#082653',
            'transaksi_icon_bg' => '#eff5ff',
            'transaksi_icon_stroke' => '#082653',
            'barang_terjual' => $totalItemTerjual . ' item',
            'barang_terjual_desc' => 'Dari ' . $totalJenisTerjual . ' jenis barang',
            'barang_terjual_badge_bg' => '#fef3c7',
            'barang_terjual_badge_color' => '#d97706',
            'barang_terjual_icon_bg' => '#fef3c7',
            'barang_terjual_icon_stroke' => '#d97706',
        ];

        // =========================================================================
        // QUERY BARANG MASUK SESUAI PERIODE
        // =========================================================================
        try {
            $barangMasuk = BarangMasuk::where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('tanggal_masuk', [$startDate->toDateString(), $endDate->toDateString()])
                      ->orWhereBetween('dibuat_pada', [$startDate->toDateTimeString(), $endDate->toDateTimeString()]);
                })
                ->with(['detail.produk'])
                ->get();
            $allMasukDetails = $barangMasuk->flatMap->detail;
        } catch (\Throwable $e) {
            $allMasukDetails = collect();
        }

        // Ambil semua produk untuk laporan stok
        try {
            $allProduk = Produk::all();
        } catch (\Throwable $e) {
            $allProduk = collect();
        }

        // =========================================================================
        // MODE 1: HARI INI
        // =========================================================================
        if ($periode === 'hari_ini') {
            // 1. Penjualan Hari Ini List
            $penjualanHariIni = [];
            foreach ($penjualan as $ts) {
                $jam = $ts->dibuat_pada ? Carbon::parse($ts->dibuat_pada)->format('H.i') : '10.00';
                $firstDetail = $ts->detailPenjualan->first();
                $namaBarang = $firstDetail && $firstDetail->produk ? $firstDetail->produk->nama_produk : 'Transaksi';
                if ($ts->detailPenjualan->count() > 1) {
                    $namaBarang .= ' (+' . ($ts->detailPenjualan->count() - 1) . ' item lain)';
                }
                $qty = $ts->detailPenjualan->sum('jumlah') . ' ' . ($firstDetail && $firstDetail->produk ? $firstDetail->produk->satuan : 'Item');

                $penjualanHariIni[] = [
                    'jam' => $jam,
                    'barang' => $namaBarang,
                    'jumlah' => $qty,
                    'total' => 'Rp ' . number_format($ts->total_harga, 0, ',', '.'),
                ];
            }
            $penjualanHariIniTotal = 'Rp ' . number_format($totalOmzet, 0, ',', '.');

            // 2. Barang Terjual Hari Ini (Peringkat Produk)
            $groupedSales = $allSaleDetails->groupBy('id_produk');
            $barangTerjualHariIni = [];
            $rank = 1;
            $sortedGroups = $groupedSales->sortByDesc(function ($group) {
                return $group->sum('jumlah');
            });

            foreach ($sortedGroups as $idProduk => $group) {
                $produk = $group->first()->produk;
                $nama = $produk ? $produk->nama_produk : 'Produk #' . $idProduk;
                $terjualQty = $group->sum('jumlah');
                $satuan = $produk ? $produk->satuan : 'Item';
                $omzetItem = $group->sum('subtotal');
                $barangTerjualHariIni[] = [
                    'rank' => $rank++,
                    'nama' => $nama,
                    'terjual' => $terjualQty . ' ' . $satuan . ' terjual',
                    'omzet' => 'Rp ' . number_format($omzetItem, 0, ',', '.'),
                ];
            }

            // 3. Perubahan Stok Hari Ini
            $perubahanStok = [];
            foreach ($allProduk as $p) {
                $masukQty = (int) $allMasukDetails->where('id_produk', $p->id_produk)->sum('jumlah');
                $terjualQty = (int) $allSaleDetails->where('id_produk', $p->id_produk)->sum('jumlah');
                $stokAkhir = (int) $p->stok;
                $stokAwal = $stokAkhir - $masukQty + $terjualQty;

                $status = 'Aman';
                $statusBg = '#e3f6ec';
                $statusColor = '#0f7a47';
                if ($stokAkhir <= 0) {
                    $status = 'Habis';
                    $statusBg = '#ffe5e8';
                    $statusColor = '#991B1B';
                } elseif ($stokAkhir <= 5) {
                    $status = 'Menipis';
                    $statusBg = '#fff1e0';
                    $statusColor = '#8a4a00';
                }

                $perubahanStok[] = [
                    'barang' => $p->nama_produk,
                    'stok_awal' => $stokAwal . ' ' . $p->satuan,
                    'masuk' => $masukQty,
                    'terjual' => $terjualQty > 0 ? '-' . $terjualQty : '0',
                    'stok_akhir' => $stokAkhir . ' ' . $p->satuan,
                    'status' => $status,
                    'status_bg' => $statusBg,
                    'status_color' => $statusColor,
                    'has_movement' => ($masukQty > 0 || $terjualQty > 0) ? 1 : 0,
                ];
            }

            // Urutkan yang ada pergerakan hari ini paling atas, lalu alfabetis
            usort($perubahanStok, function ($a, $b) {
                if ($a['has_movement'] !== $b['has_movement']) {
                    return $b['has_movement'] <=> $a['has_movement'];
                }
                return strcmp($a['barang'], $b['barang']);
            });

            return view('laporan.index', compact(
                'periode',
                'dateLabel',
                'kpi',
                'penjualanHariIni',
                'penjualanHariIniTotal',
                'barangTerjualHariIni',
                'perubahanStok',
                'ownerName',
                'ownerInitials'
            ));
        }

        // =========================================================================
        // MODE 2: MINGGU INI & BULAN INI
        // =========================================================================
        $donutTotal = 'Rp ' . number_format($totalOmzet, 0, ',', '.');
        $daysCount = max(1, $startDate->diffInDays($endDate) + 1);
        $donutRataRata = 'Rata-rata Rp ' . number_format($daysCount > 0 ? round($totalOmzet / $daysCount) : 0, 0, ',', '.') . '/hari';

        // 1. Donut Segments (Breakdown 7 hari atau per hari periode)
        // Palet warna lembut (muted) per hari agar tetap berbeda namun tidak mencolok
        $colors = ['#3B5B8A', '#C9A959', '#4D8B6F', '#B55D5D', '#5E7EA8', '#C48A5A', '#7B8794'];
        $donutSegments = [];
        $circ = 477.52; // 2 * pi * 76
        $accumulatedOffset = 0;
        $highestNominal = -1;
        $daySales = [];

        // Hitung nominal per hari untuk 7 hari dalam minggu berjalan
        $startLoop = ($periode === 'minggu_ini') ? $startDate->copy() : $now->copy()->subDays(6)->startOfDay();
        for ($i = 0; $i < 7; $i++) {
            $curDay = $startLoop->copy()->addDays($i);
            $dayName = $curDay->locale('id')->isoFormat('dddd');
            $dayNominal = (float) Penjualan::where(function ($q) use ($curDay) {
                    $q->whereDate('tanggal_penjualan', $curDay->toDateString())
                      ->orWhereDate('dibuat_pada', $curDay->toDateString());
                })->sum('total_harga');

            $daySales[] = [
                'hari' => $dayName,
                'nominal_num' => $dayNominal,
            ];
            if ($dayNominal > $highestNominal) {
                $highestNominal = $dayNominal;
            }
        }

        $sumWeekSales = array_sum(array_column($daySales, 'nominal_num'));
        foreach ($daySales as $idx => $ds) {
            $nominal = $ds['nominal_num'];
            $persenNum = ($sumWeekSales > 0) ? round(($nominal / $sumWeekSales) * 100) : 0;
            $dashLength = ($persenNum / 100) * $circ;
            $dashGap = max(0, $circ - $dashLength);

            $donutSegments[] = [
                'hari' => $ds['hari'],
                'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                'persen' => $persenNum . '%',
                'color' => $colors[$idx % count($colors)],
                'is_highest' => ($highestNominal > 0 && $nominal === $highestNominal),
                'dasharray' => round($dashLength, 2) . ' ' . round($dashGap, 2),
                'dashoffset' => round(-$accumulatedOffset, 2),
            ];
            $accumulatedOffset += $dashLength;
        }

        // 2. Produk Terlaris Periode Ini
        $groupedSales = $allSaleDetails->groupBy('id_produk');
        $produkTerlaris = [];
        $rank = 1;
        $sortedGroups = $groupedSales->sortByDesc(function ($group) {
            return $group->sum('jumlah');
        })->take(5);

        foreach ($sortedGroups as $idProduk => $group) {
            $produk = $group->first()->produk;
            $nama = $produk ? $produk->nama_produk : 'Produk #' . $idProduk;
            $terjualQty = $group->sum('jumlah');
            $satuan = $produk ? $produk->satuan : 'Item';
            $omzetItem = $group->sum('subtotal');
            $produkTerlaris[] = [
                'rank' => $rank++,
                'nama' => $nama,
                'terjual' => $terjualQty . ' ' . $satuan . ' terjual',
                'omzet' => 'Rp ' . number_format($omzetItem, 0, ',', '.'),
            ];
        }

        // 3. Laporan Stok Keseluruhan Periode Ini
        $laporanStok = [];
        foreach ($allProduk as $p) {
            $masukQty = (int) $allMasukDetails->where('id_produk', $p->id_produk)->sum('jumlah');
            $terjualQty = (int) $allSaleDetails->where('id_produk', $p->id_produk)->sum('jumlah');
            $stokAkhir = (int) $p->stok;
            $stokAwal = $stokAkhir - $masukQty + $terjualQty;

            $status = 'Aman';
            $statusBg = '#e3f6ec';
            $statusColor = '#0f7a47';
            if ($stokAkhir <= 0) {
                $status = 'Habis';
                $statusBg = '#ffe5e8';
                $statusColor = '#991B1B';
            } elseif ($stokAkhir <= 5) {
                $status = 'Menipis';
                $statusBg = '#fff1e0';
                $statusColor = '#8a4a00';
            }

            $laporanStok[] = [
                'barang' => $p->nama_produk,
                'stok_awal' => $stokAwal . ' ' . $p->satuan,
                'masuk' => $masukQty,
                'terjual' => $terjualQty,
                'stok_akhir' => $stokAkhir . ' ' . $p->satuan,
                'status' => $status,
                'status_bg' => $statusBg,
                'status_color' => $statusColor,
                'has_movement' => ($masukQty > 0 || $terjualQty > 0) ? 1 : 0,
            ];
        }

        usort($laporanStok, function ($a, $b) {
            if ($a['has_movement'] !== $b['has_movement']) {
                return $b['has_movement'] <=> $a['has_movement'];
            }
            return strcmp($a['barang'], $b['barang']);
        });

        return view('laporan.index', compact(
            'periode',
            'dateLabel',
            'kpi',
            'donutTotal',
            'donutRataRata',
            'donutSegments',
            'produkTerlaris',
            'laporanStok',
            'ownerName',
            'ownerInitials'
        ));
    }
}
