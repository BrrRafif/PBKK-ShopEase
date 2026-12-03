<?php

namespace App\Controllers;

/**
 * Pada pertemuan ini AuthController baru menampilkan halaman.
 * Proses registrasi, login, session, dan logout ditambahkan
 * pada pertemuan Authentication.
 */
class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Masuk']);
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Daftar Akun']);
    }
}
