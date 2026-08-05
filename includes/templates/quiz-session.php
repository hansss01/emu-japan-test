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
                    <?= e($quiz['level_name']) ?>
                    •
                    <?= e($quiz['category_name']) ?>
                </small>
            </div>

            <div class="quiz-header-right">
                <div class="timer-box d-flex align-items-center gap-2 px-3 py-2 bg-light rounded-pill border">
                    <i class="bi bi-clock text-danger"></i>
                    <span id="timer-display" class="fw-bold">
                        00:00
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
                 CONTENT KUIS
            ============================ -->
            <div class="quiz-content">
                <form
                    id="quizForm"
                    action="<?= url("quiz/{$quiz['slug']}/submit") ?>"
                    method="POST"
                >
                    <input
                        type="hidden"
                        name="attempt_id"
                        value="<?= $attemptId ?>"
                    >

                    <?php foreach ($questions as $index => $question): ?>
                        <div
                            class="question-card"
                            data-question="<?= $index ?>"
                            <?= $index != 0 ? 'style="display:none;"' : '' ?>
                        >
                            <!-- Progress: Di-center dan tidak bold -->
                            <div class="question-progress text-muted small mb-3">
                                Pertanyaan ke-<span id="progress-current"><?= $index + 1 ?></span> dari <span><?= $totalQuestions ?></span>
                            </div>

                            <!-- Pertanyaan -->
                            <div class="question-title fw-bold fs-5 mb-4 text-dark">
                                <?= nl2br(e($question['question'])) ?>
                            </div>

                            <!-- Pilihan (Mendukung Opsi Acak / Shuffled) -->
                            <div class="question-options">
                                <?php
                                $options = $question['shuffled_options'] ?? [
                                    'A' => $question['option_a'],
                                    'B' => $question['option_b'],
                                    'C' => $question['option_c'],
                                    'D' => $question['option_d'],
                                    'E' => $question['option_e'] ?? ''
                                ];

                                foreach ($options as $letter => $value):
                                    if (trim($value) == '') continue;
                                ?>
                                    <div class="option-item">
                                        <input
                                            class="answer-radio"
                                            type="radio"
                                            id="q<?= $question['id'] . $letter ?>"
                                            name="answers[<?= $question['id'] ?>]"
                                            value="<?= e($value) ?>"
                                        >
                                        <label
                                            class="option-label"
                                            for="q<?= $question['id'] . $letter ?>"
                                        >
                                            <span class="option-letter">
                                                <?= $letter ?>
                                            </span>
                                            <span class="option-text">
                                                <?= e($value) ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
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

                </form>
            </div>

            <!-- ===========================
                 SIDEBAR (Sejajar dengan Konten Kuis di Atas)
            ============================ -->
            <aside class="quiz-sidebar">
                <div class="sidebar-card">

                    <h5 class="sidebar-title">
                        Progress Quiz
                    </h5>

                    <div class="sidebar-info">
                        <span>Total Soal</span>
                        <strong><?= $totalQuestions ?></strong>
                    </div>

                    <div
                        class="question-grid"
                        id="question-grid"
                    >
                        <?php foreach ($questions as $index => $question): ?>
                            <button
                                type="button"
                                class="question-number <?= $index == 0 ? 'active' : '' ?>"
                                data-target="<?= $index ?>"
                                id="nav-<?= $index ?>"
                            >
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <hr>

                    <div class="sidebar-legend">
                        <div>
                            <span class="legend completed"></span>
                            Dijawab
                        </div>
                        <div>
                            <span class="legend unanswered"></span>
                            Belum
                        </div>
                        <div>
                            <span class="legend active"></span>
                            Sedang dibuka
                        </div>
                    </div>

                    <div class="sidebar-submit">
                        <button
                            type="submit"
                            form="quizForm"
                            class="btn btn-danger w-100"
                            id="btn-submit"
                        >
                            <i class="bi bi-check-circle"></i>
                            Selesai Quiz
                        </button>
                    </div>

                </div>
            </aside>

        </div>
    </div>

</div>
<!-- Custom Elegant Modal Konfirmasi -->
<div class="modal fade" id="quizConfirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="modalConfirmTitle">Konfirmasi Kuis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <p id="modalConfirmMessage" class="text-secondary fs-6 mb-0 leading-relaxed"></p>
            </div>
            <div class="modal-footer bg-light border-top px-4 py-3 gap-2">
                <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" id="modalBtnCancel" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger px-4 rounded-pill" id="modalBtnOk">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</div>
<script>
    const QUIZ_DATA = {
        totalQuestions: <?= $totalQuestions ?>,
        attemptId: <?= (int)$attemptId ?>,
        slug: "<?= e($quiz['slug']) ?>"
    };
</script>

<script src="<?= asset('js/quiz-session.js') ?>?v=<?= time() ?>"></script>

