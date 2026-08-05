<?php

class AuthController extends Controller
{
    private AuthModel $authModel;

    public function __construct()
    {
        $this->authModel = model('AuthModel');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function loginPage()
    {
        if (isset($_SESSION['user_id'])) {
            Router::redirect('dashboard');
        }

        $this->render('auth/login', [
            'pageTitle'    => 'Masuk - EMU',
            'pageTemplate' => 'auth'
        ], 'auth');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('login');
        }

        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || $password === '') {
            $_SESSION['error'] = 'Email dan Password wajib diisi dengan benar.';
            Router::redirect('login');
        }

        $result = $this->authModel->login($email, $password);

        if ($result === false) {
            $_SESSION['error'] = 'Email atau Password salah.';
            Router::redirect('login');
        }

        if ($result === 'unverified') {
            $_SESSION['verify_email'] = $email;
            $_SESSION['error']        = 'Silakan verifikasi email terlebih dahulu.';
            Router::redirect('verify-email');
        }

        if ($result === 'blocked') {
            $_SESSION['error'] = 'Akun Anda sedang diblokir.';
            Router::redirect('login');
        }

        // Set Session User saat Login Berhasil
        $_SESSION['user_id']  = $result['id'];
        $_SESSION['username'] = $result['username'];
        $_SESSION['name']     = $result['name'];
        $_SESSION['role']     = $result['role'];
        $_SESSION['avatar']   = $result['avatar'];
        $_SESSION['level_id'] = $result['level_id'];

        Router::redirect('dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    public function registerPage()
    {
        if (isset($_SESSION['user_id'])) {
            Router::redirect('dashboard');
        }

        $levels = model('LevelModel')->getAll();

        $this->render('auth/register', [
            'pageTitle'    => 'Daftar - EMU',
            'pageTemplate' => 'auth',
            'levels'       => $levels
        ], 'auth');
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('register');
        }

        $name     = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $age      = !empty($_POST['age']) ? (int)$_POST['age'] : null;
        $levelId  = !empty($_POST['level_id']) ? (int)$_POST['level_id'] : 1;

        // Validasi Kelengkapan Data
        if (!$name || !$username || !$email || $password === '' || $confirm === '') {
            $_SESSION['error'] = 'Semua kolom wajib diisi dengan format yang benar.';
            Router::redirect('register');
        }

        // Validasi Kesesuaian Password
        if ($password !== $confirm) {
            $_SESSION['error'] = 'Konfirmasi password tidak cocok.';
            Router::redirect('register');
        }

        // Validasi Panjang Password Minimal
        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password minimal harus 8 karakter.';
            Router::redirect('register');
        }

        $data = [
            'name'     => $name,
            'username' => $username,
            'email'    => $email,
            'password' => $password, // Password akan di-hash di dalam AuthModel
            'age'      => $age,
            'level_id' => $levelId
        ];

        $result = $this->authModel->register($data);

        if (!$result['status']) {
            switch ($result['message']) {
                case 'EMAIL_EXISTS':
                    $_SESSION['error'] = 'Email sudah digunakan.';
                    break;
                case 'USERNAME_EXISTS':
                    $_SESSION['error'] = 'Username sudah digunakan.';
                    break;
                default:
                    $_SESSION['error'] = 'Gagal mendaftar. Silakan coba lagi.';
            }

            Router::redirect('register');
        }

        /*
         * TODO: Pengiriman Mailer
         * Mail::sendVerificationCode($data['email'], $result['otp']);
         */

        $_SESSION['verify_email'] = $data['email'];
        $_SESSION['success']      = 'Pendaftaran berhasil. Silakan cek email Anda untuk kode verifikasi.';

        Router::redirect('verify-email');
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY EMAIL (OTP)
    |--------------------------------------------------------------------------
    */

    public function verifyPage()
    {
        // Pastikan ada email yang sedang diproses untuk verifikasi
        if (empty($_SESSION['verify_email'])) {
            Router::redirect('login');
        }

        $email = $_SESSION['verify_email'];

        $this->render('auth/verify', [
            'pageTitle'    => 'Verifikasi Email - EMU',
            'pageTemplate' => 'auth',
            'email'        => $email
        ], 'auth');
    }

    public function verify()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('verify-email');
        }

        $email = $_SESSION['verify_email'] ?? '';
        $otp   = trim($_POST['otp'] ?? '');

        if ($email === '' || $otp === '') {
            $_SESSION['error'] = 'Kode OTP wajib diisi.';
            Router::redirect('verify-email');
        }

        if (!$this->authModel->verifyEmail($email, $otp)) {
            $_SESSION['error'] = 'Kode OTP salah atau sudah kadaluarsa.';
            Router::redirect('verify-email');
        }

        unset($_SESSION['verify_email']);
        $_SESSION['success'] = 'Akun Anda berhasil diverifikasi. Silakan login.';

        Router::redirect('login');
    }

    public function resendOTP()
    {
        $email = $_SESSION['verify_email'] ?? '';

        if ($email === '') {
            Router::redirect('login');
        }

        $otp = $this->authModel->updateVerificationCode($email);

        if (!$otp) {
            $_SESSION['error'] = 'Gagal membuat kode OTP baru. Silakan coba lagi.';
            Router::redirect('verify-email');
        }

        /*
         * TODO: Pengiriman Mailer Kirim Ulang
         * Mail::sendVerificationCode($email, $otp);
         */

        $_SESSION['success'] = 'Kode OTP baru berhasil dikirim ke email Anda.';

        Router::redirect('verify-email');
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE LOGIN
    |--------------------------------------------------------------------------
    */

    public function google()
    {
        // TODO: Redirect ke Google OAuth Service
    }

    public function googleCallback()
    {
        // TODO: Handle Callback dari Google OAuth
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_id'])) {
            $this->authModel->clearRememberToken($_SESSION['user_id']);
        }

        session_unset();
        session_destroy();

        Router::redirect('login');
    }
}