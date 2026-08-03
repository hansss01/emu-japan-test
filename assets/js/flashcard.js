document.addEventListener("DOMContentLoaded", function() {
    const flashcard = document.getElementById("flashcard");
    if (!flashcard) return;

    // 1. Flip Kartu lewat Klik (Mencegah elemen tombol/form ikut membalikkan kartu)
    flashcard.addEventListener("click", function(e) {
        if (e.target.closest("button") || e.target.closest("a") || e.target.closest("input") || e.target.closest("form")) {
            return;
        }
        flashcard.classList.toggle("flipped");
    });

    // 2. Shortcut Keyboard (Spasi = Flip, Panah Kiri = Prev, Panah Kanan = Next)
    document.addEventListener("keydown", function(e) {
        if (['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON'].includes(document.activeElement.tagName)) {
            return;
        }

        if (e.code === "Space") {
            e.preventDefault();
            flashcard.classList.toggle("flipped");
        } else if (e.code === "ArrowLeft") {
            const btnPrev = document.getElementById("btn-prev-card");
            if (btnPrev && !btnPrev.classList.contains("disabled")) {
                btnPrev.click();
            }
        } else if (e.code === "ArrowRight") {
            const btnNext = document.getElementById("btn-next-card");
            if (btnNext && !btnNext.classList.contains("disabled")) {
                btnNext.click();
            }
        }
    });
});