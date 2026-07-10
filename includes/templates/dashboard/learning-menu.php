<!-- ==========================================================
     EMU JAPAN
     DASHBOARD MENU
========================================================== -->

<section class="dashboard-menu">

    <div class="container">

        <!-- Heading -->

        <div class="dashboard-heading">
            <h2>
            Menu Pembelajaran
           </h2>
           <p>Pilih materi yang ingin kamu pelajari.</p>
        </div>

        <!-- Row 1 -->

        <div class="row g-4 mb-4">

            <!-- Hiragana -->

            <div class="col-lg-6">

                <a href="<?= BASE_URL ?>?page=hiragana" class="dashboard-card">

                    <div class="dashboard-icon">

                        あ

                    </div>

                    <div class="dashboard-content">

                        <h4>Hiragana</h4>

                        <p>

                            Pelajari huruf dasar Hiragana
                            sebagai langkah pertama belajar
                            bahasa Jepang.

                        </p>

                    </div>

                </a>

            </div>

            <!-- Katakana -->

            <div class="col-lg-6">

                <a href="<?= BASE_URL ?>?page=katakana" class="dashboard-card">

                    <div class="dashboard-icon">

                        ア

                    </div>

                    <div class="dashboard-content">

                        <h4>Katakana</h4>

                        <p>

                            Belajar huruf Katakana
                            yang digunakan untuk
                            kata serapan asing.

                        </p>

                    </div>

                </a>

            </div>

        </div>

        <!-- Row 2 -->

        <div class="row g-4">

            <!-- Materi -->

            <div class="col-lg-6">

                <a href="<?= BASE_URL ?>?page=materials" class="dashboard-card dashboard-large">

                    <div class="dashboard-icon">

                        <i class="bi bi-book"></i>

                    </div>

                    <div class="dashboard-content">

                        <h4>Menu Pembelajaran</h4>
                        <p>Materi lengkap JLPT N5 <br>
mulai dari Hiragana, <br>
Katakana, Bunpou,<br>
Kosakata, Angka, <br>
Percakapan dan latihan. <br>
 <br>

 <br>
→ Mulai Belajar</p>

                    </div>

                </a>

            </div>

            <!-- Right Side -->

            <div class="col-lg-6">

                <div class="row g-4">

                    <div class="col-12">

                        <a href="<?= BASE_URL ?>?page=dictionary"class="dashboard-card dashboard-small">

                            <div class="dashboard-icon">

                                <i class="bi bi-translate"></i>

                            </div>

                            <div class="dashboard-content">

                                <h4>Dictionary</h4>

                                <p>

                                    Cari kosakata Jepang
                                    beserta artinya.

                                </p>

                            </div>

                        </a>

                    </div>

                    <div class="col-12">

                        <a href="<?= BASE_URL ?>?page=flashcard"" class="dashboard-card">

                            <div class="dashboard-icon">

                                <i class="bi bi-layers"></i>

                            </div>

                            <div class="dashboard-content">

                                <h4>Flashcard</h4>

                                <p>

                                    Hafalkan kosakata
                                    menggunakan flashcard.

                                </p>

                            </div>

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Row 3 -->

        <div class="row g-4 mt-1">

            <div class="col-lg-6">

                <a href="<?= BASE_URL ?>?page=quiz" class="dashboard-card">

                    <div class="dashboard-icon">

                        <i class="bi bi-patch-question"></i>

                    </div>

                    <div class="dashboard-content">

                        <h4>Quiz</h4>

                        <p>

                            Uji pemahaman materi
                            yang telah dipelajari.

                        </p>

                    </div>

                </a>

            </div>

            <div class="col-lg-6">

                <a href="<?= BASE_URL ?>?page=conversation" class="dashboard-card">

                    <div class="dashboard-icon">

                        <i class="bi bi-chat-dots"></i>

                    </div>

                    <div class="dashboard-content">

                        <h4>Percakapan</h4>

                        <p>

                            Belajar dialog sederhana
                            bahasa Jepang.

                        </p>

                    </div>

                </a>

            </div>

        </div>

    </div>

</section>