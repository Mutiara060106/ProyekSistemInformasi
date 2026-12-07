<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerAuthenticated
{
    /**
     * Memastikan pengguna terautentikasi, aktif, ber-role Owner,
     * serta sesi belum melewati idle timeout maupun absolute timeout (OWASP ASVS L1).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $this->unauthorizedResponse($request, 'Sesi tidak valid atau Anda belum masuk.');
        }

        $user = Auth::user();

        // Pastikan akun masih aktif
        if ((int) ($user->status_aktif ?? 0) !== 1) {
            return $this->forceLogout($request, 'Akun Anda tidak aktif. Silakan hubungi administrator.', 403);
        }

        // Validasi Role-Based Access Control (RBAC): khusus Owner / peran internal yang diizinkan
        if (!method_exists($user, 'isOwner') || !$user->isOwner()) {
            if ($request->expectsJson() || $request->ajax() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden. Anda tidak memiliki hak akses.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus untuk Owner.');
        }

        // Validasi session_version (mencegah sesi lama tetap aktif setelah reset password)
        $sessionVersion = $request->session()->get('auth_session_version');
        $userSessionVersion = (int) ($user->session_version ?? 1);
        if ($sessionVersion !== null && (int) $sessionVersion !== $userSessionVersion) {
            return $this->forceLogout($request, 'Sesi Anda telah diakhiri karena perubahan kata sandi. Silakan masuk kembali.', 401);
        }

        // Enforce Idle Timeout (30 menit default) & Absolute Expiration (60 menit default)
        $now = now()->timestamp;
        $idleTimeoutSeconds = max(60, (int) config('session.lifetime', 30) * 60);
        $absoluteTimeoutSeconds = max(300, (int) config('session.absolute_lifetime', 60) * 60);

        $lastActivity = (int) $request->session()->get('auth_last_activity', $now);
        $loginAt = (int) $request->session()->get('auth_login_at', $now);

        if (($now - $lastActivity) > $idleTimeoutSeconds || ($now - $loginAt) > $absoluteTimeoutSeconds) {
            return $this->forceLogout($request, 'Sesi Anda telah berakhir karena batas waktu keamanan. Silakan masuk kembali.', 401);
        }

        // Perbarui stempel waktu aktivitas & inisialisasi jika belum ada
        $request->session()->put('auth_last_activity', $now);
        if (!$request->session()->has('auth_login_at')) {
            $request->session()->put('auth_login_at', $now);
        }
        if (!$request->session()->has('auth_session_version')) {
            $request->session()->put('auth_session_version', $userSessionVersion);
        }

        return $next($request);
    }

    private function forceLogout(Request $request, string $message, int $statusCode): Response
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return $this->unauthorizedResponse($request, $message, $statusCode);
    }

    private function unauthorizedResponse(Request $request, string $message, int $statusCode = 401): Response
    {
        if ($request->expectsJson() || $request->ajax() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $statusCode);
        }

        return redirect()->route('login')->with('error', $message);
    }
}
