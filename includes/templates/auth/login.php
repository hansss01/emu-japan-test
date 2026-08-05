<div class="auth-wrapper min-vh-100 d-flex flex-wrap">

    <!-- Kolom Kiri: Branding (Desktop Only) -->
    <div class="col-12 col-lg-6 auth-brand d-none d-lg-flex flex-column justify-content-center align-items-center text-center p-5">
        <div class="brand-decor">日本語</div>

        <div class="brand-content position-relative z-1">
            <img src="assets/images/logo/logo.png" class="brand-logo mb-4 bg-white p-3 rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: contain;" alt="EMU Logo" onerror="this.src='https://placehold.co/120x120/9d0b03/white?text=EMU'">
            
            <h1 class="text-white fw-bold mb-3">EMU Japan</h1>
            <p class="text-white-50 fs-5 mb-0" style="max-width: 400px;">
                Belajar Bahasa Jepang lebih mudah, <br>
                lebih terstruktur, lebih menyenangkan.
            </p>
        </div>
    </div>

    <!-- Kolom Kanan: Form Login -->
<!-- Kolom Kanan: Form Login -->
<div class="col-12 col-lg-6 auth-form-section d-flex justify-content-center align-items-center p-4">
        <div class="auth-card w-100 bg-white p-4 p-md-5">
            
            <div class="mb-4 pb-2">
                <h2 class="fw-bold text-dark mb-2">Selamat Datang</h2>
                <p class="text-muted">Masuk untuk mulai belajar bahasa Jepang.</p>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    <?= e($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <?= e($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- Form Login -->
            <form method="POST" action="<?= url('login') ?>" id="loginForm">

                <!-- Email -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Email</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-envelope icon-left"></i>
                        <input type="email" name="email" class="form-control auth-input" placeholder="contoh@email.com" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Password</label>
                    <div class="input-icon-wrapper">
                        <i class="bi bi-lock icon-left"></i>
                        <input type="password" name="password" id="loginPassword" class="form-control auth-input pe-5" placeholder="Masukkan password" required>
                        <button type="button" class="btn-password" onclick="togglePassword('loginPassword', this)" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Lupa Password -->
                <div class="d-flex justify-content-end align-items-center mb-4 pb-2">
                    <a href="<?= url('forgot-password') ?>" class="text-decoration-none auth-link fw-medium">Lupa Password?</a>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn btn-emu-primary w-100 mb-4">
                    Login
                </button>
            </form>

            <div class="auth-divider">
                <span>atau</span>
            </div>

            <a href="<?= url('login/google') ?>" class="btn btn-google w-100 mb-4 text-decoration-none">
                <img src="<?= asset('images/logo/google.svg') ?>" width="20" class="me-2" alt="Google">
                Lanjutkan dengan Google
            </a>

            <div class="text-center mt-2">
                <span class="text-muted">Belum punya akun?</span>
                <a href="<?= url('register') ?>" class="fw-bold text-decoration-none auth-link ms-1">
                    Daftar sekarang &rarr;
                </a>
            </div>

        </div>
    </div>

<!-- JavaScript Toggle Password -->
<script>
function togglePassword() {
    const passwordInput = document.getElementById('passwordInput');
    const passwordIcon = document.getElementById('passwordIcon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('bi-eye');
        passwordIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('bi-eye-slash');
        passwordIcon.classList.add('bi-eye');
    }
}
</script>