/* =====================================
   EMU AUTH JS (FIXED)
===================================== */

document.addEventListener("DOMContentLoaded", () => {

    /* ===============================
        Confirm Password Live Match
    =============================== */
    const password = document.querySelector("#password");
    const confirm = document.querySelector("#confirm_password");

    if (password && confirm) {
        const validatePasswordMatch = () => {
            if (confirm.value === "") {
                confirm.classList.remove("is-valid", "is-invalid");
                return;
            }

            if (password.value === confirm.value) {
                confirm.classList.add("is-valid");
                confirm.classList.remove("is-invalid");
            } else {
                confirm.classList.add("is-invalid");
                confirm.classList.remove("is-valid");
            }
        };

        confirm.addEventListener("keyup", validatePasswordMatch);
        confirm.addEventListener("input", validatePasswordMatch);
        password.addEventListener("keyup", () => {
            if (confirm.value !== "") validatePasswordMatch();
        });
    }

    /* ===============================
        OTP Auto Move
    =============================== */
    const otpInputs = document.querySelectorAll(".otp-input");
    otpInputs.forEach((input, index) => {
        input.addEventListener("input", () => {
            if (input.value.length === 1 && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }
        });

        input.addEventListener("keydown", (e) => {
            if (e.key === "Backspace" && input.value === "" && index > 0) {
                otpInputs[index - 1].focus();
            }
        });
    });

    /* ===============================
        Submit Loading
    =============================== */
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", (e) => {
            // Cek jika validasi HTML5 gagal
            if (!form.checkValidity()) {
                return;
            }

            const btn = form.querySelector("button[type='submit']");
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
            }
        });
    });

});

/* ===============================
    Global Toggle Password Function
=============================== */
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);

    // Jika inputId tidak dikirim, cari sibling terdekat (fallback)
    const targetInput = input || (btn ? btn.parentElement.querySelector('input') : null);
    if (!targetInput) return;

    const icon = btn.querySelector('i');

    if (targetInput.type === 'password') {
        targetInput.type = 'text';
        if (icon) {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    } else {
        targetInput.type = 'password';
        if (icon) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
}
document.addEventListener("DOMContentLoaded", () => {

    /* ===============================
        OTP Functionality (Move, Backspace, Paste)
    =============================== */
    const otpContainer = document.querySelector(".otp-container");

    if (otpContainer) {
        const otpInputs = otpContainer.querySelectorAll(".otp-input");
        const fullOtpInput = document.getElementById("fullOtpInput");
        const otpForm = document.getElementById("otpForm");

        // Helper untuk gabungkan seluruh angka ke hidden field
        const updateFullOtp = () => {
            let code = "";
            otpInputs.forEach(input => code += input.value);
            if (fullOtpInput) fullOtpInput.value = code;
        };

        otpInputs.forEach((input, index) => {

            // Auto focus input pertama saat halaman dimuat
            if (index === 0) input.focus();

            // Handle Input & Typing
            input.addEventListener("input", (e) => {
                const value = input.value;

                // Hanya terima angka
                if (!/^[0-9]$/.test(value)) {
                    input.value = "";
                    return;
                }

                // Pindah focus ke kanan jika digit diisi
                if (value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }

                updateFullOtp();
            });

            // Handle Backspace & Navigation
            input.addEventListener("keydown", (e) => {
                if (e.key === "Backspace") {
                    if (input.value === "" && index > 0) {
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].value = "";
                    } else {
                        input.value = "";
                    }
                    updateFullOtp();
                } else if (e.key === "ArrowLeft" && index > 0) {
                    otpInputs[index - 1].focus();
                } else if (e.key === "ArrowRight" && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });

            // Handle Auto-Paste (e.g. paste "123456")
            input.addEventListener("paste", (e) => {
                e.preventDefault();
                const pastedData = (e.clipboardData || window.clipboardData).getData("text").trim();

                if (/^\d{6}$/.test(pastedData)) {
                    const digits = pastedData.split("");
                    otpInputs.forEach((inp, i) => {
                        inp.value = digits[i] || "";
                    });
                    otpInputs[otpInputs.length - 1].focus();
                    updateFullOtp();
                }
            });
        });

        // Pastikan OTP terisi lengkap saat submit
        if (otpForm) {
            otpForm.addEventListener("submit", (e) => {
                updateFullOtp();
                if (fullOtpInput.value.length < 6) {
                    e.preventDefault();
                    alert("Harap masukkan 6 digit kode OTP secara lengkap.");
                }
            });
        }
    }

    /* ===============================
        Resend OTP Countdown Timer
    =============================== */
    const countdownEl = document.getElementById("countdown");
    const btnResend = document.getElementById("btnResend");
    const timerContainer = document.getElementById("timerContainer");

    if (countdownEl && btnResend) {
        let timeLeft = 60;

        const timer = setInterval(() => {
            timeLeft--;
            countdownEl.textContent = timeLeft;

            if (timeLeft <= 0) {
                clearInterval(timer);
                btnResend.disabled = false;
                if (timerContainer) timerContainer.style.display = "none";
            }
        }, 1000);
    }
}); // Toggle Show/Hide Password Input
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// Validation Password Match on Registration
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const btnSubmit = document.getElementById('btnSubmit');
    const feedback = document.getElementById('passwordFeedback');

    // Pastikan elemen ada sebelum menjalankan listener
    if (password && confirmPassword && btnSubmit && feedback) {
        function checkPasswordMatch() {
            const passVal = password.value;
            const confirmVal = confirmPassword.value;

            // Jika konfirmasi password kosong, sembunyikan pesan & nonaktifkan tombol
            if (confirmVal === '') {
                feedback.classList.add('d-none');
                btnSubmit.disabled = true;
                return;
            }

            feedback.classList.remove('d-none');

            // Cek apakah kecocokan password dan panjang minimum 8 karakter
            if (passVal === confirmVal && passVal.length >= 8) {
                feedback.textContent = '✓ Kata sandi cocok';
                feedback.className = 'form-text mt-1 text-success small';
                btnSubmit.disabled = false;
            } else if (passVal !== confirmVal) {
                feedback.textContent = '✕ Kata sandi tidak sama';
                feedback.className = 'form-text mt-1 text-danger small';
                btnSubmit.disabled = true;
            } else {
                feedback.textContent = '✕ Minimum 8 karakter';
                feedback.className = 'form-text mt-1 text-danger small';
                btnSubmit.disabled = true;
            }
        }

        password.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
    }
});