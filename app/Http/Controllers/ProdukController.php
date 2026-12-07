<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukController extends Controller
{
    // Menampilkan data produk dan kategori
    public function index(Request $request)
    {
        $search = $request->input('search');
        $id_kategori = $request->input('kategori');

        try {
            $query = Produk::with('kategori')
                ->leftJoin('tbl_kategori', 'tbl_produk.id_kategori', '=', 'tbl_kategori.id_kategori')
                ->select('tbl_produk.*');

            if (!empty($search)) {
                $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $search);
                $query->where(function($q) use ($escapedSearch) {
                    $q->where('tbl_produk.nama_produk', 'like', "%{$escapedSearch}%")
                      ->orWhere('tbl_produk.id_produk', 'like', "%{$escapedSearch}%");
                });
            }

            if (!empty($id_kategori) && $id_kategori !== 'all') {
                $query->where('tbl_produk.id_kategori', $id_kategori);
            }

            $produk = $query
                ->orderByRaw("COALESCE(tbl_kategori.nama_kategori, 'ZZZ') ASC")
                ->orderBy('tbl_produk.nama_produk', 'asc')
                ->orderBy('tbl_produk.id_produk', 'asc')
                ->paginate(15);
            $produk->appends($request->all());

            $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        } catch (\Throwable $e) {
            $produk = collect([]);
            $kategori = collect([]);
        }

        return view('produk.index', compact('produk', 'kategori', 'search', 'id_kategori'));
    }

    // Menambahkan data produk
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:0',
            'stok' => 'nullable|integer|min:0',
            'id_kategori' => 'nullable',
            'deskripsi' => 'nullable|string|max:500',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Cek duplikat nama barang di katalog
        $normalizedName = trim((string) $data['nama_produk']);
        $exists = Produk::whereRaw('LOWER(TRIM(nama_produk)) = ?', [strtolower($normalizedName)])->exists();
        if ($exists) {
            return redirect()->route('produk.index')
                ->withInput()
                ->with('toast_error_title', 'Barang gagal ditambahkan')
                ->with('toast_error_desc', 'Nama barang ini sudah terdaftar di katalog. Gunakan nama lain atau ubah barang yang sudah ada.');
        }

        // Stok awal masuk lewat menu Barang Masuk, default 0
        $data['stok'] = (int) $request->input('stok', 0);

        // Kategori handler
        if ($request->filled('id_kategori')) {
            $katVal = $request->input('id_kategori');
            if (is_numeric($katVal)) {
                $data['id_kategori'] = (int) $katVal;
            } else {
                $kategori = Kategori::firstOrCreate(['nama_kategori' => $katVal]);
                $data['id_kategori'] = $kategori->id_kategori;
            }
        } else {
            $defaultKat = Kategori::first();
            $data['id_kategori'] = $defaultKat ? $defaultKat->id_kategori : null;
        }

        $data['status_stok'] = $data['stok'] <= $data['stok_minimum'] ? 'Menipis' : 'Aman';

        // Menyimpan foto ke storage
        if ($request->hasFile('foto_produk')) {
            $data['foto_produk'] = $request->file('foto_produk')
                ->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('produk.index')
            ->with('success', $data['nama_produk'] . ' sudah masuk ke katalog dan tampil untuk pelanggan.')
            ->with('toast_title', 'Barang berhasil ditambahkan')
            ->with('toast_product', $data['nama_produk'])
            ->with('toast_desc', 'sudah masuk ke katalog dan tampil untuk pelanggan.')
            ->with('toast_show_catalog_link', true);
    }

    // Mengubah data produk
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:20',
            'stok_minimum' => 'required|integer|min:0',
            'stok' => 'nullable|integer|min:0',
            'id_kategori' => 'nullable',
            'deskripsi' => 'nullable|string|max:500',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['stok'] = (int) $request->input('stok', $produk->stok);

        if ($request->filled('id_kategori')) {
            $katVal = $request->input('id_kategori');
            if (is_numeric($katVal)) {
                $data['id_kategori'] = (int) $katVal;
            } else {
                $kategori = Kategori::firstOrCreate(['nama_kategori' => $katVal]);
                $data['id_kategori'] = $kategori->id_kategori;
            }
        }

        $data['status_stok'] = $data['stok'] <= $data['stok_minimum'] ? 'Menipis' : 'Aman';

        // Mengganti foto lama jika ada foto baru
        if ($request->hasFile('foto_produk')) {
            if ($produk->foto_produk) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $data['foto_produk'] = $request->file('foto_produk')
                ->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', $data['nama_produk'] . ' berhasil diperbarui pada katalog toko.')
            ->with('toast_title', 'Barang berhasil diperbarui')
            ->with('toast_product', $data['nama_produk'])
            ->with('toast_desc', 'berhasil diperbarui pada katalog toko.');
    }

    // Menghapus data produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $namaProduk = $produk->nama_produk;

        // Menghapus file foto produk
        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', $namaProduk . ' sudah dihapus dari katalog dan tidak lagi tampil untuk pelanggan.')
            ->with('toast_title', 'Barang berhasil dihapus')
            ->with('toast_product', $namaProduk)
            ->with('toast_desc', 'sudah dihapus dari katalog dan tidak lagi tampil untuk pelanggan.');
    }
}
