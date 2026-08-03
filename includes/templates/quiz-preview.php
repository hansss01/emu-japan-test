<?php
$pageTemplate = 'quiz';

$bestScore      = $quizStatistic['best_score'] ?? 0;
$totalAttempts  = $quizStatistic['total_attempts'] ?? 0;
$status         = $quizStatistic['status'] ?? 'Belum Pernah';
$lastAttempt    = $quizStatistic['last_attempt'] ?? null;

/**
 * Helper ringkas untuk badge warna skor (Soft-Tint Style)
 */
if (!function_exists('getScoreBadgeClass')) {
    function getScoreBadgeClass(int $score): string {
        if ($score >= 100) return 'badge-score-perfect';
        if ($score >= 90)  return 'badge-score-excellent';
        if ($score >= 80)  return 'badge-score-good';
        if ($score >= 70)  return 'badge-score-fair';
        if ($score >= 60)  return 'badge-score-low';
        return 'badge-score-fail';
    }
}

ob_start();
?>

<!-- Include CSS Utama Quiz -->
<link rel="stylesheet" href="<?= asset('css/templates/quiz.css') ?>?v=<?= time() ?>">

<style>
/* Custom Layout & Internal Scrollbar untuk Sidebar */
.quiz-sidebar-container {
    position: sticky;
    top: 20px;
}

.quiz-sidebar-scroll {
    max-height: calc(100vh - 120px);
    overflow-y: auto;
    padding-right: 4px;
}

/* Scrollbar Style Custom agar Rapi */
.quiz-sidebar-scroll::-webkit-scrollbar {
    width: 5px;
}
.quiz-sidebar-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.quiz-sidebar-scroll::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}
.quiz-sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: #9d0b03;
}

/* Styling Accordion Header Sidebar */
.sidebar-category-toggle {
    cursor: pointer;
    user-select: none;
    transition: background-color 0.2s ease;
}
.sidebar-category-toggle:hover {
    background-color: #f8f9fa;
}
.sidebar-category-toggle .chevron-icon {
    transition: transform 0.2s ease;
}
.sidebar-category-toggle[aria-expanded="true"] .chevron-icon {
    transform: rotate(180deg);
}

/* Style Item Quiz Aktif di Sidebar */
.quiz-sidebar-item.active-item {
    border-left: 4px solid #9d0b03 !important;
    background-color: #f8f9fa !important;
}
</style>

<div class="container py-4">
    
    

    <div class="row g-4 align-items-start">

        <!-- ===================================================== -->
        <!-- MAIN CONTENT (KIRI: 8 COLUMN) -->
        <!-- ===================================================== -->
        <div class="col-lg-8">

            <!-- 1. GABUNGAN HEADER, DETAIL & STATISTIK QUIZ -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                
                <!-- Badge Level & Kategori -->
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-semibold">
                        <?= e($quiz['level_name'] ?? 'Level') ?>
                    </span>
                    <span class="text-muted">•</span>
                    <span class="text-muted small"><?= e($quiz['category_name'] ?? 'Kategori') ?></span>
                </div>

                <!-- Judul & Deskripsi -->
                <h2 class="fw-bold mb-2 text-dark"><?= e($quiz['title']) ?></h2>

                <?php if (!empty($quiz['description'])): ?>
                    <p class="text-muted mb-4"><?= e($quiz['description']) ?></p>
                <?php endif; ?>

                <!-- Bagian Statistik Kamu -->
                <h6 class="fw-bold mb-3 text-dark border-top pt-3">Statistik</h6>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted fw-semibold">Total Soal</small>
                            <strong class="fs-6 text-dark"><?= $quiz['total_questions'] ?? count($questions ?? []) ?> Soal</strong>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted fw-semibold">Skor Tertinggi</small>
                            <div>
                                <?php if ($bestScore > 0): ?>
                                    <span class="badge <?= getScoreBadgeClass($bestScore) ?> rounded-pill px-3 py-2 fs-6">
                                        <?= $bestScore ?>/100
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted fw-bold">-</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted fw-semibold">Percobaan</small>
                            <span class="fw-bold text-dark fs-6"><?= $totalAttempts ?> kali</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted fw-semibold">Status</small>
                            <span class="badge <?= $status === 'Lulus' ? 'bg-success-subtle text-success border border-success-subtle' : ($status === 'Belum Lulus' ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-secondary-subtle text-secondary') ?> rounded-pill px-3 py-1 fs-6">
                                <?= $status ?>
                            </span>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted fw-semibold">Terakhir Dikerjakan</small>
                            <span class="fw-semibold text-dark small">
                                <?= $lastAttempt ? date("d M Y - H:i", strtotime($lastAttempt)) : "-" ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. RIWAYAT PERCOBAAN -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-bold mb-3 text-dark">Riwayat Percobaan</h5>

                <?php if (!empty($attemptHistory)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Skor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $attemptNo = count($attemptHistory);
                                foreach ($attemptHistory as $attempt):
                                ?>
                                    <tr>
                                        <td class="fw-semibold text-muted">Percobaan <?= $attemptNo-- ?></td>
                                        <td><?= date("d M Y, H:i", strtotime($attempt['created_at'])) ?></td>
                                        <td>
                                            <span class="badge <?= getScoreBadgeClass((int)$attempt['score']) ?> rounded-pill px-3 py-1">
                                                <?= $attempt['score'] ?> / 100
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($attempt['score'] >= 75): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Lulus</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Gagal</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted border rounded-3 bg-light">
                        <i class="bi bi-journal-x fs-1 opacity-50"></i>
                        <p class="mt-2 mb-0">Kamu belum pernah mengerjakan quiz ini.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TOMBOL ACTION (MULAI QUIZ) -->
            <div class="text-center my-4">
            <a href="<?= url('quiz/start?slug=' . $quiz['slug']) ?>" class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm">
    <i class="bi bi-play-circle-fill me-2"></i> Mulai Quiz
</a>
            </div>

        </div>

        <!-- ===================================================== -->
        <!-- SIDEBAR QUIZ (KANAN: 4 COLUMN) -->
        <!-- ===================================================== -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white quiz-sidebar-container">
                <h6 class="fw-bold px-2 pt-2 mb-3 text-dark border-bottom pb-2">
                    <i class="bi bi-collection-play me-2 text-danger"></i>Daftar Quiz <?= e($quiz['level_name'] ?? '') ?>
                </h6>

                <!-- Wadah Internal Scroll -->
                <div class="quiz-sidebar-scroll" id="sidebarQuizScroll">
                    <?php if (!empty($sidebarQuiz)): ?>
                        <?php foreach ($sidebarQuiz as $catIndex => $category): ?>
                            <?php 
                            // Periksa apakah kategori ini memuat kuis yang sedang aktif
                            $hasActiveQuiz = false;
                            foreach ($category['quizzes'] as $qItem) {
                                if ($qItem['active']) {
                                    $hasActiveQuiz = true;
                                    break;
                                }
                            }
                            $collapseId = "categoryCollapse_" . $catIndex;
                            ?>
                            <div class="mb-2 border rounded-3 overflow-hidden">
                                <!-- Judul Kategori (Bisa Ditekan untuk Buka-Tutup) -->
                                <div class="sidebar-category-toggle p-2 px-3 d-flex align-items-center justify-content-between bg-light"
                                     data-bs-toggle="collapse" 
                                     data-bs-target="#<?= $collapseId ?>" 
                                     aria-expanded="<?= $hasActiveQuiz ? 'true' : 'false' ?>"
                                     aria-controls="<?= $collapseId ?>">
                                    <span class="fw-bold text-dark small">
                                        <?= e($category['name']) ?>
                                    </span>
                                    <i class="bi bi-chevron-down chevron-icon small text-muted"></i>
                                </div>

                                <!-- Isi List Quiz per Kategori -->
                                <div class="collapse <?= $hasActiveQuiz ? 'show' : '' ?>" id="<?= $collapseId ?>">
                                    <div class="p-2 d-flex flex-column gap-1 bg-white">
                                        <?php foreach ($category['quizzes'] as $item): ?>
                                            <a href="<?= url('quiz/' . $item['slug']) ?>" 
                                               class="quiz-item quiz-sidebar-item p-2 rounded-3 d-flex align-items-center justify-content-between text-decoration-none <?= $item['active'] ? 'active-item' : '' ?>"
                                               <?= $item['active'] ? 'id="activeQuizSidebarItem"' : '' ?>>
                                                
                                                <div class="d-flex align-items-center gap-2 overflow-hidden me-2">
                                                    <?php if ($item['completed']): ?>
                                                        <i class="bi bi-check-circle-fill text-success fs-6 flex-shrink-0"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-circle text-muted fs-6 flex-shrink-0"></i>
                                                    <?php endif; ?>
                                                    
                                                    <span class="text-truncate text-dark small <?= $item['active'] ? 'text-danger fw-bold' : '' ?>">
                                                        <?= e($item['title']) ?>
                                                    </span>
                                                </div>

                                                <?php if ($item['completed']): ?>
                                                    <span class="badge <?= getScoreBadgeClass($item['score']) ?> rounded-pill px-2 py-1 flex-shrink-0" style="font-size: 0.7rem;">
                                                        <?= $item['score'] ?>
                                                    </span>
                                                <?php endif; ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted small text-center py-3">Tidak ada quiz lainnya.</div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-scroll ke item quiz yang sedang aktif di sidebar
    const activeItem = document.getElementById('activeQuizSidebarItem');
    const scrollContainer = document.getElementById('sidebarQuizScroll');
    
    if (activeItem && scrollContainer) {
        const itemOffsetTop = activeItem.offsetTop;
        scrollContainer.scrollTop = itemOffsetTop - 20;
    }
});
</script>

<?php
$content = ob_get_clean();
include template('base.php');