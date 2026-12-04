<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Halaman login dan register hanya untuk tamu.
 * User yang sudah login diarahkan ke halaman sesuai role-nya.
 */
class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return;
        }

        return match (session()->get('role')) {
            'admin'    => redirect()->to('/admin'),
            'operator' => redirect()->to('/operator'),
            default    => redirect()->to('/'),
        };
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses tambahan
    }
}
