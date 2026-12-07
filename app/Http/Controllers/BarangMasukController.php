<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;

class BarangMasukController extends Controller
{
    // Menampilkan halaman Barang Masuk
    public function create()
    {
        try {
            $produk = Produk::orderBy('nama_produk', 'asc')->get();
        } catch (\Throwable $e) {
            $produk = collect([]);
        }

        return view('barang-masuk.create', compact('produk'));
    }

    // Menyimpan transaksi Barang Masuk
    public function store(Request $request)
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Validasi data transaksi
        $request->validate([
            'nomor_nota' => 'required|string|max:50',
            'tanggal_masuk' => 'required|string',
            'nama_supplier' => 'required|string|max:100',

            'items' => 'required|array|min:1',
            'items.*.id_produk' => 'required|integer|distinct|exists:tbl_produk,id_produk',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_beli' => 'nullable|numeric|min:0',
        ]);

        try {
            $recordedItems = [];
            $barangMasukObj = null;

            DB::transaction(function () use ($request, &$recordedItems, &$barangMasukObj) {

                // Konversi tanggal masuk ke format Y-m-d jika berupa string tanggal
                $tgl = $request->tanggal_masuk;
                try {
                    $parsedDate = date('Y-m-d', strtotime($tgl));
                    if (!$parsedDate || $parsedDate === '1970-01-01') {
                        $parsedDate = now()->toDateString();
                    }
                } catch (\Throwable $e) {
                    $parsedDate = now()->toDateString();
                }

                // Simpan informasi transaksi
                $barangMasuk = BarangMasuk::create([
                    'nomor_nota' => $request->nomor_nota,
                    'tanggal_masuk' => $parsedDate,
                    'nama_supplier' => $request->nama_supplier,
                    'id_pengguna' => Auth::id(),
                    'dibuat_pada' => now(),
                ]);
                $barangMasukObj = $barangMasuk;

                // Simpan detail produk dan perbarui stok
                foreach ($request->items as $item) {

                    $produk = Produk::where(
                        'id_produk',
                        $item['id_produk']
                    )->lockForUpdate()->firstOrFail();

                    $prevStok = (int) $produk->stok;
                    $prevStatus = $produk->status_stok;

                    $jumlah = (int) $item['jumlah'];
                    $hargaBeli = isset($item['harga_beli']) && $item['harga_beli'] !== '' 
                        ? (float) $item['harga_beli'] 
                        : (float) ($produk->harga_beli ?? 0);

                    // Hitung subtotal
                    $subtotal = $jumlah * $hargaBeli;

                    // Simpan detail barang masuk
                    DetailBarangMasuk::create([
                        'id_barang_masuk' => $barangMasuk->id_barang_masuk,
                        'id_produk' => $produk->id_produk,
                        'jumlah' => $jumlah,
                        'harga_beli' => $hargaBeli,
                        'subtotal' => $subtotal,
                    ]);

                    // Tambahkan stok produk
                    $produk->stok = (int) $produk->stok + $jumlah;

                    // Perbarui status stok
                    if ($produk->stok <= $produk->stok_minimum) {
                        $produk->status_stok = 'Menipis';
                    } else {
                        $produk->status_stok = 'Aman';
                    }

                    $produk->save();

                    $recordedItems[] = [
                        'id_produk' => $produk->id_produk,
                        'nama_produk' => $produk->nama_produk,
                        'satuan' => $produk->satuan ?? 'Pcs',
                        'jumlah_masuk' => $jumlah,
                        'stok_sekarang' => $produk->stok,
                        'status_stok' => $produk->status_stok,
                        'prev_stok' => $prevStok,
                        'prev_status' => $prevStatus,
                    ];
                }

            });

            return redirect()
                ->route('barang-masuk.create')
                ->with('success', 'Barang masuk berhasil disimpan. Stok sudah bertambah.')
                ->with('last_transaksi', [
                    'nomor_nota' => $barangMasukObj ? $barangMasukObj->nomor_nota : $request->nomor_nota,
                    'nama_supplier' => $barangMasukObj ? $barangMasukObj->nama_supplier : $request->nama_supplier,
                    'tanggal_masuk' => $barangMasukObj ? date('d F Y', strtotime($barangMasukObj->tanggal_masuk)) : date('d F Y'),
                    'items' => $recordedItems
                ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('BarangMasuk store failed', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->withErrors([
                    'database' => 'Transaksi gagal disimpan. Silakan periksa kembali data yang dimasukkan.',
                ]);
        }
    }
}
