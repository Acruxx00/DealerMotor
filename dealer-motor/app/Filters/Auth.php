<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter Autentikasi & Autorisasi Level
 *
 * Penggunaan di Routes:
 *   ['filter' => 'auth']          → Hanya cek login
 *   ['filter' => 'auth:0']        → Login + level 0 (Owner)
 *   ['filter' => 'auth:1']        → Login + level 1 (Admin)
 *   ['filter' => 'auth:2']        → Login + level 2 (Gudang)
 *   ['filter' => 'auth:3']        → Login + level 3 (Customer)
 *   ['filter' => 'auth:0,1']      → Login + level 0 atau 1
 */
class Auth implements FilterInterface
{
    /**
     * Jalankan sebelum controller.
     * Cek apakah user sudah login dan memiliki level yang sesuai.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika ada argument level, cek otorisasi
        if ($arguments !== null && is_array($arguments)) {
            $userLevel = (int) session()->get('level');
            $allowedLevels = array_map('intval', $arguments);

            if (!in_array($userLevel, $allowedLevels)) {
                // Redirect ke dashboard masing-masing
                return redirect()->to('/dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }
    }

    /**
     * Jalankan setelah controller.
     */
    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada yang perlu dilakukan setelah controller
    }
}
