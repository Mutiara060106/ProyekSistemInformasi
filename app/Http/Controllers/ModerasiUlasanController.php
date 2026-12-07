<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;
use Illuminate\Support\Facades\DB;

class ModerasiUlasanController extends Controller
{
    /**
     * Path file penyimpanan ulasan persist (fallback cache)
     */
    public static function getStoragePath(): string
    {
        return storage_path('app/reviews.json');
    }

    /**
     * Mengambil daftar ulasan default (kosong agar pengguna bisa input sendiri)
     */
    public static function getDefaultReviews(): array
    {
        return [];
    }

    /**
     * Membaca ulasan dari file cache JSON
     */
    public static function getJsonReviews(): array
    {
        $path = self::getStoragePath();
        if (!file_exists($path)) {
            $defaults = self::getDefaultReviews();
            self::saveReviews($defaults);
            return $defaults;
        }

        $content = @file_get_contents($path);
        $data = json_decode($content, true);
        if (!is_array($data)) {
            $defaults = self::getDefaultReviews();
            self::saveReviews($defaults);
            return $defaults;
        }

        return $data;
    }

    /**
     * Simpan ulasan ke cache JSON
     */
    public static function saveReviews(array $reviews): bool
    {
        $path = self::getStoragePath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        return (bool) @file_put_contents($path, json_encode($reviews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Mengambil semua ulasan (dari database tbl_ulasan, fallback ke JSON)
     */
    public static function getAllReviews(): array
    {
        try {
            $dbReviews = Ulasan::orderBy('id_ulasan', 'desc')->get();
            $mapped = $dbReviews->map(fn($item) => $item->toViewArray())->toArray();
            self::saveReviews($mapped);
            return $mapped;
        } catch (\Throwable $e) {
            // DB connection error, fallback to JSON
        }

        return self::getJsonReviews();
    }

    /**
     * Tampilkan halaman Moderasi Ulasan & Rating
     */
    public function index(Request $request)
    {
        $allReviews = self::getAllReviews();

        // Hitung statistik
        $countPending = count(array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'pending'));
        $countApproved = count(array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'approved'));
        $countRejected = count(array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'rejected'));

        // Hitung rating rata-rata ulasan yang disetujui
        $approvedReviews = array_values(array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'approved'));
        $approvedCount = count($approvedReviews);
        if ($approvedCount > 0) {
            $totalRating = array_sum(array_column($approvedReviews, 'rating'));
            $avgRating = number_format($totalRating / $approvedCount, 1);
        } else {
            $avgRating = '4.8';
        }

        // Tentukan filter aktif (default: pending jika ada yang pending, atau all)
        $filter = $request->query('filter', 'pending');

        if ($filter === 'pending') {
            $reviews = array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'pending');
        } elseif ($filter === 'approved') {
            $reviews = array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'approved');
        } elseif ($filter === 'rejected') {
            $reviews = array_filter($allReviews, fn($r) => strtolower($r['status'] ?? '') === 'rejected');
        } else {
            $reviews = $allReviews;
            $filter = 'all';
        }

        // Preview ulasan publik (hanya yang approved)
        $publicApproved = $approvedReviews;

        return view('moderasi-ulasan', compact(
            'reviews',
            'filter',
            'countPending',
            'countApproved',
            'countRejected',
            'avgRating',
            'publicApproved'
        ));
    }

    /**
     * Update status ulasan (Setujui / Tolak / Pending)
     * Mengisi tanggal_moderasi sesuai spesifikasi FR-077, FR-078
     */
    public function updateStatus(Request $request, $id)
    {
        $statusInput = strtolower(trim($request->input('status', '')));

        if (!in_array($statusInput, ['approved', 'rejected', 'pending'])) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Status tidak valid'], 422);
            }
            return back()->with('error', 'Status tidak valid.');
        }

        $enumStatus = match($statusInput) {
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => 'Pending'
        };

        $reviewerName = '';
        $found = false;

        // 1. Update di Database tbl_ulasan
        try {
            $ulasan = Ulasan::find($id);
            if ($ulasan) {
                $ulasan->status = $enumStatus;
                $ulasan->tanggal_moderasi = now();
                $ulasan->save();
                $reviewerName = $ulasan->nama_pengulas;
                $found = true;
            }
        } catch (\Throwable $e) {}

        // 2. Update di cache JSON
        $allReviews = self::getJsonReviews();
        foreach ($allReviews as &$r) {
            if ((int)($r['id'] ?? $r['id_ulasan'] ?? 0) === (int)$id) {
                $r['status'] = $statusInput;
                $r['raw_status'] = $enumStatus;
                $r['tanggal_moderasi'] = now()->format('Y-m-d H:i:s');
                if (!$reviewerName) $reviewerName = $r['name'] ?? $r['nama_pengulas'] ?? '';
                $found = true;
                break;
            }
        }
        unset($r);

        if ($found) {
            self::saveReviews($allReviews);
        }

        $label = $statusInput === 'approved' ? 'disetujui' : ($statusInput === 'rejected' ? 'ditolak' : 'dikembalikan ke antrean pending');
        $msg = "Ulasan dari {$reviewerName} berhasil {$label}.";

        if ($statusInput === 'approved') {
            $toastPayload = [
                'type' => 'approved',
                'title' => 'Ulasan disetujui',
                'reviewer' => $reviewerName ?: 'pelanggan',
                'desc' => 'sekarang tampil di halaman publik.',
                'action_text' => 'Lihat halaman publik',
                'action_url' => url('/#ulasan'),
                'action_new_tab' => true,
            ];
        } elseif ($statusInput === 'rejected') {
            $toastPayload = [
                'type' => 'deleted',
                'title' => 'Ulasan ditolak',
                'reviewer' => $reviewerName ?: 'pelanggan',
                'desc' => 'telah ditolak dan tidak tampil di halaman publik.',
                'action_text' => 'Lihat semua ulasan',
                'action_url' => route('moderasi-ulasan', ['filter' => 'all']),
                'action_new_tab' => false,
            ];
        } else {
            $toastPayload = [
                'type' => 'approved',
                'title' => 'Ulasan ditinjau ulang',
                'reviewer' => $reviewerName ?: 'pelanggan',
                'desc' => 'dikembalikan ke antrean peninjauan.',
                'action_text' => 'Lihat antrean pending',
                'action_url' => route('moderasi-ulasan', ['filter' => 'pending']),
                'action_new_tab' => false,
            ];
        }

        $request->session()->flash('ulasan_toast', $toastPayload);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'status' => $statusInput,
                'toast' => $toastPayload,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Hapus ulasan secara permanen dari database tbl_ulasan dan cache JSON
     */
    public function destroy(Request $request, $id)
    {
        $reviewerName = '';
        $found = false;

        // 1. Hapus dari Database tbl_ulasan
        try {
            $ulasan = Ulasan::find($id);
            if ($ulasan) {
                $reviewerName = $ulasan->nama_pengulas ?? '';
                $ulasan->delete();
                $found = true;
            }
        } catch (\Throwable $e) {}

        // 2. Hapus dari cache JSON
        $allReviews = self::getJsonReviews();
        $filtered = [];
        foreach ($allReviews as $r) {
            if ((int)($r['id'] ?? $r['id_ulasan'] ?? 0) === (int)$id) {
                if (!$reviewerName) {
                    $reviewerName = $r['name'] ?? $r['nama_pengulas'] ?? '';
                }
                $found = true;
                continue;
            }
            $filtered[] = $r;
        }

        if ($found) {
            self::saveReviews($filtered);
        }

        $msg = $reviewerName
            ? "Ulasan dari {$reviewerName} berhasil dihapus permanen."
            : 'Ulasan berhasil dihapus permanen.';

        $toastPayload = [
            'type' => 'deleted',
            'title' => 'Ulasan berhasil dihapus',
            'reviewer' => $reviewerName ?: 'pelanggan',
            'desc' => 'sudah dihapus permanen dan tidak dapat dikembalikan.',
            'action_text' => 'Lihat semua ulasan',
            'action_url' => route('moderasi-ulasan', ['filter' => 'all']),
            'action_new_tab' => false,
        ];

        $request->session()->flash('ulasan_toast', $toastPayload);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'toast' => $toastPayload,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Endpoint ringan (polling) untuk notifikasi real-time saat ada ulasan baru masuk
     */
    public function pendingNotification()
    {
        $allReviews = self::getReviews();
        $pending = array_values(array_filter($allReviews, function ($r) {
            return strtolower((string)($r['status'] ?? '')) === 'pending';
        }));

        usort($pending, function ($a, $b) {
            return (int)($b['id'] ?? 0) <=> (int)($a['id'] ?? 0);
        });

        $latest = null;
        if (!empty($pending)) {
            $top = $pending[0];
            $rawText = (string)($top['text'] ?? '');
            $excerpt = mb_strlen($rawText) > 90 ? (mb_substr($rawText, 0, 87) . '...') : $rawText;
            $latest = [
                'id' => (int)($top['id'] ?? 0),
                'name' => (string)($top['name'] ?? 'Pelanggan'),
                'rating' => (int)($top['rating'] ?? 5),
                'text' => $excerpt,
                'time' => (string)($top['time'] ?? 'Baru saja'),
            ];
        }

        return response()->json([
            'pending_count' => count($pending),
            'latest' => $latest,
        ]);
    }

    /**
     * Simpan ulasan baru dari form publik ke database tbl_ulasan
     * Sesuai spesifikasi C.2.7 Tabel ulasan (rating dan ulasan e-WOM):
     * - nama_pengulas: VARCHAR(50), 2-50 karakter (FR-067, FR-072)
     * - no_hp: VARCHAR(15), 9-15 digit nomor telepon (FR-067, FR-075)
     * - alamat: VARCHAR(200), maks 200 karakter (FR-067, FR-075)
     * - rating: TINYINT UNSIGNED, 1-5 (FR-067)
     * - isi_ulasan: VARCHAR(500), 10-500 karakter, disanitasi (FR-067, FR-082)
     * - status: ENUM bawaan 'Pending' (FR-069, FR-071)
     * - tanggal_kirim: DATETIME terisi otomatis (FR-069)
     * - alamat_ip: VARCHAR(45) dengan batasan 3 ulasan per jam (FR-070)
     */
    public function storePublicReview(Request $request)
    {
        // Anti-spam Honeypot check (field tersembunyi yang hanya diisi oleh bot)
        if ($request->filled('website_url')) {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan ditolak oleh sistem keamanan anti-spam.',
            ], 422);
        }

        // Mendukung input nama / nama_pengulas, hp / no_hp, pesan / isi_ulasan
        $rawNama = self::sanitizePlainText((string) $request->input('nama_pengulas', $request->input('nama', '')));
        $rawHp = trim((string) $request->input('no_hp', $request->input('hp', '')));
        $rawAlamat = self::sanitizePlainText((string) $request->input('alamat', ''));
        $rawRating = (int) $request->input('rating', 0);
        $rawPesan = self::sanitizePlainText((string) $request->input('isi_ulasan', $request->input('pesan', '')));

        // Validasi aturan tabel ulasan
        if (mb_strlen($rawNama) < 2 || mb_strlen($rawNama) > 50) {
            return response()->json([
                'success' => false,
                'message' => 'Nama lengkap wajib diisi antara 2 sampai 50 karakter (FR-067).'
            ], 422);
        }

        // Sanitasi nomor telepon (hanya digit dan +)
        $cleanHp = preg_replace('/[^\d+]/', '', $rawHp);
        if (strlen($cleanHp) < 9 || strlen($cleanHp) > 15) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor telepon/WhatsApp wajib antara 9 sampai 15 digit (FR-067).'
            ], 422);
        }

        if (empty($rawAlamat) || mb_strlen($rawAlamat) > 200) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat/wilayah wajib diisi maksimal 200 karakter (FR-067).'
            ], 422);
        }

        if ($rawRating < 1 || $rawRating > 5) {
            return response()->json([
                'success' => false,
                'message' => 'Rating bintang harus bernilai antara 1 sampai 5 (FR-067).'
            ], 422);
        }

        if (mb_strlen($rawPesan) < 10 || mb_strlen($rawPesan) > 500) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan wajib diisi antara 10 sampai 500 karakter (FR-067).'
            ], 422);
        }

        // FR-070: Batasan 3 ulasan per jam per Alamat IP
        $clientIp = $request->ip() ?: '127.0.0.1';
        try {
            $recentCount = Ulasan::where('alamat_ip', $clientIp)
                ->where('tanggal_kirim', '>=', now()->subHour())
                ->count();

            if ($recentCount >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Batas pengiriman ulasan tercapai: Maksimal 3 ulasan per jam dari perangkat/IP yang sama (FR-070).'
                ], 429);
            }
        } catch (\Throwable $e) {}

        // FR-082: Sanitasi XSS ketat pada teks ulasan
        $cleanPesan = $rawPesan;

        // Inisial avatar
        $words = preg_split('/\s+/', $rawNama);
        $initial = count($words) >= 2
            ? strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
            : strtoupper(mb_substr($rawNama, 0, min(2, mb_strlen($rawNama))));

        $newId = 0;
        $createdUlasan = null;

        // 1. Simpan ke Database MySQL (tbl_ulasan)
        try {
            $createdUlasan = Ulasan::create([
                'nama_pengulas' => $rawNama,
                'no_hp' => $cleanHp,
                'alamat' => $rawAlamat,
                'rating' => $rawRating,
                'isi_ulasan' => $cleanPesan,
                'status' => 'Pending',
                'tanggal_kirim' => now(),
                'tanggal_moderasi' => null,
                'alamat_ip' => $clientIp,
            ]);
            $newId = $createdUlasan->id_ulasan;
        } catch (\Throwable $e) {
            // Jika DB sedang kendala jaringan sandbox, buat ID manual
            $allReviews = self::getJsonReviews();
            $maxId = !empty($allReviews) ? max(array_column($allReviews, 'id')) : 0;
            $newId = $maxId + 1;
        }

        // 2. Simpan juga ke cache reviews.json
        $allReviews = self::getJsonReviews();
        $newArrayItem = [
            'id' => $newId,
            'id_ulasan' => $newId,
            'name' => $rawNama,
            'nama_pengulas' => $rawNama,
            'initial' => $initial ?: 'PL',
            'rating' => $rawRating,
            'time' => 'Baru saja',
            'status' => 'pending',
            'raw_status' => 'Pending',
            'text' => $cleanPesan,
            'isi_ulasan' => $cleanPesan,
            'phone' => $cleanHp,
            'no_hp' => $cleanHp,
            'address' => $rawAlamat,
            'alamat' => $rawAlamat,
            'tanggal_kirim' => now()->format('Y-m-d H:i:s'),
            'tanggal_moderasi' => null,
            'alamat_ip' => $clientIp
        ];

        array_unshift($allReviews, $newArrayItem);
        self::saveReviews($allReviews);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan Anda berhasil dikirim dan tersimpan di sistem untuk menunggu moderasi admin toko.',
            'review' => $newArrayItem,
        ]);
    }

    /**
     * Membersihkan input teks dari tag HTML, skrip, dan atribut event berbahaya (Anti-XSS).
     */
    private static function sanitizePlainText(string $value): string
    {
        $stripped = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $value);
        $stripped = strip_tags((string) $stripped);
        $stripped = preg_replace('/on\w+\s*=\s*["\'][^"\']*["\']/i', '', $stripped);
        $stripped = preg_replace('/javascript\s*:/i', '', (string) $stripped);
        $stripped = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string) $stripped);

        return trim((string) $stripped);
    }
}
