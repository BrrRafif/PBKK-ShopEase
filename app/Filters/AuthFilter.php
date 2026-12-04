<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Memeriksa status login dan role sebelum halaman terlindungi dibuka
 * (HOL Authentication, Tahap 7).
 *
 * Contoh pemakaian di Routes.php:
 *   'filter' => 'auth'           harus login
 *   'filter' => 'auth:admin'     harus login dan ber-role admin
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            $session->setFlashdata('error', 'Silakan login terlebih dahulu.');

            return redirect()->to('/login');
        }

        if (! empty($arguments) && ! in_array($session->get('role'), $arguments, true)) {
            $session->setFlashdata('error', 'Anda tidak memiliki akses ke halaman tersebut.');

            return redirect()->to('/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses tambahan
    }
}
