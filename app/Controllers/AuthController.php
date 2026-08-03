<?php
require_once base_path('app/Models/AuthModel.php');

class AuthController {
    
    public function showLogin() {
        include base_path('pages/auth/login.php');
    }

    public function processLogin() {
        $identity = trim($_POST['identity'] ?? ''); // Bisa email atau username
        $password = $_POST['password'] ?? '';

        $authModel = new AuthModel();
        $user = $authModel->login($identity, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['jlpt_level'] = $user['jlpt_level'];
            redirect('quiz');
        } else {
            $_SESSION['error'] = "Email/Username atau password salah!";
            redirect('login');
        }
    }

    public function showRegister() {
        include base_path('pages/auth/register.php');
    }

    public function processRegister() {
        $data = [
            'username'   => trim($_POST['username'] ?? ''),
            'name'       => trim($_POST['name'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'password'   => $_POST['password'] ?? '',
            'age'        => !empty($_POST['age']) ? (int)$_POST['age'] : null,
            'jlpt_level' => $_POST['jlpt_level'] ?? 'N5'
        ];

        $authModel = new AuthModel();

        // Validasi duplikasi email atau username
        if ($authModel->findByEmail($data['email'])) {
            $_SESSION['error'] = "Email sudah terdaftar!";
            redirect('register');
            return;
        }

        if ($authModel->findByUsername($data['username'])) {
            $_SESSION['error'] = "Username sudah digunakan!";
            redirect('register');
            return;
        }

        $token = $authModel->register($data);
        if ($token) {
            // Nanti di sini kita bisa arahkan proses pengiriman link verifikasi email gratis
            $_SESSION['success'] = "Registrasi berhasil! Silakan masuk.";
            redirect('login');
        } else {
            $_SESSION['error'] = "Terjadi kesalahan saat mendaftar, silakan coba lagi.";
            redirect('register');
        }
    }

    public function logout() {
        session_destroy();
        redirect('login');
    }
}