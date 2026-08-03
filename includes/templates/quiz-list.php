<?php if (!empty($levels)): ?>

<div class="categories-wrapper">
    <?php foreach ($levels as $level): ?>
        
        <!-- Level Title -->
        <div class="level-section mb-4 level-item" data-level="<?= $level['id'] ?>">
            <h4 class="fw-bold mb-3">
                <?= e($level['name']) ?>
            </h4>

            <?php foreach ($level['categories'] as $category): ?>
                <?php
                    $totalQuizCount = $category['total_quiz'] ?? 0;
                    $maxScore = $totalQuizCount * 100;
                    $totalScore = $category['total_score'] ?? 0;
                    $avgScore = $category['average_score'] ?? 0;

                    // Indikator Warna Skor Rata-Rata
                    $avgBadgeClass = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                    if ($avgScore >= 90) {
                        $avgBadgeClass = 'bg-success-subtle text-success border-success-subtle';
                    } elseif ($avgScore >= 80) {
                        $avgBadgeClass = 'bg-primary-subtle text-primary border-primary-subtle';
                    } elseif ($avgScore >= 70) {
                        $avgBadgeClass = 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
                    } elseif ($avgScore > 0) {
                        $avgBadgeClass = 'bg-danger-subtle text-danger border-danger-subtle';
                    }
                ?>
                <div class="category-card card shadow-sm mb-3 border-0 rounded-4 overflow-hidden category-item"
                     data-progress="<?= $category['completed_quiz'] > 0 ? 'completed' : 'uncompleted' ?>">

                    <!-- ===========================
                        HEADER CATEGORY
                    ============================ -->
                    <div class="category-header bg-white p-3 p-md-4"
                         data-bs-toggle="collapse"
                         data-bs-target="#category<?= $category['id'] ?>"
                         role="button"
                         aria-expanded="true"
                         aria-controls="category<?= $category['id'] ?>">
                        
                        <!-- Layout Flexbox Penuh -->
                        <div class="d-flex justify-content-between align-items-center w-100">
                            
                            <!-- SISI KIRI: Icon Simple (Tanpa Box BG), Judul & Details -->
                            <div class="d-flex align-items-center gap-3">
                                <div class="category-icon-simple text-danger fs-4">
                                    <i class="<?= e($category['icon'] ?? 'bi bi-journal-check') ?>"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1 text-dark fs-6"><?= e($category['name']) ?></h5>
                                    <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                        <span>
                                            Skor: <strong class="text-dark"><?= $totalScore ?>/<?= $maxScore ?></strong>
                                        </span>
                                        <span>•</span>
                                        <span>
                                            Rata-Rata: 
                                            <span class="badge <?= $avgBadgeClass ?> border rounded-pill px-2 py-0-5 fw-semibold">
                                                <?= $avgScore ?>
                                            </span>
                                        </span>
                                        <span>•</span>
                                        <span>
                                            <?= $category['completed_quiz'] ?? 0 ?> / <?= $totalQuizCount ?> Quiz Selesai
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- SISI KANAN: Percentage Badge & Chevron Toggle -->
                            <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2 fw-semibold">
                                    <?= $category['progress'] ?? 0 ?>%
                                </span>
                                <div class="toggle-icon-wrapper">
                                    <i class="bi bi-chevron-down toggle-icon text-muted fs-6"></i>
                                </div>
                            </div>

                        </div>

                        <!-- Progress Bar Kategori -->
                        <div class="progress category-progress mt-3">
                            <div class="progress-bar bg-danger"
                                 role="progressbar"
                                 style="width: <?= $category['progress'] ?? 0 ?>%"
                                 aria-valuenow="<?= $category['progress'] ?? 0 ?>"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                            </div>
                        </div>

                    </div>

                    <!-- ===========================
                        COLLAPSE BODY (QUIZ LIST)
                    ============================ -->
                    <div class="collapse show" id="category<?= $category['id'] ?>">
                        <div class="card-body p-3 p-md-4 border-top bg-light-subtle">
                            <?php if (!empty($category['quizzes'])): ?>
                                <div class="d-flex flex-column gap-2">
                                    
                                    <?php foreach ($category['quizzes'] as $quiz): ?>
                                        <?php
                                            $score = (int)($quiz['score'] ?? 0);
                                            
                                            // Indikator Warna Skor Quiz Individual
                                            $badgeClass = 'badge-score-fail';
                                            if ($score == 100) {
                                                $badgeClass = 'badge-score-perfect';
                                            } elseif ($score >= 90) {
                                                $badgeClass = 'badge-score-excellent';
                                            } elseif ($score >= 80) {
                                                $badgeClass = 'badge-score-good';
                                            } elseif ($score >= 70) {
                                                $badgeClass = 'badge-score-fair';
                                            } elseif ($score >= 60) {
                                                $badgeClass = 'badge-score-low';
                                            }
                                        ?>
                                        <a href="<?= url('quiz/' . $quiz['slug']) ?>" 
                                           class="lesson-item d-flex justify-content-between align-items-center p-3 rounded-3 bg-white border text-decoration-none w-100 quiz-item"
                                           data-status="<?= $quiz['attempts'] > 0 ? 'completed' : 'uncompleted' ?>">
                                            
                                            <!-- Kiri: Status Icon & Judul -->
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="status-icon">
                                                    <?php if ($quiz['attempts'] > 0): ?>
                                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-circle text-black-50 fs-5"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="fw-medium text-dark lesson-title small">
                                                    <?= e($quiz['title']) ?>
                                                </span>
                                            </div>

                                            <!-- Kanan: Badge Skor & Chevron -->
                                            <div class="d-flex align-items-center gap-2 ms-auto">
                                                <?php if ($quiz['attempts'] > 0): ?>
                                                    <span class="badge <?= $badgeClass ?> border rounded-pill px-3 py-1 small fw-semibold d-none d-sm-inline-block">
                                                        <?= $score ?>/100
                                                    </span>
                                                <?php endif; ?>
                                                <i class="bi bi-chevron-right fs-6 text-muted arrow-icon"></i>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                    
                                </div>
                            <?php else: ?>
                                <p class="text-muted text-center py-3 mb-0 small">Belum ada quiz di kategori ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>
    <?php endforeach; ?>
</div>

<?php else: ?>
<!-- State Kosong / Empty State -->
<div class="text-center py-5 bg-white rounded-4 border">
    <i class="bi bi-patch-question fs-2 text-muted"></i>
    <p class="text-muted mt-2 mb-0 small">Belum ada quiz yang tersedia untuk filter saat ini.</p>
</div>
<?php endif; ?>