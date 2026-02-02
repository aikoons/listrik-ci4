<?php

/**
 * AuthFilter - Filter untuk cek authentication
 * 
 * @package    App\Filters
 * @author     PLN System
 * @version    1.0.0
 */

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Jalankan sebelum controller dieksekusi
     * 
     * @param RequestInterface $request
     * @param array|null $arguments
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Cek apakah user sudah login
        if (!$session->get('logged_in')) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek role-based access jika ada arguments
        if ($arguments !== null) {
            $userLevel = $session->get('nama_level');

            // Jika user bukan admin dan mencoba akses halaman admin-only
            if (in_array('admin', $arguments) && $userLevel !== 'Admin') {
                return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Halaman ini khusus Admin.');
            }
        }

        return $request;
    }

    /**
     * Jalankan setelah controller dieksekusi
     * 
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param array|null $arguments
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah controller
        return $response;
    }
}
