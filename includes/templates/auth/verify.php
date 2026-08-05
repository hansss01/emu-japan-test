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

    <!-- Kolom Kanan: Form Verifikasi OTP -->
    <div class="col-12 col-lg-6 auth-form-section d-flex justify-content-center align-items-center p-4">
        
        <div class="auth-card w-100 bg-white p-4 p-md-5">
            
            <!-- Header Teks -->
            <div class="mb-4 pb-2 text-center">
                <h2 class="fw-bold text-dark mb-2">Verifikasi Email</h2>
                <p class="text-muted small mb-2">Kami telah mengirimkan 6 digit kode OTP ke email:</p>
                <span class="badge bg-light text-dark fs-6 px-3 py-2 rounded-pill fw-semibold border">
                    <?= htmlspecialchars($_SESSION['unverified_email'] ?? 'email@contoh.com'); ?>
                </span>
            </div>

            <!-- Alert Error -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Alert Success -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- Form Verify OTP -->
            <form action="<?= url('verify') ?>" method="POST" id="otpForm">
                
                <!-- Hidden Field untuk Menyimpan Kode Lengkap -->
                <input type="hidden" name="otp" id="fullOtpInput">

                <!-- Box Input OTP 6 Digit -->
                <div class="otp-container d-flex justify-content-between gap-2 my-4">
                    <input type="text" maxlength="1" pattern="[0-9]*" inputmode="numeric" class="form-control auth-input otp-input text-center fw-bold fs-4" autocomplete="off" required>
                    <input type="text" maxlength="1" pattern="[0-9]*" inputmode="numeric" class="form-control auth-input otp-input text-center fw-bold fs-4" autocomplete="off" required>
                    <input type="text" maxlength="1" pattern="[0-9]*" inputmode="numeric" class="form-control auth-input otp-input text-center fw-bold fs-4" autocomplete="off" required>
                    <input type="text" maxlength="1" pattern="[0-9]*" inputmode="numeric" class="form-control auth-input otp-input text-center fw-bold fs-4" autocomplete="off" required>
                    <input type="text" maxlength="1" pattern="[0-9]*" inputmode="numeric" class="form-control auth-input otp-input text-center fw-bold fs-4" autocomplete="off" required>
                    <input type="text" maxlength="1" pattern="[0-9]*" inputmode="numeric" class="form-control auth-input otp-input text-center fw-bold fs-4" autocomplete="off" required>
                </div>

                <!-- Tombol Verifikasi -->
                <button type="submit" class="btn btn-emu-primary w-100 mb-4">
                    <i class="bi bi-shield-check me-2"></i> Verifikasi Kode
                </button>
            </form>

            <!-- Kirim Ulang & Navigasi -->
            <div class="text-center pt-2 border-top">
                <p class="text-muted small mb-2">Tidak menerima kode?</p>
                
                <form action="<?= url('resend-otp') ?>" method="POST" class="d-inline" id="resendForm">
                    <button type="submit" id="btnResend" class="btn btn-link text-decoration-none p-0 auth-link fw-bold" disabled>
                        Kirim Ulang OTP <span id="timerContainer">(<span id="countdown">60</span>s)</span>
                    </button>
                </form>

                <div class="mt-3">
                    <a href="<?= url('login') ?>" class="text-muted small text-decoration-none">
                        &larr; Kembali ke Login
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>