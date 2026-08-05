<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$pageTemplate = 'quiz-session';

ob_start();

$totalQuestions = count($questions);
?>

<link rel="stylesheet" href="<?= asset('css/templates/quiz-session.css') ?>?v=<?= time() ?>">

<style>
/* Penyesuaian khusus teks progress soal: Center dan tidak bold */
.question-progress {
    text-align: center;
    font-weight: normal !important;
}
.question-progress span {
    font-weight: normal !important;
}

/* Penyesuaian Indikator Nomor Sidebar pada Halaman Review (Aktif, Benar, Salah) */
.question-number.active {
    background-color: #9d0b03 !important;
    color: #ffffff !important;
    border: 2px solid #5a0400 !important;
}
.question-number.active.correct {
    background-color: #16a34a !important;
    color: #ffffff !important;
    border: 2px solid #14532d !important;
}
.question-number.active.wrong {
    background-color: #dc2626 !important;
    color: #ffffff !important;
    border: 2px solid #7f1d1d !important;
}
.question-number.correct {
    background-color: #16a34a;
    color: #fff;
}
.question-number.wrong {
    background-color: #dc2626;
    color: #fff;
}
</style>

<div class="quiz-session">

    <!-- ===========================
         HEADER (Mengikuti lebar container utama)
    ============================ -->
    <div class="quiz-header shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <div class="quiz-header-left">
                <h3 class="mb-1 fs-4"><?= e($quiz['title']) ?></h3>
                <small class="text-muted">
                    <?= e($quiz['level_name'] ?? 'Level') ?>
                    •
                    Review Hasil Ujian
                </small>
            </div>

            <div class="quiz-header-right">
                <div class="timer-box d-flex align-items-center gap-2 px-3 py-2 bg-light rounded-pill border" title="Total Waktu Pengerjaan">
                    <i class="bi bi-stopwatch-fill text-danger"></i>
                    <span class="fw-bold">
                        <?= gmdate("i:s", $attempt['duration_seconds'] ?? 0) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===========================
         BODY UTAMA (Dibungkus Container agar ada space kiri-kanan)
    ============================ -->
    <div class="container pb-5">
        <div class="quiz-body">

            <!-- ===========================
                 CONTENT KUIS (READ-ONLY REVIEW)
            ============================ -->
            <div class="quiz-content">
                <div id="cbtQuizContainer">
                    <?php foreach ($questions as $index => $question): 
                        $questionNum = $index + 1;
                        $userAnswer    = trim($question['selected_answer'] ?? '');
                        $correctAnswer = trim($question['correct_answer'] ?? '');
                        $isCorrect     = (int)($question['is_correct'] ?? 0) === 1;
                    ?>
                        <div
                            class="question-card <?= $index === 0 ? 'active-question' : '' ?>"
                            data-question="<?= $index ?>"
                            id="question-box-<?= $questionNum ?>"
                            <?= $index != 0 ? 'style="display:none;"' : '' ?>
                        >
                            <!-- Progress: Di-center dan tidak bold -->
                            <div class="question-progress text-muted small mb-3">
                                <span id="progress-current"><?= $questionNum ?></span>/<span><?= $totalQuestions ?></span>
                                <div class="mt-2">
                                    <?php if ($isCorrect): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                            <i class="bi bi-check-circle-fill me-1"></i> Benar
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                            <i class="bi bi-x-circle-fill me-1"></i> Salah
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Pertanyaan -->
                            <div class="question-title fw-bold fs-5 mb-4 text-dark">
                                <?= nl2br(e($question['question'])) ?>
                            </div>

                            <?php if (!empty($question['image'])): ?>
                                <div class="mb-4">
                                    <img src="<?= asset('uploads/questions/' . $question['image']) ?>" alt="Ilustrasi Soal" class="img-fluid rounded-3 border" style="max-height: 220px;">
                                </div>
                            <?php endif; ?>

                            <!-- Pilihan (Mendukung Opsi Acak / Shuffled) -->
                            <div class="question-options">
                                <?php
                                // Mendukung opsi yang tersimpan dari pengacakan sesi atau fallback standar
                                $options = isset($question['shuffled_options']) && is_array($question['shuffled_options']) 
                                    ? $question['shuffled_options'] 
                                    : [
                                        'A' => $question['option_a'] ?? '',
                                        'B' => $question['option_b'] ?? '',
                                        'C' => $question['option_c'] ?? '',
                                        'D' => $question['option_d'] ?? '',
                                        'E' => $question['option_e'] ?? ''
                                    ];

                                foreach ($options as $letter => $value):
                                    if (trim($value) == '') continue;

                                    $isThisUserChoice = ($userAnswer === $letter || $userAnswer === trim($value));
                                    $isThisCorrect    = ($correctAnswer === $letter || $correctAnswer === trim($value));

                                    $reviewClass = '';
                                    if ($isThisCorrect) {
                                        $reviewClass = 'correct'; 
                                    } elseif ($isThisUserChoice && !$isThisCorrect) {
                                        $reviewClass = 'wrong';   
                                    }
                                ?>
                                    <div class="option-label <?= $reviewClass ?> mb-3">
                                        <div class="option-letter"><?= $letter ?></div>
                                        <div class="option-text flex-grow-1"><?= e($value) ?></div>
                                        <div class="small fw-bold">
                                            <?php if ($isThisCorrect): ?>
                                                <span class="text-success"><i class="bi bi-check-lg me-1"></i>Kunci</span>
                                            <?php endif; ?>
                                            <?php if ($isThisUserChoice && !$isThisCorrect): ?>
                                                <span class="text-danger"><i class="bi bi-x-lg me-1"></i>Pilihan Anda</span>
                                            <?php elseif ($isThisUserChoice && $isThisCorrect): ?>
                                                <span class="text-success"><i class="bi bi-check-all me-1"></i>Pilihan Anda (Benar)</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Penjelasan / Pembahasan -->
                            <?php if (!empty($question['explanation'])): ?>
                                <div class="p-3 bg-info-subtle border border-info-subtle rounded-3 text-info-emphasis mt-4 small">
                                    <strong><i class="bi bi-info-circle-fill me-1"></i> Penjelasan:</strong><br>
                                    <?= nl2br(e($question['explanation'])) ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>

                    <!-- Navigasi Global (Sebelumnya / Selanjutnya) -->
                    <div class="question-navigation mt-4">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="btn-prev"
                            disabled
                        >
                            <i class="bi bi-arrow-left"></i>
                            Sebelumnya
                        </button>

                        <button
                            type="button"
                            class="btn btn-danger"
                            id="btn-next"
                        >
                            Selanjutnya
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>

                </div>
            </div>

            <!-- ===========================
                 SIDEBAR (Statistik & Navigasi Nomor)
            ============================ -->
            <aside class="quiz-sidebar">
                <div class="sidebar-card">

                    <h5 class="sidebar-title border-bottom pb-2 mb-3">
                        <i class="bi bi-bar-chart-fill me-2 text-danger"></i> Statistik Hasil
                    </h5>

                    <div class="sidebar-info small mb-2">
                        <span>Skor Total:</span>
                        <strong class="text-danger"><?= $attempt['score'] ?? 0 ?> / 100</strong>
                    </div>
                    <div class="sidebar-info small mb-2">
                        <span>Jawaban Benar:</span>
                        <strong class="text-success"><?= $attempt['correct_answers'] ?? 0 ?> Soal</strong>
                    </div>
                    <div class="sidebar-info small mb-2">
                        <span>Jawaban Salah:</span>
                        <strong class="text-danger"><?= $attempt['wrong_answers'] ?? 0 ?> Soal</strong>
                    </div>
                    <div class="sidebar-info small mb-3">
                        <span>Total Waktu:</span>
                        <strong class="text-dark"><?= gmdate("i:s", $attempt['duration_seconds'] ?? 0) ?> menit</strong>
                    </div>

                    <div class="sidebar-title border-top pt-3 mb-2">
                        <i class="bi bi-grid-3x3-gap-fill me-2 text-danger"></i> Navigasi Soal
                    </div>

                    <div
                        class="question-grid"
                        id="question-grid"
                    >
                        <?php foreach ($questions as $index => $question): 
                            $isCorrect = (int)($question['is_correct'] ?? 0) === 1;
                            $statusClass = $isCorrect ? 'correct' : 'wrong';
                        ?>
                            <button
                                type="button"
                                class="question-number question-number-btn <?= $statusClass ?> <?= $index == 0 ? 'active' : '' ?>"
                                data-target="<?= $index ?>"
                                data-index="<?= $index ?>"
                                id="nav-<?= $index ?>"
                            >
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <hr>

                    <div class="sidebar-legend">
                        <div>
                            <span class="legend" style="background: #16a34a;"></span>
                            Benar
                        </div>
                        <div>
                            <span class="legend" style="background: #dc2626;"></span>
                            Salah
                        </div>
                        <div>
                            <span class="legend active" style="background: #9d0b03;"></span>
                            Sedang dibuka
                        </div>
                    </div>

                    <div class="sidebar-submit">
                        <a
                            href="<?= url('quiz/' . $quiz['slug']) ?>"
                            class="btn btn-dark w-100 rounded-pill fw-bold py-2"
                        >
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Selesai & Kembali
                        </a>
                    </div>

                </div>
            </aside>

        </div>
    </div>

</div>

<!-- JavaScript Kustom untuk Navigasi Review Soal Tanpa Form Submit -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".question-card");
    const navButtons = document.querySelectorAll(".question-number-btn");
    const btnPrev = document.getElementById("btn-prev");
    const btnNext = document.getElementById("btn-next");
    const totalQuestions = cards.length;
    let current = 0;

    function showQuestion(index) {
        if (index < 0 || index >= totalQuestions) return;

        cards.forEach((card, i) => {
            card.classList.toggle("active-question", i === index);
            card.style.display = (i === index) ? "block" : "none";
        });

        navButtons.forEach((btn, i) => {
            btn.classList.toggle("active", i === index);
        });

        current = index;
        updateButtons();
    }

    function updateButtons() {
        if (btnPrev) {
            btnPrev.disabled = current === 0;
        }
        if (btnNext) {
            btnNext.style.display = (current === totalQuestions - 1) ? "none" : "inline-block";
        }
    }

    if (btnNext) {
        btnNext.addEventListener("click", () => {
            if (current < totalQuestions - 1) {
                showQuestion(current + 1);
            }
        });
    }

    if (btnPrev) {
        btnPrev.addEventListener("click", () => {
            if (current > 0) {
                showQuestion(current - 1);
            }
        });
    }

    navButtons.forEach((button, index) => {
        button.addEventListener("click", () => {
            showQuestion(index);
        });
    });

    // Inisialisasi awal
    showQuestion(0);
});
</script>
