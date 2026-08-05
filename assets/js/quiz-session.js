/*
=========================================================
EMU JAPAN
Quiz Session CBT
=========================================================
*/

document.addEventListener("DOMContentLoaded", () => {

    const cards = document.querySelectorAll(".question-card");
    const navButtons = document.querySelectorAll(".question-number");
    const radios = document.querySelectorAll(".answer-radio");

    const btnPrev = document.getElementById("btn-prev");
    const btnNext = document.getElementById("btn-next");
    const btnSubmit = document.getElementById("btn-submit");

    const timerDisplay = document.getElementById("timer-display");
    const quizForm = document.getElementById("quizForm");

    const totalQuestions = QUIZ_DATA.totalQuestions;
    const slug = QUIZ_DATA.slug; // Pastikan didefinisikan di view (misal: window.QUIZ_DATA = { totalQuestions: X, slug: '...', attemptId: '...' })
    const attemptId = QUIZ_DATA.attemptId;

    let current = 0;
    let isQuizSubmitted = false; // Flag untuk mencegah beacon terkirim saat user submit normal

    /*
    ========================================================
    BEACON & EXPIRE HANDLER (Tahap 4)
    ========================================================
    */
    function sendExpireBeacon() {
        if (isQuizSubmitted) return; // Jangan kirim beacon jika kuis sukses disubmit
        if (!navigator.sendBeacon) return;

        const expireUrl = `/quiz/${slug}/expire`;
        const formData = new FormData();
        formData.append('attempt_id', attemptId);
        formData.append('is_beacon', '1');

        navigator.sendBeacon(expireUrl, formData);
    }

    // 1. Event beforeunload (saat user refresh, tutup tab, atau navigasi keluar)
    window.addEventListener("beforeunload", () => {
        sendExpireBeacon();
    });

    // 2. Event visibilitychange (opsional: tangkap saat tab disembunyikan dalam waktu lama)
    document.addEventListener("visibilitychange", () => {
        if (document.visibilityState === 'hidden') {
            sendExpireBeacon();
        }
    });

    /*
    =========================================================
    TIMER
    =========================================================
    */

    let seconds = 0;

    const timerInterval = setInterval(() => {

        seconds++;

        const m = String(Math.floor(seconds / 60)).padStart(2, "0");
        const s = String(seconds % 60).padStart(2, "0");

        timerDisplay.textContent = `${m}:${s}`;

        // Contoh batas waktu maksimal (misal 20 menit = 1200 detik)
        if (seconds >= 1200) {
            clearInterval(timerInterval);
            alert("Waktu kuis telah habis!");
            sendExpireBeacon();
            window.location.href = `/quiz/${slug}`;
        }

    }, 1000);

    /*
    =========================================================
    SHOW QUESTION
    =========================================================
    */

    function showQuestion(index) {

        cards.forEach(card => {

            card.style.display = "none";

        });

        cards[index].style.display = "block";

        navButtons.forEach(btn => {

            btn.classList.remove("active");

        });

        navButtons[index].classList.add("active");

        current = index;

        updateButtons();

    }

    /*
    =========================================================
    UPDATE BUTTON
    =========================================================
    */

    function updateButtons() {

        if (btnPrev) {

            btnPrev.disabled = current === 0;

        }

        if (btnNext) {

            if (current === totalQuestions - 1) {

                btnNext.style.display = "none";

            } else {

                btnNext.style.display = "inline-block";

            }

        }

    }

    /*
    =========================================================
    NEXT
    =========================================================
    */

    if (btnNext) {

        btnNext.addEventListener("click", () => {

            if (current < totalQuestions - 1) {

                showQuestion(current + 1);

            }

        });

    }

    /*
    =========================================================
    PREVIOUS
    =========================================================
    */

    if (btnPrev) {

        btnPrev.addEventListener("click", () => {

            if (current > 0) {

                showQuestion(current - 1);

            }

        });

    }

    /*
    =========================================================
    SIDEBAR CLICK
    =========================================================
    */

    navButtons.forEach((button, index) => {

        button.addEventListener("click", () => {

            showQuestion(index);

        });

    });

    /*
    =========================================================
    PROGRESS
    =========================================================
    */

    function updateProgress() {

        cards.forEach((card, index) => {

            const checked = card.querySelector("input:checked");

            navButtons[index].classList.remove(
                "completed",
                "unanswered"
            );

            if (checked) {

                navButtons[index].classList.add("completed");

            } else {

                navButtons[index].classList.add("unanswered");

            }

        });

        navButtons[current].classList.add("active");

    }

    /*
    =========================================================
    RADIO CHANGE & AUTO NEXT
    =========================================================
    */

    radios.forEach(radio => {

        radio.addEventListener("change", () => {

            updateProgress();

            /*
            ===========================================
            AUTO NEXT
            ===========================================
            */

            if (current < totalQuestions - 1) {

                setTimeout(() => {

                    showQuestion(current + 1);

                }, 250);

            }

        });

    });

    /*
    =========================================================
    SUBMIT & CUSTOM MODAL HANDLER
    =========================================================
    */

    // Helper function untuk memunculkan modal kustom yang rapi
    function showCustomConfirm(title, message, callbackOk, callbackCancel, okText = "Ya, Lanjutkan", cancelText = "Batal", isDanger = true) {
        const modalEl = document.getElementById('quizConfirmModal');
        const titleEl = document.getElementById('modalConfirmTitle');
        const msgEl = document.getElementById('modalConfirmMessage');
        const btnOk = document.getElementById('modalBtnOk');
        const btnCancel = document.getElementById('modalBtnCancel');

        titleEl.textContent = title;
        msgEl.innerHTML = message.replace(/\n/g, '<br>');
        btnOk.textContent = okText;
        btnCancel.textContent = cancelText;

        // Styling tombol utama berdasarkan tipe
        if (isDanger) {
            btnOk.className = "btn btn-danger px-4 rounded-pill";
        } else {
            btnOk.className = "btn btn-success px-4 rounded-pill";
        }

        const bootstrapModal = new bootstrap.Modal(modalEl);

        // Hapus event listener lama agar tidak menumpuk
        const newBtnOk = btnOk.cloneNode(true);
        const newBtnCancel = btnCancel.cloneNode(true);
        btnOk.parentNode.replaceChild(newBtnOk, btnOk);
        btnCancel.parentNode.replaceChild(newBtnCancel, btnCancel);

        newBtnOk.addEventListener('click', () => {
            bootstrapModal.hide();
            if (callbackOk) callbackOk();
        });

        newBtnCancel.addEventListener('click', () => {
            bootstrapModal.hide();
            if (callbackCancel) callbackCancel();
        });

        bootstrapModal.show();
    }

    if (btnSubmit) {
        btnSubmit.addEventListener("click", function(e) {
            e.preventDefault();

            let unanswered = [];
            cards.forEach((card, index) => {
                const checked = card.querySelector("input:checked");
                if (!checked) {
                    unanswered.push(index);
                }
            });

            // Jika masih ada soal yang belum dijawab
            if (unanswered.length > 0) {
                const msg = `Masih ada ${unanswered.length} soal yang belum dijawab.\n\nKlik "Ke Soal Kosong" untuk memeriksa, atau abaikan jika ingin tetap mengumpulkan.`;

                showCustomConfirm(
                    "Peringatan Soal Belum Lengkap",
                    msg,
                    () => { showQuestion(unanswered[0]); }, // Callback OK
                    () => {}, // Callback Cancel
                    "Ke Soal Kosong",
                    "Tetap Di Sini",
                    false // Tombol warna hijau/netral
                );
                return;
            }

            // Konfirmasi akhir sebelum submit
            showCustomConfirm(
                "Konfirmasi Penyelesaian Kuis",
                "Apakah kamu yakin ingin menyelesaikan kuis ini sekarang? Pastikan semua jawaban sudah benar.",
                () => {
                    // Aksi saat user menekan Ya
                    isQuizSubmitted = true;
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim...';

                    if (quizForm) {
                        quizForm.submit();
                    }
                },
                () => {}, // Callback Cancel
                "Ya, Selesaikan",
                "Batal",
                true // Tombol warna merah tegas
            );
        });
    }

    /*
    =========================================================
    INIT
    =========================================================
    */

    updateProgress();

    showQuestion(0);

});