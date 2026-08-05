<?php

$pageTemplate = 'quiz';

$completedQuiz = $overall['completed'] ?? 0;
$totalQuiz     = $overall['total'] ?? 0;
$progress      = $overall['progress'] ?? 0;

ob_start();
?>

<link rel="stylesheet" href="<?= asset('css/templates/quiz.css') ?>?v=<?= time() ?>">

<div class="container py-4">

    <!-- ========================================================= -->
    <!-- HERO (Progres Belajar & Detail Progress Collapse) -->
    <!-- ========================================================= -->
    <div class="quiz-hero-progress mb-4 p-4 rounded-4 shadow-sm bg-white border">
        <div class="d-flex justify-content-between align-items-center mb-2 w-100">
            <div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-semibold small mb-2 d-inline-flex align-items-center">
                    <i class="bi bi-bar-chart-line me-1"></i> Progres Belajar
                </span>
                <h2 class="mb-1 fw-bold text-dark fs-4"><?= e($pageTitle) ?></h2>
                <p class="text-muted mb-0 small">
                    <strong><?= e($completedQuiz) ?></strong> dari <strong><?= e($totalQuiz) ?></strong> Quiz Selesai
                </p>
            </div>
            <div class="text-end">
                <span class="global-percent-display fw-bold text-danger"><?= $progress ?>%</span>
            </div>
        </div>

        <!-- Progress Bar Global -->
        <div class="progress global-progress-bar mt-3" style="height: 8px; border-radius: 8px;">
            <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" 
                 role="progressbar" 
                 style="width: <?= $progress ?>%;" 
                 aria-valuenow="<?= $progress ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>

        <!-- DETAIL PROGRESS COLLAPSE -->
        <div class="mt-4 pt-2 border-top">
            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#progressSummary">
                <i class="bi bi-list-task me-1"></i> Detail Progress
            </button>
            
            <div class="collapse mt-3" id="progressSummary">
                <div class="card card-body border-0 bg-light-subtle rounded-4 p-3">
                    <?php if (!empty($levels)): ?>
                        <?php foreach($levels as $level): ?>
                            <?php if (!empty($level['categories'])): ?>
                                <?php foreach($level['categories'] as $category): ?>
                                    <?php 
                                        $catProgress     = $category['progress'] ?? 0;
                                        $completedCount  = $category['completed_quiz'] ?? 0;
                                        $totalQuizCount  = $category['total_quiz'] ?? 0;
                                        $avgScore        = $category['average_score'] ?? 0;
                                        $totScore        = $category['total_score'] ?? 0;
                                        $maxScore        = $totalQuizCount * 100;
                                    ?>
                                    <div class="summary-item py-2">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-dark small"><?= e($category['name']) ?></strong>
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 small fw-semibold">
                                                <?= $catProgress ?>%
                                            </span>
                                        </div>
                                        <div class="progress" style="height: 6px; border-radius: 6px;">
                                            <div class="progress-bar bg-danger" style="width: <?= $catProgress ?>%"></div>
                                        </div>
                                        <div class="small text-muted mt-2 d-flex flex-wrap gap-2">
                                            <span><?= $completedCount ?> / <?= $totalQuizCount ?> Quiz</span>
                                            <span>•</span>
                                            <span>Nilai Rata-rata: <strong><?= $avgScore ?></strong></span>
                                            <span>•</span>
                                            <span>Total Skor: <strong><?= $totScore ?></strong> / <?= $maxScore ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small mb-0 text-center">Belum ada data kategori quiz.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- FILTER FORM -->
    <!-- ========================================================= -->
    <form id="filterForm" method="GET" class="quiz-filter mb-4 p-3 p-md-4 bg-white rounded-4 border shadow-sm">
        <div class="row g-3">

            <div class="col-lg-5 col-md-5">
                <select id="filterLevel" name="level" class="form-select rounded-pill">
                    <option value="">Semua Level</option>
                    <?php if (!empty($levels)): ?>
                        <?php foreach($levels as $level): ?>
                            <option value="<?= $level['id'] ?>" <?= ($selectedLevel == $level['id']) ? 'selected' : '' ?>>
                                <?= e($level['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-lg-5 col-md-5">
                <select id="filterProgress" name="progress" class="form-select rounded-pill">
                    <option value="all">Semua Quiz</option>
                    <option value="completed" <?= ($selectedProgress == "completed") ? 'selected' : '' ?>>
                        Sudah Dikerjakan
                    </option>
                    <option value="uncompleted" <?= ($selectedProgress == "uncompleted") ? 'selected' : '' ?>>
                        Belum Dikerjakan
                    </option>
                </select>
            </div>

            <div class="col-lg-2 col-md-2">
                <button type="button" id="btnResetProgress" class="btn btn-outline-danger w-100 rounded-pill">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>

        </div>
    </form>

    <!-- List Quiz Section (Menggunakan $filteredLevels agar filter level N5-N1 berfungsi sempurna) -->
    <?php 
        $levels = $filteredLevels ?? $levels;
        include template('quiz-list.php'); 
    ?>

</div>

<!-- Context URL JS -->
<script>
    const BASE_URL = "<?= url('') ?>";
</script>
<script src="<?= asset('js/quiz.js') ?>"></script>

