<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Memeriksa hak akses pengguna berdasarkan parameter role pada route middleware.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // 1. Pastikan pengguna sudah login sebelum memeriksa role
        if ($user === null) {
            abort(403, 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // 2. Blokir akses jika role pengguna tidak termasuk dalam daftar role yang diizinkan
        if (! in_array($user->role, $roles, true)) {
            if ($user->role === 'admin' && in_array('customer', $roles, true)) {
                abort(403, 'Akses ditolak: Akun Admin tidak dapat mengakses halaman booking atau transaksi customer. Silakan kembali ke Panel Admin.');
            }

            if ($user->role === 'customer' && in_array('admin', $roles, true)) {
                abort(403, 'Akses ditolak: Halaman ini hanya dapat diakses oleh Administrator RentGo.');
            }

            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        // 3. Lanjutkan request ke controller tujuan jika role sesuai
        return $next($request);
    }
}
