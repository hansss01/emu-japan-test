<?php
$pageTemplate = 'detail';
ob_start();

$currentDisplay = $currentDisplay ?? ($totalCards > 0 ? ($currentIndex + 1) : 0);
$resetUrl = $resetUrl ?? url('flashcard/reset-progress?level=' . ($selectedLevel ?? 'N5'));
?>

<!-- Panggil CSS Eksternal Flashcard -->
<link rel="stylesheet" href="<?= asset('css/templates/flashcard.css') ?>">

<div class="container py-4" style="max-width: 800px;" id="flashcard-container">

    <!-- Header & Progress Statistik Terintegrasi -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-2 w-100">
            <div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-semibold small mb-2 d-inline-flex align-items-center">
                    <i class="bi bi-bar-chart-line me-1"></i> Progres Belajar
                </span>
                <h4 class="mb-1 fw-bold text-dark fs-4 d-flex align-items-center gap-2">
                    <i class="bi bi-journals text-danger"></i> Flashcard Kanji
                </h4>
                <p class="text-muted mb-0 small">
                    <strong><?= $learnedCount ?? 0 ?></strong> dari <strong><?= $totalKanjiOverall ?? 0 ?></strong> Kanji Telah Dipelajari
                </p>
            </div>
            <div class="text-end">
                <span id="global-percent-display" class="fs-4 fw-bold text-success"><?= $progressPercent ?? 0 ?>%</span>
                <span class="text-muted small d-block">Selesai</span>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="progress global-progress-bar mt-3 bg-light" style="height: 8px; border-radius: 8px;">
            <div id="progress-bar-fill" class="progress-bar bg-success rounded-pill transition-all" 
                 role="progressbar" style="width: <?= $progressPercent ?? 0 ?>%; transition: width 0.4s ease;" 
                 aria-valuenow="<?= $progressPercent ?? 0 ?>" aria-valuemin="0" aria-valuemax="100">
            </div>
        </div>
    </div>

    <!-- Filter Level, Status Belajar, Mode Acak, & Tombol Reset Progress -->
    <div class="row g-2 mb-4 align-items-center">
        <!-- Filter Level JLPT -->
        <div class="col-md-3">
            <select id="filter-level-select" class="form-select rounded-pill py-2 px-3 shadow-sm border-0 fw-semibold text-secondary bg-white" onchange="location.href='?level='+this.value+'&index=0&status=<?= $selectedStatus ?? 'all' ?>&shuffle=<?= !empty($isShuffle) ? '1' : '0' ?>'">
                <option value="ALL" <?= ($selectedLevel ?? '') === 'ALL' ? 'selected' : '' ?>>Semua Level (ALL)</option>
                <option value="N5" <?= ($selectedLevel ?? '') === 'N5' ? 'selected' : '' ?>>JLPT N5</option>
                <option value="N4" <?= ($selectedLevel ?? '') === 'N4' ? 'selected' : '' ?>>JLPT N4</option>
                <option value="N3" <?= ($selectedLevel ?? '') === 'N3' ? 'selected' : '' ?>>JLPT N3</option>
                <option value="N2" <?= ($selectedLevel ?? '') === 'N2' ? 'selected' : '' ?>>JLPT N2</option>
                <option value="N1" <?= ($selectedLevel ?? '') === 'N1' ? 'selected' : '' ?>>JLPT N1</option>
            </select>
        </div>

        <!-- Filter Status (Semua / Belum / Sudah Dipelajari) -->
        <div class="col-md-3">
            <select id="filter-status-select" class="form-select rounded-pill py-2 px-3 shadow-sm border-0 fw-semibold text-secondary bg-white" onchange="location.href='?level=<?= $selectedLevel ?? 'N5' ?>&index=0&status='+this.value+'&shuffle=<?= !empty($isShuffle) ? '1' : '0' ?>'">
                <option value="all" <?= ($selectedStatus ?? 'all') === 'all' ? 'selected' : '' ?>>Semua Status</option>
                <option value="unlearned" <?= ($selectedStatus ?? '') === 'unlearned' ? 'selected' : '' ?>>Belum Dipelajari</option>
                <option value="learned" <?= ($selectedStatus ?? '') === 'learned' ? 'selected' : '' ?>>Sudah Dipelajari</option>
            </select>
        </div>

        <!-- Mode Acak (Shuffle) -->
        <div class="col-md-3">
            <div class="form-check form-switch bg-white px-3 py-2 rounded-pill shadow-sm border-0 d-flex align-items-center justify-content-center">
                <input class="form-check-input me-2 mt-0" type="checkbox" id="toggle-shuffle" <?= !empty($isShuffle) ? 'checked' : '' ?> onchange="location.href='?level=<?= $selectedLevel ?? 'N5' ?>&index=0&status=<?= $selectedStatus ?? 'all' ?>&shuffle=' + (this.checked ? '1' : '0')">
                <label class="form-check-label fw-semibold text-secondary small" for="toggle-shuffle" style="cursor: pointer;">Mode Acak</label>
            </div>
        </div>

        <!-- Tombol Reset Progress -->
        <div class="col-md-3 text-md-end">
            <button type="button" onclick="confirmResetProgress('<?= $resetUrl ?>', '<?= $selectedLevel ?? 'N5' ?>')" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold shadow-sm w-100 small">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset (0%)
            </button>
        </div>
    </div>

    <!-- Render Item Flashcard Terpisah -->
    <?php include __DIR__ . '/flashcard-item.php'; ?>

</div>

<!-- JavaScript Konfirmasi Reset -->
<script>
function confirmResetProgress(targetUrl, level) {
    if (confirm("Peringatan: Semua progress belajar Kanji untuk level " + level + " akan direset menjadi 0% dan kembali seperti semula. Yakin ingin melanjutkan?")) {
        window.location.href = targetUrl;
    }
}
</script>

<!-- Panggil JavaScript Eksternal Flashcard -->
<script src="<?= asset('js/flashcard.js') ?>"></script>

<?php
$content = ob_get_clean();
include template('base.php');
?>