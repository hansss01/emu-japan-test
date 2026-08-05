document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll ketika nomor navigasi sidebar diklik
    document.querySelectorAll('.result-nav-btn').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
/*
=========================================================
EMU JAPAN
Quiz Result & Review CBT
=========================================================
*/

document.addEventListener("DOMContentLoaded", () => {

    const cards = document.querySelectorAll(".question-card");
    const navButtons = document.querySelectorAll(".question-number");

    const btnPrev = document.getElementById("btn-prev");
    const btnNext = document.getElementById("btn-next");

    const totalQuestions = typeof QUIZ_DATA !== 'undefined' ? QUIZ_DATA.totalQuestions : cards.length;

    let current = 0;

    /*
    =========================================================
    SHOW QUESTION
    =========================================================
    */

    function showQuestion(index) {

        cards.forEach(card => {
            card.style.display = "none";
        });

        if (cards[index]) {
            cards[index].style.display = "block";
        }

        navButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        if (navButtons[index]) {
            navButtons[index].classList.add("active");
        }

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
    INIT
    =========================================================
    */

    if (cards.length > 0) {
        showQuestion(0);
    }

});