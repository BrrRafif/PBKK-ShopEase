<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Registrasi, login, dan logout (HOL Authentication, Tahap 4).
 */
class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan halaman registrasi
    public function register()
    {
        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    // Memvalidasi dan menyimpan akun baru
    public function store()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique'   => 'Email sudah terdaftar.',
                ],
            ],
            'phone' => [
                'rules'  => 'permit_empty|numeric|min_length[10]|max_length[15]',
                'errors' => [
                    'numeric'    => 'Nomor telepon hanya boleh berisi angka.',
                    'min_length' => 'Nomor telepon minimal 10 digit.',
                    'max_length' => 'Nomor telepon maksimal 15 digit.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                ],
            ],
            'password_confirm' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches'  => 'Konfirmasi password tidak sama.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', [
                'title'      => 'Daftar Akun',
                'validation' => $this->validator,
            ]);
        }

        $this->userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer', // registrasi publik selalu menjadi customer
            'phone'    => $this->request->getPost('phone'),
            'address'  => $this->request->getPost('address'),
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    // Menampilkan halaman login
    public function login()
    {
        return view('auth/login', ['title' => 'Masuk']);
    }

    // Memeriksa email dan password, membuat session, lalu redirect sesuai role
    public function authenticate()
    {
        $rules = [
            'email'    => ['rules' => 'required|valid_email', 'errors' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.']],
            'password' => ['rules' => 'required', 'errors' => ['required' => 'Password wajib diisi.']],
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'title'      => 'Masuk',
                'validation' => $this->validator,
            ]);
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        // Pembatasan percobaan login: maksimal 5 kali per menit untuk tiap IP + email
        $throttler = service('throttler');

        if ($throttler->check(md5($this->request->getIPAddress() . '|' . $email), 5, MINUTE) === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.');
        }

        $user = $this->userModel->where('email', $email)->first();

        // Pesan sama untuk email tidak terdaftar maupun password salah,
        // agar orang lain tidak bisa menebak email yang sudah terdaftar.
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        // Regenerasi session ID setelah autentikasi berhasil
        session()->regenerate(true);

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id_user'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
        ]);

        $message = 'Selamat datang, ' . $user['name'] . '.';

        // Redirect sesuai role
        switch ($user['role']) {
            case 'admin':
                return redirect()->to('/admin')->with('success', $message);
            case 'operator':
                return redirect()->to('/operator')->with('success', $message);
            default:
                return redirect()->to('/')->with('success', $message);
        }
    }

    // Mengakhiri session
    public function logout()
    {
        // session()->destroy() seperti di HOL juga menghapus flashdata,
        // sehingga pesan logout tidak pernah tampil. Karena itu data login
        // dihapus satu per satu, lalu ID session dibuat ulang.
        session()->remove(['isLoggedIn', 'user_id', 'name', 'email', 'role']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
