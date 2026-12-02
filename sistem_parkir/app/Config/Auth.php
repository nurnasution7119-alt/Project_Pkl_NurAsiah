
<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        if ($user['status'] !== 'aktif') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun kamu tidak aktif.');
        }

        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'nama'    => $user['nama'],
            'email'   => $user['email'],
            'role'    => $user['role'],
            'logged_in' => true,
        ]);

        return redirect()->to(
            base_url($user['role'] . '/dashboard')
        );
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('/'));
    }
}
