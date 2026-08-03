<?php
require_once base_path('app/Controllers/AuthController.php');

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->processLogin();
    exit;
}

$pageTitle = "Login - Emu Japan";
$pageTemplate = 'login';
ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-danger">Emu Japan</h3>
                    <p class="text-muted">Masuk untuk melanjutkan belajar bahasa Jepang</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger py-2"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success py-2"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <form action="<?= url('login') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email / Username</label>
                        <input type="text" name="identity" class="form-control rounded-pill px-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold">Masuk</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Belum punya akun? <a href="<?= url('register') ?>" class="text-danger text-decoration-none fw-bold">Daftar di sini</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include template('base.php'); // Atau template('auth.php') jika khusus layout auth