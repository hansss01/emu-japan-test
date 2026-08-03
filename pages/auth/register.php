<?php
require_once base_path('app/Controllers/AuthController.php');

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->processRegister();
    exit;
}

$pageTitle = "Register - Emu Japan";
$pageTemplate = 'register';
ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-danger">Buat Akun Baru</h3>
                    <p class="text-muted">Mulai perjalanan belajarmu bersama Emu Japan</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger py-2"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <form action="<?= url('register') ?>" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control rounded-pill px-3" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control rounded-pill px-3" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Umur (Opsional)</label>
                            <input type="number" name="age" class="form-control rounded-pill px-3">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Level Awal JLPT</label>
                            <select name="jlpt_level" class="form-select rounded-pill px-3">
                                <option value="N5">N5 (Pemula)</option>
                                <option value="N4">N4</option>
                                <option value="N3">N3</option>
                                <option value="N2">N2</option>
                                <option value="N1">N1 (Mahir)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold">Daftar Sekarang</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Sudah punya akun? <a href="<?= url('login') ?>" class="text-danger text-decoration-none fw-bold">Masuk di sini</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include template('base.php');