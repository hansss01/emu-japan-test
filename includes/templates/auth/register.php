<div class="container-fluid p-0 auth-wrapper">
    <div class="row g-0 min-vh-100">

        <!-- BRANDING SECTION (KIRI) -->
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

        <!-- FORM SECTION (KANAN) -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center auth-form-section py-5">
            <div class="auth-card">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark mb-1">Daftar Akun Baru</h3>
                    <p class="text-muted small">Lengkapi formulir di bawah ini untuk memulai.</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($_SESSION['error']); ?>
                        <?php unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="register" method="POST" id="registerForm">
                    
                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-person icon-left"></i>
                            <input type="text" id="name" name="name" class="form-control auth-input" placeholder="Nama lengkap Anda" required>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-at icon-left"></i>
                            <input type="text" id="username" name="username" class="form-control auth-input" placeholder="Pilih username" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-envelope icon-left"></i>
                            <input type="email" id="email" name="email" class="form-control auth-input" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <!-- Row Usia & Level -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="age" class="form-label">Usia</label>
                            <div class="input-icon-wrapper">
                                <i class="bi bi-calendar-event icon-left"></i>
                                <input type="number" id="age" name="age" class="form-control auth-input" min="1" max="120" placeholder="Thn">
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="level_id" class="form-label">Tingkat Bahasa</label>
                            <div class="input-icon-wrapper">
                                <i class="bi bi-bar-chart-steps icon-left"></i>
                                <select id="level_id" name="level_id" class="form-control auth-input" required>
                                    <option value="" disabled selected>Pilih</option>
                                    <?php if (!empty($levels)): ?>
                                        <?php foreach ($levels as $level): ?>
                                            <option value="<?= htmlspecialchars($level['id']); ?>">
                                                <?= htmlspecialchars($level['name'] ?? 'Level ' . $level['id']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="1">N5 (Pemula)</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Kata Sandi -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock icon-left"></i>
                            <input type="password" id="password" name="password" class="form-control auth-input" placeholder="Min. 8 karakter" required minlength="8">
                            <button type="button" class="btn-password" onclick="togglePassword('password', this)" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi Kata Sandi -->
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-shield-lock icon-left"></i>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control auth-input" placeholder="Ulangi kata sandi" required minlength="8">
                            <button type="button" class="btn-password" onclick="togglePassword('confirm_password', this)" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <!-- Pesan Peringatan Kecocokan Password -->
                        <div id="passwordFeedback" class="form-text mt-1 d-none"></div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-emu-primary w-100" id="btnSubmit" disabled>
                        <i class="bi bi-person-plus-fill me-2"></i> Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 pt-2">
                    <p class="text-muted small mb-0">Sudah punya akun? 
                        <a href="login" class="auth-link">Masuk di sini</a>
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Sertakan File JS Anda -->
<script src="js/auth.js"></script>