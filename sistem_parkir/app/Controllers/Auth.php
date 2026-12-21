<?php
namespace App\Controllers;

use PHPMailer\PHPMailer\PHPMailer;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    // HALAMAN REGISTER
    public function register()
    {
        return view('auth/register');
    }

    // HALAMAN CHANGE PASSWORD
    public function changePassword()
    {
        if (!session()->get('user_id')) {
            return redirect()->to(base_url('login'));
        }

        return view('auth/change_password');
    }

    // PROSES CHANGE PASSWORD
    public function processChangePassword()
    {
        if (!session()->get('user_id')) {
            return redirect()->to(base_url('login'));
        }

        $passwordLama = (string) $this->request->getPost('password_lama');
        $passwordBaru = (string) $this->request->getPost('password_baru');
        $konfirmasi = (string) $this->request->getPost('konfirmasi');

        if (
            $passwordLama === '' ||
            $passwordBaru === '' ||
            $konfirmasi === ''
        ) {
            return redirect()->back()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if (strlen($passwordBaru) < 8) {
            return redirect()->back()
                ->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()
                ->with('error', 'Konfirmasi password baru tidak sama.');
        }

        if ($passwordLama === $passwordBaru) {
            return redirect()->back()
                ->with('error', 'Password baru harus berbeda dari password lama.');
        }

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('id', session()->get('user_id'))
            ->get()
            ->getRowArray();

        if (!$user || !password_verify($passwordLama, $user['password'])) {
            return redirect()->back()
                ->with('error', 'Password lama yang kamu masukkan salah.');
        }

        $hashPassword = password_hash($passwordBaru, PASSWORD_DEFAULT);

        $db->table('users')
            ->where('id', $user['id'])
            ->update([
                'password' => $hashPassword
            ]);

        return redirect()->to(base_url('change-password'))
            ->with('success', 'Password berhasil diubah.');
    }

    // HALAMAN LUPA PASSWORD
    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    // PROSES PERMINTAAN RESET PASSWORD
    public function processForgotPassword()
    {
        $email = trim((string) $this->request->getPost('email'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Masukkan alamat email yang valid.');
        }

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->select('id, nama, email')
            ->where('email', $email)
            ->where('status', 'aktif')
            ->get()
            ->getRowArray();

        // Pesan dibuat sama agar tidak membocorkan email yang terdaftar.
        if (!$user) {
            return redirect()->back()
                ->with('success', 'Jika email terdaftar, link reset password akan dikirim.');
        }

        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expires = date('Y-m-d H:i:s', time() + 3600);

        $db->table('users')
            ->where('id', $user['id'])
            ->update([
                'reset_token_hash' => $tokenHash,
                'reset_expires_at' => $expires,
            ]);

        $link = base_url('reset-password?token=' . urlencode($token));

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->SMTPDebug = 2;
            $mail->Debugoutput = function ($str, $level) {
    log_message('error', 'SMTP DEBUG [' . $level . ']: ' . trim($str));
};
            $mail->Host = env('PARKIR_SMTP_HOST');
            $mail->SMTPAuth = true;
            $mail->Username = env('PARKIR_SMTP_USER');
            log_message('error', 'SMTP USER tersedia: ' . (env('PARKIR_SMTP_USER') ? 'YA' : 'TIDAK'));
            log_message('error', 'SMTP PASS tersedia: ' . (env('PARKIR_SMTP_PASS') ? 'YA' : 'TIDAK'));
            log_message('error', 'Panjang SMTP PASS: ' . strlen((string) env('PARKIR_SMTP_PASS')));
            log_message('error', 'SMTP USER terbaca: ' . (env('PARKIR_SMTP_USER') ?: 'KOSONG'));
            log_message('error', 'SMTP PASS tersedia: ' . (env('PARKIR_SMTP_PASS') ? 'YA' : 'TIDAK'));
            $mail->Password = env('PARKIR_SMTP_PASS');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int) env('PARKIR_SMTP_PORT', 587);

            $mail->setFrom(
                env('PARKIR_SMTP_FROM'),
                env('PARKIR_SMTP_NAME', 'ParkirKu')
            );

            $mail->addAddress($user['email'], $user['nama']);
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password - PARKIRKU';

            $namaAman = htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8');
            $linkAman = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');

            $mail->Body = "
                <div style='font-family:Arial,sans-serif;padding:20px;'>
                    <h2>Reset Password PARKIRKU</h2>
                    <p>Halo, {$namaAman}.</p>
                    <p>Kami menerima permintaan untuk mengganti password akun kamu.</p>
                    <p>
                        <a href='{$linkAman}'
                           style='background:#2475d0;color:white;
                           padding:12px 20px;text-decoration:none;
                           border-radius:6px;display:inline-block;'>
                           Reset Password Sekarang
                        </a>
                    </p>
                    <p>Link ini berlaku selama 1 jam.</p>
                    <p>Jika kamu tidak meminta penggantian password,
                    abaikan email ini.</p>
                    <p>Terima kasih,<br>PARKIRKU</p>
                </div>
            ";

            $mail->AltBody = "Buka link berikut untuk reset password: {$link}. Link berlaku selama 1 jam.";

            $mail->send();

            return redirect()->back()
                ->with('success', 'Jika email terdaftar, link reset password akan dikirim.');

        } catch (\Throwable $e) {
            // Batalkan token jika email gagal dikirim.
            $db->table('users')
                ->where('id', $user['id'])
                ->update([
                    'reset_token_hash' => null,
                    'reset_expires_at' => null,
                ]);

            log_message('error', 'Gagal mengirim link reset password: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Email belum dapat dikirim. Silakan periksa konfigurasi email.');
        }
    }

    // HALAMAN FORM RESET PASSWORD
    public function resetPassword()
    {
        $token = (string) $this->request->getGet('token');

        if ($token === '') {
            return redirect()->to(base_url('forgot-password'))
                ->with('error', 'Link reset password tidak valid.');
        }

        $db = \Config\Database::connect();

        $users = $db->table('users')
            ->where('status', 'aktif')
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->get()
            ->getResultArray();

        foreach ($users as $user) {
            if (
                !empty($user['reset_token_hash']) &&
                password_verify($token, $user['reset_token_hash'])
            ) {
                session()->set('reset_user_id', $user['id']);

                return view('auth/reset_password');
            }
        }

        return redirect()->to(base_url('forgot-password'))
            ->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
    }

    // PROSES SIMPAN PASSWORD BARU
    public function processResetPassword()
    {
        $userId = session()->get('reset_user_id');

        if (!$userId) {
            return redirect()->to(base_url('forgot-password'))
                ->with('error', 'Silakan minta link reset password kembali.');
        }

        $password = (string) $this->request->getPost('password_baru');
        $konfirmasi = (string) $this->request->getPost('konfirmasi');

        if ($password === '' || $konfirmasi === '') {
            return redirect()->back()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if (strlen($password) < 8) {
            return redirect()->back()
                ->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($password !== $konfirmasi) {
            return redirect()->back()
                ->with('error', 'Konfirmasi password tidak sama.');
        }

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('id', $userId)
            ->where('status', 'aktif')
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$user || empty($user['reset_token_hash'])) {
            session()->remove('reset_user_id');

            return redirect()->to(base_url('forgot-password'))
                ->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }

        $db->table('users')
            ->where('id', $userId)
            ->update([
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'reset_token_hash' => null,
                'reset_expires_at' => null,
            ]);

        session()->remove('reset_user_id');

        return redirect()->to(base_url('login'))
            ->with('success', 'Password berhasil diperbarui. Silakan login.');
    }

    // FUNGSI MEMBUAT DAN MENGIRIM OTP
    private function kirimOtp($email, $nama, $otp)
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = env('PARKIR_SMTP_HOST');
        $mail->SMTPAuth = true;
        $mail->Username = env('PARKIR_SMTP_USER');
        $mail->Password = env('PARKIR_SMTP_PASS');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) env('PARKIR_SMTP_PORT', 587);

        $mail->setFrom(
            env('PARKIR_SMTP_FROM'),
            env('PARKIR_SMTP_NAME', 'ParkirKu')
        );

        $mail->addAddress($email, $nama);
        $mail->isHTML(true);
        $mail->Subject = 'Kode Verifikasi Email ParkirKu';

        $namaAman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');

        $mail->Body = '
            <div style="font-family:Arial,sans-serif;padding:20px;">
                <h2 style="color:#0b1f3a;">Verifikasi Email ParkirKu</h2>
                <p>Halo ' . $namaAman . ',</p>
                <p>Gunakan kode OTP berikut untuk memverifikasi akun kamu:</p>
                <h1 style="letter-spacing:8px;color:#0b1f3a;">' . $otp . '</h1>
                <p>Kode berlaku selama 5 menit.</p>
                <p>Jika kamu tidak merasa mendaftar, abaikan email ini.</p>
            </div>
        ';

        $mail->AltBody = "Kode verifikasi ParkirKu: {$otp}. Kode berlaku selama 5 menit.";

        $mail->send();
    }

    // REGISTER DAN KIRIM OTP
    public function processRegister()
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        // Menerima kedua kemungkinan nama field konfirmasi.
        $konfirmasi = (string) (
            $this->request->getPost('konfirmasi')
            ?? $this->request->getPost('konfirmasi_password')
            ?? ''
        );

        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama dan email harus diisi dengan benar.');
        }

        if (strlen($password) < 8) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Password minimal 8 karakter.');
        }

        if ($password !== $konfirmasi) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Konfirmasi password tidak sama.');
        }

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($user && !empty($user['email_verified_at'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah terdaftar dan terverifikasi.');
        }

        $otp = (string) random_int(100000, 999999);
        $hashOtp = hash('sha256', $otp);
        $waktuKedaluwarsa = date('Y-m-d H:i:s', time() + 300);

        $dataUser = [
            'nama' => $nama,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'petugas',
            'status' => 'aktif',
            'email_verified_at' => null,
            'verification_token_hash' => $hashOtp,
            'verification_expires_at' => $waktuKedaluwarsa,
        ];

        $akunBaru = false;

        if ($user) {
            $userId = $user['id'];

            $db->table('users')
                ->where('id', $userId)
                ->update($dataUser);
        } else {
            $db->table('users')->insert($dataUser);
            $userId = $db->insertID();
            $akunBaru = true;
        }

        try {
            $this->kirimOtp($email, $nama, $otp);

            session()->set('pending_verification_email', $email);

            return redirect()->to(base_url('verify-email'))
                ->with('success', 'Kode OTP berhasil dikirim ke email kamu.');

        } catch (\Throwable $e) {
            if ($akunBaru) {
                $db->table('users')
                    ->where('id', $userId)
                    ->delete();
            }

            log_message('error', 'Gagal mengirim OTP: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Email OTP gagal dikirim. Periksa konfigurasi email.');
        }
    }

    // HALAMAN VERIFIKASI OTP
    public function verifyEmail()
    {
        if (!session()->get('pending_verification_email')) {
            return redirect()->to(base_url('register'))
                ->with('error', 'Silakan daftar atau minta OTP kembali.');
        }

        return view('auth/verify_email');
    }

    // KIRIM ULANG OTP
    public function resendOtp()
    {
        $email = session()->get('pending_verification_email');

        if (!$email) {
            return redirect()->to(base_url('register'))
                ->with('error', 'Silakan masukkan kembali data pendaftaran untuk meminta OTP.');
        }

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if (!$user) {
            session()->remove('pending_verification_email');

            return redirect()->to(base_url('register'))
                ->with('error', 'Akun tidak ditemukan. Silakan daftar kembali.');
        }

        if (!empty($user['email_verified_at'])) {
            session()->remove('pending_verification_email');

            return redirect()->to(base_url('login'))
                ->with('success', 'Email sudah terverifikasi. Silakan login.');
        }

        $otp = (string) random_int(100000, 999999);

        $db->table('users')
            ->where('id', $user['id'])
            ->update([
                'verification_token_hash' => hash('sha256', $otp),
                'verification_expires_at' => date('Y-m-d H:i:s', time() + 300),
            ]);

        try {
            $this->kirimOtp($email, $user['nama'], $otp);

            return redirect()->to(base_url('verify-email'))
                ->with('success', 'OTP baru berhasil dikirim. Periksa email kamu.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengirim ulang OTP: ' . $e->getMessage());

            return redirect()->to(base_url('verify-email'))
                ->with('error', 'OTP gagal dikirim. Periksa konfigurasi email.');
        }
    }

    // PROSES VERIFIKASI OTP
    public function processVerifyEmail()
    {
        $email = session()->get('pending_verification_email');
        $otp = trim((string) $this->request->getPost('otp'));

        if (!$email) {
            return redirect()->to(base_url('register'));
        }

        if (!preg_match('/^[0-9]{6}$/', $otp)) {
            return redirect()->back()
                ->with('error', 'Masukkan kode OTP 6 digit.');
        }

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->to(base_url('register'))
                ->with('error', 'Data akun tidak ditemukan.');
        }

        if (!empty($user['email_verified_at'])) {
            session()->remove('pending_verification_email');

            return redirect()->to(base_url('login'))
                ->with('success', 'Email sudah terverifikasi. Silakan login.');
        }

        if (
            empty($user['verification_expires_at']) ||
            strtotime($user['verification_expires_at']) < time()
        ) {
            return redirect()->back()
                ->with('error', 'Kode OTP sudah kedaluwarsa. Silakan minta OTP baru.');
        }

        if (
            empty($user['verification_token_hash']) ||
            !hash_equals(
                (string) $user['verification_token_hash'],
                hash('sha256', $otp)
            )
        ) {
            return redirect()->back()
                ->with('error', 'Kode OTP salah. Silakan coba lagi.');
        }

        $db->table('users')
            ->where('id', $user['id'])
            ->update([
                'email_verified_at' => date('Y-m-d H:i:s'),
                'verification_token_hash' => null,
                'verification_expires_at' => null,
            ]);

        session()->remove('pending_verification_email');

        return redirect()->to(base_url('login'))
            ->with('success', 'Email berhasil diverifikasi. Silakan login.');
    }

    // PROSES LOGIN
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

        if (empty($user['email_verified_at'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email belum diverifikasi. Silakan verifikasi terlebih dahulu.');
        }

        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
            'logged_in' => true,
        ]);

        // Arahkan pengguna sesuai role masing-masing.
if ($user['role'] === 'pelanggan') {
    return redirect()->to(base_url('pelanggan'));
}

return redirect()->to(
    base_url($user['role'] . '/dashboard')
);
    }

    // LOGOUT
public function logout()
{
    session()->destroy();

    return redirect()->to(base_url('login'))
        ->with('success', 'Kamu berhasil logout.');
}
}
