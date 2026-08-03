document.addEventListener("DOMContentLoaded", () => {

    /*
    =====================================================
    ELEMENT
    =====================================================
    */

    const pages = document.querySelectorAll(".question-page");

    const navButtons = document.querySelectorAll(".question-nav");

    const progressBar = document.getElementById("quizProgress");

    const questionCounter = document.getElementById("questionCounter");

    const btnPrev = document.getElementById("btnPrev");

    const btnNext = document.getElementById("btnNext");

    const btnSubmit = document.getElementById("btnSubmitQuiz");

    const timer = document.getElementById("quizTimer");

    let current = 1;

    /*
    =====================================================
    SHOW QUESTION
    =====================================================
    */

    function showQuestion(number) {

        pages.forEach(page => {

            page.style.display = "none";

        });

        document.querySelector(
            `.question-page[data-question="${number}"]`
        ).style.display = "block";

        navButtons.forEach(btn => {

            btn.classList.remove("active");

        });

        document.querySelector(
            `.question-nav[data-target="${number}"]`
        ).classList.add("active");

        current = number;

        questionCounter.innerHTML =
            `${current} / ${TOTAL_QUESTION}`;

        progressBar.style.width =
            `${(current / TOTAL_QUESTION) * 100}%`;

        btnPrev.disabled =
            current === 1;

        if (current === TOTAL_QUESTION) {

            btnNext.style.display = "none";

            btnSubmit.style.display = "block";

        } else {

            btnNext.style.display = "inline-block";

            btnSubmit.style.display = "none";

        }

    }

    /*
    =====================================================
    NEXT
    =====================================================
    */

    btnNext.addEventListener("click", () => {

        if (current < TOTAL_QUESTION) {

            showQuestion(current + 1);

        }

    });

    /*
    =====================================================
    PREVIOUS
    =====================================================
    */

    btnPrev.addEventListener("click", () => {

        if (current > 1) {

            showQuestion(current - 1);

        }

    });

    /*
    =====================================================
    CLICK NUMBER
    =====================================================
    */

    navButtons.forEach(btn => {

        btn.addEventListener("click", () => {

            showQuestion(
                parseInt(btn.dataset.target)
            );

        });

    });

    /*
    =====================================================
    ANSWER COLOR
    =====================================================
    */

    document.querySelectorAll(".quiz-option input").forEach(input => {

        input.addEventListener("change", () => {

            const question =
                input.closest(".question-page")
                .dataset.question;

            const nav =
                document.querySelector(
                    `.question-nav[data-target="${question}"]`
                );

            nav.classList.add("answered");

        });

    });

    /*
    =====================================================
    TIMER
    =====================================================
    */

    let remain = QUIZ_TIME * 60;

    function updateTimer() {

        const minute =
            Math.floor(remain / 60);

        const second =
            remain % 60;

        timer.innerHTML =
            `${String(minute).padStart(2, "0")}:${String(second).padStart(2, "0")}`;

        if (remain <= 0) {

            clearInterval(interval);

            alert("Waktu habis.");

            document.getElementById("quizForm").submit();

        }

        remain--;

    }

    updateTimer();

    const interval =
        setInterval(updateTimer, 1000);

    /*
    =====================================================
    SUBMIT
    =====================================================
    */

    btnSubmit.addEventListener("click", () => {

        if (!confirm(
                "Selesaikan quiz sekarang?"
            )) return;

        document.getElementById("quizForm").submit();

    });

    /*
    =====================================================
    INIT
    =====================================================
    */

    btnSubmit.style.display = "none";

    showQuestion(1);

});