<!-- Import File CSS Khusus Dashboard Menu -->
<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/templates/dashboard.css') : '/emu-japan/assets/css/templates/dashboard.css' ?>?v=<?= time() ?>">

<section class="dashboard-menu">
    <div class="container">

        <!-- Heading -->
        <div class="dashboard-heading">
            <h2>Menu Pembelajaran</h2>
            <p>Pilih materi yang ingin kamu pelajari.</p>
        </div>

        <!-- Row 1: Kana Basic -->
        <div class="row g-4 mb-4">
            
            <!-- Hiragana -->
            <div class="col-lg-6">
                <a href="<?= url('huruf-hiragana') ?>" class="dashboard-card">
                    <div class="dashboard-icon">あ</div>
                    <div class="dashboard-content">
                        <h4>Hiragana</h4>
                        <p>Pelajari huruf dasar Hiragana sebagai langkah pertama belajar bahasa Jepang.</p>
                    </div>
                </a>
            </div>

            <!-- Katakana -->
            <div class="col-lg-6">
                <a href="<?= url('huruf-katakana') ?>" class="dashboard-card">
                    <div class="dashboard-icon">ア</div>
                    <div class="dashboard-content">
                        <h4>Katakana</h4>
                        <p>Belajar huruf Katakana yang digunakan untuk kata serapan asing.</p>
                    </div>
                </a>
            </div>

        </div>

        <!-- Row 2: Main Curriculum & Quick Tools -->
        <div class="row g-4 mb-4">

            <!-- Materi Lengkap (Card Besar dengan Variasi Visual Baru) -->
            <div class="col-lg-6">
                <a href="<?= url('materials') ?>" class="dashboard-card dashboard-large">
                    <div class="dashboard-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="dashboard-content d-flex flex-column justify-content-between h-100">
                        <div>


                            <h4>Materi Pembelajaran</h4>
                            <p class="mb-3">Belajar bahasa Jepang terstruktur dari nol hingga mahir dengan modul lengkap.</p>

                            <!-- Feature List Mini (Mengisi Area Kosong) -->
                            <div class="card-features-grid mb-3">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill text-danger me-2"></i>
                                    <span>Kana & Kanji Basic</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill text-danger me-2"></i>
                                    <span>Tata Bahasa (Bunpou)</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill text-danger me-2"></i>
                                    <span>Kosakata & Angka</span>
                                </div>

                            </div>
                        </div>

                        <!-- Tombol Action Utama -->
                        <div class="dashboard-action-wrapper border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                           
                            <span class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-semibold">
                                Mulai Belajar <i class="bi bi-arrow-right ms-1"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Right Side (Small Cards) -->
            <div class="col-lg-6">
                <div class="row g-4">
                    
                    <div class="col-12">
                        <a href="<?= url('dictionary') ?>" class="dashboard-card dashboard-small">
                            <div class="dashboard-icon">
                                <i class="bi bi-translate"></i>
                            </div>
                            <div class="dashboard-content">
                                <h4>Kamus</h4>
                                <p>Cari kosakata bahasa Jepang dengan cara baca dan artinya.</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-12">
                        <a href="<?= url('flashcard') ?>" class="dashboard-card dashboard-small">
                            <div class="dashboard-icon">
                                <i class="bi bi-layers"></i>
                            </div>
                            <div class="dashboard-content">
                                <h4>Flashcard</h4>
                                <p>Mulai hafalkan Kanji dengan Flashcard.</p>
                            </div>
                        </a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Row 3: Practice & Dialogue -->
        <div class="row g-4">

            <div class="col-lg-6">
                <a href="<?= url('quiz') ?>" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-patch-question"></i>
                    </div>
                    <div class="dashboard-content">
                        <h4>Quiz</h4>
                        <p>Uji pemahaman materi dan tingkatkan ingatan kamu dengan latihan soal.</p>
                    </div>
                </a>
            </div>

            <div class="col-lg-6">
                <a href="<?= url('conversation') ?>" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <div class="dashboard-content">
                        <h4>Percakapan</h4>
                        <p>Pelajari dialog interaktif dan situasi nyata dalam bahasa Jepang.</p>
                    </div>
                </a>
            </div>

        </div>

    </div>
</section>