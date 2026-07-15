<!-- ==========================================================
     OFFCANVAS NAVIGATION
========================================================== -->

<div class="offcanvas offcanvas-start"
    tabindex="-1"
    id="mainMenu"
    aria-labelledby="mainMenuLabel">

    <div class="offcanvas-header">

        <div class="d-flex align-items-center">

            <img src="<?= BASE_URL; ?>assets/images/logo/logo.png"
                class="logo-img"
                alt="EMU Japan">

            <div class="ms-2">

                <h5 class="logo-title mb-0">

                    EMU Japan

                </h5>

                <small class="logo-subtitle">

                    Learn With EMU

                </small>

            </div>

        </div>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas">
        </button>

    </div>

    <div class="offcanvas-body">

<ul class="navbar-menu">

    <li>
        <a href="<?= url() ?>">
            <i class="bi bi-house"></i>
            <span>Home</span>
        </a>
    </li>

    <li>
        <a href="<?= url('materials') ?>">
            <i class="bi bi-book"></i>
            <span>Materi</span>
        </a>
    </li>

    <li>
        <a href="<?= url('quiz') ?>">
            <i class="bi bi-patch-question"></i>
            <span>Quiz</span>
        </a>
    </li>

    <li>
        <a href="<?= url('flashcard') ?>">
            <i class="bi bi-layers"></i>
            <span>Flashcard</span>
        </a>
    </li>

    <li>
        <a href="<?= url('dictionary') ?>">
            <i class="bi bi-translate"></i>
            <span>Dictionary</span>
        </a>
    </li>

    <li>
        <a href="<?= url('conversation') ?>">
            <i class="bi bi-chat-dots"></i>
            <span>Percakapan</span>
        </a>
    </li>

    <li>
        <a href="<?= url('faq') ?>">
            <i class="bi bi-question-circle"></i>
            <span>FAQ</span>
        </a>
    </li>

</ul>

<hr>

<?php if (isLoggedIn()) : ?>

    <a
        href="<?= url('profile') ?>"
        class="btn btn-primary w-100 mb-2">

        Profil

    </a>

    <a
        href="<?= url('logout') ?>"
        class="btn btn-outline-danger w-100">

        Logout

    </a>

<?php else : ?>

    <a
        href="<?= url('login') ?>"
        class="btn btn-primary w-100">

        Login

    </a>

<?php endif; ?>

    </div>

</div>